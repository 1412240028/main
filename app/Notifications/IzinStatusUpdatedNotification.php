<?php

namespace App\Notifications;

use App\Models\PengajuanIzin;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IzinStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public PengajuanIzin $izin)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Status Pengajuan Izin',
            'message' => "Pengajuan {$this->izin->jenis} Anda pada tanggal {$this->izin->tanggal} telah {$this->izin->status}.",
            'status' => $this->izin->status,
            'url' => route('izin.index'),
        ];
    }
}
