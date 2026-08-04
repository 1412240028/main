<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\SesiPresensi;

class SesiPresensiObserver
{
    public function created(SesiPresensi $sesi): void
    {
        ActivityLog::log(
            'SESI_CREATE',
            "Sesi presensi baru #{$sesi->id} (Pertemuan Ke-{$sesi->pertemuan_ke}) dibuat untuk Jadwal ID: {$sesi->jadwal_id}."
        );
    }

    public function updated(SesiPresensi $sesi): void
    {
        if ($sesi->isDirty('status') && $sesi->status === 'CLOSED') {
            ActivityLog::log(
                'SESI_CLOSE',
                "Sesi presensi #{$sesi->id} resmi ditutup."
            );
        } elseif ($sesi->isDirty('token')) {
            ActivityLog::log(
                'SESI_TOKEN_ROTATE',
                "Token QR Code pada sesi #{$sesi->id} telah dirotasi."
            );
        }
    }
}
