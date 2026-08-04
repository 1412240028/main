<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\KomplainPresensi;
use Illuminate\Support\Facades\Storage;

class KomplainPresensiObserver
{
    public function created(KomplainPresensi $komplain): void
    {
        ActivityLog::log(
            'KOMPLAIN_SUBMIT',
            "Komplain presensi baru #{$komplain->id} dibuat oleh Mahasiswa ID: {$komplain->mahasiswa_id} untuk Sesi ID: {$komplain->sesi_presensi_id}."
        );
    }

    public function updated(KomplainPresensi $komplain): void
    {
        if ($komplain->isDirty('status')) {
            ActivityLog::log(
                'KOMPLAIN_STATUS_CHANGE',
                "Status komplain #{$komplain->id} diubah menjadi {$komplain->status}."
            );
        }
    }

    public function deleting(KomplainPresensi $komplain): void
    {
        if ($komplain->bukti && Storage::disk('public')->exists($komplain->bukti)) {
            Storage::disk('public')->delete($komplain->bukti);
        }
    }

    public function deleted(KomplainPresensi $komplain): void
    {
        ActivityLog::log(
            'KOMPLAIN_DELETE',
            "Komplain presensi #{$komplain->id} dihapus dari sistem."
        );
    }
}
