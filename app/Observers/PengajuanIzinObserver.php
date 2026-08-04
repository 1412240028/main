<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\PengajuanIzin;
use Illuminate\Support\Facades\Storage;

class PengajuanIzinObserver
{
    public function created(PengajuanIzin $izin): void
    {
        ActivityLog::log(
            'IZIN_SUBMIT',
            "Pengajuan izin/sakit baru #{$izin->id} ({$izin->jenis}) diajukan oleh User ID: {$izin->user_id}."
        );
    }

    public function updated(PengajuanIzin $izin): void
    {
        if ($izin->isDirty('status')) {
            ActivityLog::log(
                'IZIN_STATUS_CHANGE',
                "Status pengajuan izin #{$izin->id} diubah menjadi {$izin->status} oleh User ID: " . (auth()->id() ?? 'System') . "."
            );
        }
    }

    public function deleting(PengajuanIzin $izin): void
    {
        if ($izin->file_bukti && Storage::disk('public')->exists($izin->file_bukti)) {
            Storage::disk('public')->delete($izin->file_bukti);
        }
    }

    public function deleted(PengajuanIzin $izin): void
    {
        ActivityLog::log(
            'IZIN_DELETE',
            "Pengajuan izin #{$izin->id} dihapus dari sistem."
        );
    }
}
