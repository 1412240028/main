<?php

namespace App\Http\Controllers;

use App\Models\KomplainPresensi;
use App\Models\SesiPresensi;
use Illuminate\Http\Request;

class KomplainPresensiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'mahasiswa') {
            $mahasiswaId = $user->mahasiswa?->id;
            $komplain = $mahasiswaId ? KomplainPresensi::where('mahasiswa_id', $mahasiswaId)->latest()->get() : collect();

            return view('modules.Academic.komplain.mahasiswa_index', compact('komplain'));
        } elseif ($user->role === 'dosen') {
            $dosen = $user->dosen;
            $jadwalIds = $dosen ? $dosen->jadwal()->pluck('id') : collect();
            $sesiIds = SesiPresensi::whereIn('jadwal_id', $jadwalIds)->pluck('id');
            $komplain = KomplainPresensi::whereIn('sesi_presensi_id', $sesiIds)
                ->with('mahasiswa', 'sesiPresensi.jadwal.mataKuliah')
                ->latest()
                ->get();

            return view('modules.Academic.komplain.dosen_index', compact('komplain'));
        }

        $komplain = KomplainPresensi::with('mahasiswa', 'sesiPresensi.jadwal.mataKuliah')->latest()->get();

        return view('modules.Academic.komplain.admin_index', compact('komplain'));
    }

    public function create()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $sesi = collect();

        if ($mahasiswa) {
            $sesi = SesiPresensi::with('jadwal.mataKuliah')->whereHas('jadwal', function ($q) use ($mahasiswa) {
                $q->where('kelas_id', $mahasiswa->kelas_id);
            })->latest('tanggal')->get();
        }

        return view('modules.Academic.komplain.create', compact('sesi'));
    }

    public function store(Request $request)
    {
        $mahasiswa = auth()->user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Akun Anda belum terhubung dengan data mahasiswa.');

        $request->validate([
            'sesi_presensi_id' => 'required|exists:sesi_presensi,id',
            'alasan' => 'required|string|max:500',
            'bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        $data['mahasiswa_id'] = $mahasiswa->id;
        $data['status'] = 'PENDING';

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('bukti_komplain', 'public');
        }

        KomplainPresensi::create($data);

        return redirect()->route('dashboard')->with('success', 'Komplain presensi berhasil dikirim.');
    }

    public function resolve(Request $request, KomplainPresensi $komplain)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya Admin yang berhak menyetujui komplain presensi.');
        }

        $request->validate(['tanggapan' => 'required|string']);

        $komplain->update([
            'status' => 'RESOLVED',
            'tanggapan' => $request->tanggapan,
        ]);

        if ($komplain->mahasiswa && $komplain->mahasiswa->user) {
            $komplain->mahasiswa->user->notify(new \App\Notifications\KomplainStatusUpdatedNotification($komplain));
        }

        return back()->with('success', 'Komplain diselesaikan.');
    }

    public function reject(Request $request, KomplainPresensi $komplain)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya Admin yang berhak menolak komplain presensi.');
        }

        $request->validate(['tanggapan' => 'required|string']);

        $komplain->update([
            'status' => 'REJECTED',
            'tanggapan' => $request->tanggapan,
        ]);

        if ($komplain->mahasiswa && $komplain->mahasiswa->user) {
            $komplain->mahasiswa->user->notify(new \App\Notifications\KomplainStatusUpdatedNotification($komplain));
        }

        return back()->with('success', 'Komplain ditolak.');
    }
}
