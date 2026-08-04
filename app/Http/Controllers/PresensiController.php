<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScanPresensiRequest;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PresensiController extends Controller
{
    public function store(Request $request)
    {
        $dosenId = $request->user()->dosen?->id;
        abort_if(! $dosenId, 403, 'Akun dosen belum terhubung dengan data dosen.');

        $routeSesi = $request->route('sesi_presensi');
        if ($routeSesi) {
            $sessionInUrl = $routeSesi instanceof SesiPresensi
                ? $routeSesi
                : SesiPresensi::with('jadwal')->findOrFail($routeSesi);

            abort_if($sessionInUrl->jadwal->dosen_id !== $dosenId, 403, 'Anda tidak memiliki akses ke sesi presensi ini.');
        }

        $validated = $request->validate([
            'sesi_presensi_id' => 'required|exists:sesi_presensi,id',
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'status' => 'required|in:HADIR,TERLAMBAT,IZIN,SAKIT,ALPHA',
            'metode' => 'required|in:QR,MANUAL',
            'catatan' => 'nullable|string',
        ]);

        $routeSesiId = $routeSesi instanceof SesiPresensi ? $routeSesi->id : (int) $routeSesi;

        if ($routeSesiId && $routeSesiId !== (int) $validated['sesi_presensi_id']) {
            abort(403, 'Sesi presensi tidak sesuai dengan URL.');
        }

        $sesi = SesiPresensi::with('jadwal')->findOrFail($validated['sesi_presensi_id']);

        abort_if($sesi->jadwal->dosen_id !== $dosenId, 403, 'Anda tidak memiliki akses ke sesi presensi ini.');

        if ($sesi->status !== 'OPEN' || now()->lt($sesi->opened_at) || now()->gt($sesi->expired_at)) {
            return back()->withErrors(['sesi_presensi_id' => 'Sesi presensi tidak tersedia.']);
        }

        $mahasiswa = Mahasiswa::findOrFail($validated['mahasiswa_id']);

        if ($mahasiswa->kelas_id !== $sesi->jadwal->kelas_id) {
            return back()->withErrors(['mahasiswa_id' => 'Mahasiswa tidak termasuk kelas pada jadwal sesi ini.']);
        }

        $validated['waktu_presensi'] = now();

        Presensi::updateOrCreate(
            [
                'sesi_presensi_id' => $validated['sesi_presensi_id'],
                'mahasiswa_id' => $validated['mahasiswa_id'],
            ],
            $validated
        );

        return back()->with('success', 'Presensi berhasil dicatat.');
    }

    public function history(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $statusOptions = [
            'HADIR' => 'Hadir',
            'TERLAMBAT' => 'Terlambat',
            'IZIN' => 'Izin',
            'SAKIT' => 'Sakit',
            'ALPHA' => 'Alpha',
        ];

        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys($statusOptions))],
            'mata_kuliah_id' => ['nullable', 'integer', 'exists:mata_kuliah,id'],
        ]);

        $presensiQuery = Presensi::with(['sesiPresensi.jadwal.mataKuliah', 'sesiPresensi.jadwal.kelas'])
            ->where('mahasiswa_id', $mahasiswa->id);

        if (! empty($filters['status'])) {
            $presensiQuery->where('status', $filters['status']);
        }

        if (! empty($filters['mata_kuliah_id'])) {
            $presensiQuery->whereHas('sesiPresensi.jadwal', function ($query) use ($filters) {
                $query->where('mata_kuliah_id', $filters['mata_kuliah_id']);
            });
        }

        $mataKuliahOptions = MataKuliah::whereHas('jadwal.sesiPresensi.presensi', function ($query) use ($mahasiswa) {
            $query->where('mahasiswa_id', $mahasiswa->id);
        })
            ->orderBy('nama')
            ->get();

        $presensi = $presensiQuery
            ->orderByDesc('waktu_presensi')
            ->paginate(10)
            ->withQueryString();

        return view('modules.Academic.presensi.history', compact('presensi', 'statusOptions', 'mataKuliahOptions', 'filters'));
    }

    public function showScanForm()
    {
        return view('modules.Academic.presensi.scan');
    }

    public function scan(ScanPresensiRequest $request, \App\Services\AttendanceService $attendanceService)
    {
        $validated = $request->validated();

        $token = Str::upper(trim($validated['token']));

        $sesi = SesiPresensi::with('jadwal.mataKuliah')
            ->where('token', $token)
            ->where('status', 'OPEN')
            ->where('opened_at', '<=', now())
            ->where('expired_at', '>=', now())
            ->first();

        if (! $sesi) {
            return back()->withErrors(['token' => 'Token sesi tidak valid atau sudah kedaluwarsa.']);
        }

        // Optional GPS Geofencing check if coordinates provided
        if (! empty($validated['latitude']) && ! empty($validated['longitude'])) {
            $campusLat = config('siabsen.geofence.campus_lat', -6.8942);
            $campusLng = config('siabsen.geofence.campus_lng', 112.0573);
            $maxDistanceMeters = config('siabsen.geofence.max_radius_meters', 500);

            $distance = $this->calculateDistance(
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                $campusLat,
                $campusLng
            );

            if ($distance > $maxDistanceMeters) {
                return back()->withErrors(['location' => 'Presensi ditolak. Lokasi Anda terlalu jauh dari area kampus/kelas (Jarak: ' . round($distance) . ' meter).']);
            }
        }

        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        if ($mahasiswa->kelas_id !== $sesi->jadwal->kelas_id) {
            return back()->withErrors(['token' => 'Token ini bukan untuk kelas Anda.']);
        }

        $existingPresensi = Presensi::where('sesi_presensi_id', $sesi->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        if ($existingPresensi) {
            return redirect()
                ->route('mahasiswa.presensi.history')
                ->with('info', 'Anda sudah melakukan presensi sebelumnya untuk mata kuliah '.$sesi->jadwal->mataKuliah->nama.' (Pertemuan Ke-'.$sesi->pertemuan_ke.').');
        }

        $attendanceService->recordAttendance(
            $sesi,
            $mahasiswa,
            'QR',
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        return redirect()
            ->route('mahasiswa.presensi.history')
            ->with('success', 'Presensi QR berhasil dicatat untuk mata kuliah '.$sesi->jadwal->mataKuliah->nama.' (Pertemuan Ke-'.$sesi->pertemuan_ke.') pada pukul '.now()->format('H:i').'. Silakan periksa daftar riwayat presensi Anda di bawah ini.');
    }

    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function rekap(Request $request)
    {
        $statusOptions = [
            'HADIR' => 'Hadir',
            'TERLAMBAT' => 'Terlambat',
            'IZIN' => 'Izin',
            'SAKIT' => 'Sakit',
            'ALPHA' => 'Alpha',
        ];

        $filters = $request->validate([
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'mata_kuliah_id' => ['nullable', 'integer', 'exists:mata_kuliah,id'],
            'status' => ['nullable', Rule::in(array_keys($statusOptions))],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $rekapQuery = Presensi::with(['sesiPresensi.jadwal.mataKuliah', 'sesiPresensi.jadwal.kelas', 'mahasiswa.kelas']);

        if (! empty($filters['kelas_id'])) {
            $rekapQuery->whereHas('sesiPresensi.jadwal', function ($query) use ($filters) {
                $query->where('kelas_id', $filters['kelas_id']);
            });
        }

        if (! empty($filters['mata_kuliah_id'])) {
            $rekapQuery->whereHas('sesiPresensi.jadwal', function ($query) use ($filters) {
                $query->where('mata_kuliah_id', $filters['mata_kuliah_id']);
            });
        }

        if (! empty($filters['status'])) {
            $rekapQuery->where('status', $filters['status']);
        }

        if (! empty($filters['tanggal_mulai'])) {
            $rekapQuery->whereHas('sesiPresensi', function ($query) use ($filters) {
                $query->whereDate('tanggal', '>=', $filters['tanggal_mulai']);
            });
        }

        if (! empty($filters['tanggal_selesai'])) {
            $rekapQuery->whereHas('sesiPresensi', function ($query) use ($filters) {
                $query->whereDate('tanggal', '<=', $filters['tanggal_selesai']);
            });
        }

        $kelasOptions = Kelas::whereHas('jadwal.sesiPresensi.presensi')
            ->orderBy('nama_kelas')
            ->get();

        $mataKuliahOptions = MataKuliah::whereHas('jadwal.sesiPresensi.presensi')
            ->orderBy('nama')
            ->get();

        $rekap = $rekapQuery
            ->orderByDesc('waktu_presensi')
            ->paginate(20)
            ->withQueryString();

        return view('modules.Academic.presensi.rekap', compact(
            'rekap',
            'kelasOptions',
            'mataKuliahOptions',
            'statusOptions',
            'filters'
        ));
    }

    private function getRekapQuery(Request $request)
    {
        $statusOptions = [
            'HADIR' => 'Hadir',
            'TERLAMBAT' => 'Terlambat',
            'IZIN' => 'Izin',
            'SAKIT' => 'Sakit',
            'ALPHA' => 'Alpha',
        ];

        $filters = $request->validate([
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'mata_kuliah_id' => ['nullable', 'integer', 'exists:mata_kuliah,id'],
            'status' => ['nullable', Rule::in(array_keys($statusOptions))],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $rekapQuery = Presensi::with(['sesiPresensi.jadwal.mataKuliah', 'sesiPresensi.jadwal.kelas', 'mahasiswa.kelas']);

        if (! empty($filters['kelas_id'])) {
            $rekapQuery->whereHas('sesiPresensi.jadwal', function ($query) use ($filters) {
                $query->where('kelas_id', $filters['kelas_id']);
            });
        }

        if (! empty($filters['mata_kuliah_id'])) {
            $rekapQuery->whereHas('sesiPresensi.jadwal', function ($query) use ($filters) {
                $query->where('mata_kuliah_id', $filters['mata_kuliah_id']);
            });
        }

        if (! empty($filters['status'])) {
            $rekapQuery->where('status', $filters['status']);
        }

        if (! empty($filters['tanggal_mulai'])) {
            $rekapQuery->whereHas('sesiPresensi', function ($query) use ($filters) {
                $query->whereDate('tanggal', '>=', $filters['tanggal_mulai']);
            });
        }

        if (! empty($filters['tanggal_selesai'])) {
            $rekapQuery->whereHas('sesiPresensi', function ($query) use ($filters) {
                $query->whereDate('tanggal', '<=', $filters['tanggal_selesai']);
            });
        }

        return $rekapQuery->orderByDesc('waktu_presensi');
    }

    public function exportPdf(Request $request)
    {
        $rekap = $this->getRekapQuery($request)->get();
        $pdf = Pdf::loadView('modules.Academic.presensi.exports.pdf', compact('rekap'));
        return $pdf->download('rekap_presensi.pdf');
    }

    public function exportExcel(Request $request)
    {
        $rekap = $this->getRekapQuery($request)->get();
        
        $fileName = 'rekap_presensi.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        $columns = ['Tanggal', 'Mata Kuliah', 'Kelas', 'Mahasiswa', 'NIM', 'Status', 'Metode'];
        
        $callback = function() use($rekap, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            foreach ($rekap as $row) {
                fputcsv($file, [
                    $row->sesiPresensi->tanggal->format('Y-m-d'),
                    $row->sesiPresensi->jadwal->mataKuliah->nama,
                    $row->sesiPresensi->jadwal->kelas->nama_kelas,
                    $row->mahasiswa->nama,
                    $row->mahasiswa->nim,
                    $row->status,
                    $row->metode
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
