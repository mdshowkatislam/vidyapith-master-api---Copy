<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;


class WebNotification extends Notification 
{
    public function toFirebase($notifiable)
    {
        return CloudMessage::new()
            ->withNotification([
                'title' => 'New Notification',
                'body' => 'This is a web notification from your Laravel app!',
            ]);
    }
}
