<?php

namespace App\Notifications;

use App\Models\StockAlert;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StockAlertReceived extends Notification
{
    public function __construct(public StockAlert $alert) {}

    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('【バクリモーター】入荷通知の登録')
            ->replyTo($this->alert->email, $this->alert->name ?: $this->alert->email)
            ->greeting('入荷通知が登録されました')
            ->line('お名前: '.($this->alert->name ?: '未記入'))
            ->line("メール: {$this->alert->email}")
            ->line('メーカー: '.($this->alert->make ?: '指定なし'))
            ->line('ボディ: '.($this->alert->body_type ?: '指定なし'))
            ->line('予算上限: '.($this->alert->max_price ? '¥'.number_format((int) $this->alert->max_price) : '指定なし'));
    }
}
