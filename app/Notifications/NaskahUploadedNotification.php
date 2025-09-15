<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class NaskahUploadedNotification extends Notification
{
    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Penulis mengupload naskah baru',
            'url' => route('penerbit.dashboardNaskah')
        ];
    }
}
