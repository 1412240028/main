<?php

namespace App\Notifications;

use App\Models\KomplainPresensi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class KomplainStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public KomplainPresensi $komplain)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Tanggapan Komplain Presensi',
            'message' => "Komplain presensi Anda telah ditanggapi dengan status: {$this->komplain->status}.",
            'status' => $this->komplain->status,
            'url' => route('komplain.index'),
        ];
    }
}
