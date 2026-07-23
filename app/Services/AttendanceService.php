<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function recordAttendance(SesiPresensi $sesi, Mahasiswa $mahasiswa, string $method = 'QR', ?float $latitude = null, ?float $longitude = null): Presensi
    {
        $existing = Presensi::where('sesi_presensi_id', $sesi->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $presensi = Presensi::create([
            'sesi_presensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'HADIR',
            'metode' => $method,
            'waktu_presensi' => now(),
        ]);

        ActivityLog::log(
            'PRESENSI_SUBMIT',
            "Mahasiswa {$mahasiswa->nama} ({$mahasiswa->nim}) berhasil presensi via {$method} pada sesi #{$sesi->id} (Mata Kuliah: {$sesi->jadwal->mataKuliah->nama})."
        );

        return $presensi;
    }
}
