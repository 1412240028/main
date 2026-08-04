<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Illuminate\Http\Request;

class PengajuanIzinController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'mahasiswa') {
            $izin = PengajuanIzin::where('user_id', $user->id)->latest()->get();

            return view('modules.Academic.izin.mahasiswa_index', compact('izin'));
        } elseif ($user->role === 'dosen') {
            // Dosen melihat pengajuan izin mahasiswa untuk kelasnya
            $dosen = $user->dosen;
            $jadwalIds = $dosen ? Jadwal::where('dosen_id', $dosen->id)->pluck('id') : collect();
            $izin = PengajuanIzin::whereIn('jadwal_id', $jadwalIds)
                ->with('user.mahasiswa')
                ->latest()
                ->get();

            return view('modules.Academic.izin.dosen_index', compact('izin'));
        }

        // Admin
        $izin = PengajuanIzin::with('user')->latest()->get();

        return view('modules.Academic.izin.admin_index', compact('izin'));
    }

    public function create()
    {
        $user = auth()->user();
        $jadwal = collect();
        if ($user->role === 'mahasiswa') {
            $mahasiswa = $user->mahasiswa;
            $jadwal = $mahasiswa ? Jadwal::with('mataKuliah')->where('kelas_id', $mahasiswa->kelas_id)->get() : collect();
        }

        return view('modules.Academic.izin.create', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:SAKIT,IZIN',
            'keterangan' => 'required|string|max:500',
            'jadwal_id' => 'nullable|exists:jadwal,id',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['status'] = 'PENDING';

        if ($request->hasFile('file_bukti')) {
            $data['file_bukti'] = $request->file('file_bukti')->store('bukti_izin', 'public');
        }

        PengajuanIzin::create($data);

        return redirect()->route('dashboard')->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    public function approve(PengajuanIzin $izin)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya Admin yang berhak menyetujui pengajuan izin.');
        }

        // Simple approve logic
        $izin->update([
            'status' => 'APPROVED',
            'approved_by' => auth()->id(),
        ]);

        // Auto create presensi record if this is specific to a Jadwal/Sesi
        if ($izin->jadwal_id && $izin->user && $izin->user->mahasiswa) {
            $sesi = SesiPresensi::where('jadwal_id', $izin->jadwal_id)
                ->whereDate('tanggal', $izin->tanggal)
                ->first();

            if ($sesi) {
                Presensi::updateOrCreate(
                    [
                        'sesi_presensi_id' => $sesi->id,
                        'mahasiswa_id' => $izin->user->mahasiswa->id,
                    ],
                    [
                        'status' => $izin->jenis, // SAKIT or IZIN
                        'metode' => 'MANUAL',
                        'waktu_presensi' => now(),
                        'catatan' => 'Auto-generated from approved Izin/Sakit: ' . $izin->keterangan,
                    ]
                );
            }
        }

        if ($izin->user) {
            $izin->user->notify(new \App\Notifications\IzinStatusUpdatedNotification($izin));
        }

        return back()->with('success', 'Izin disetujui.');
    }

    public function reject(PengajuanIzin $izin)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya Admin yang berhak menolak pengajuan izin.');
        }

        $izin->update([
            'status' => 'REJECTED',
            'approved_by' => auth()->id(),
        ]);

        if ($izin->user) {
            $izin->user->notify(new \App\Notifications\IzinStatusUpdatedNotification($izin));
        }

        return back()->with('success', 'Izin ditolak.');
    }
}
