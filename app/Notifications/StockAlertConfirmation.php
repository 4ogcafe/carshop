<?php

namespace App\Notifications;

use App\Models\StockAlert;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StockAlertConfirmation extends Notification
{
    public function __construct(public StockAlert $alert, public string $lang = 'ja') {}

    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $ja = $this->lang !== 'en';
        $name = $this->alert->name ?: ($ja ? 'お客' : 'there');

        $mail = (new MailMessage)
            ->subject($ja
                ? '【バクリモーター】入荷通知を登録しました'
                : 'Bakuri Motor stock alert is on')
            ->greeting($ja ? "{$name} 様" : "Hello {$name}");

        if ($ja) {
            $mail->line('ご希望に近い車両が入荷したら、このメールアドレスにお知らせします。')
                ->action('在庫一覧を見る', url('/ja/cars'));
        } else {
            $mail->line('We will email you when a car close to your request arrives.')
                ->action('Browse Inventory', url('/en/cars'));
        }

        return $mail;
    }
}
