<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;

class LineNotifyChannel
{
    public function send(mixed $notifiable, Notification $notification): void
    {
        $token = $notifiable->routeNotificationFor('line_notify');

        if (empty($token)) {
            return;
        }

        $message = $notification->toLineNotify($notifiable);

        Http::withToken($token, 'Bearer')
            ->asForm()
            ->post('https://notify-api.line.me/api/notify', [
                'message' => $message,
            ]);
    }
}
