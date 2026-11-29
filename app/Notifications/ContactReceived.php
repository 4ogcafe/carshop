<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactReceived extends Notification
{
    public function __construct(public array $message) {}

    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $subject = str_replace(["\r", "\n"], '', (string) $this->message['subject']);

        return (new MailMessage)
            ->subject("【バクリモーター】{$subject}")
            ->replyTo($this->message['email'], $this->message['name'])
            ->greeting('ウェブサイトからお問い合わせが届きました')
            ->line("お名前: {$this->message['name']}")
            ->line("メール: {$this->message['email']}")
            ->line('電話: '.($this->message['phone'] ?: '未記入'))
            ->line("件名: {$subject}")
            ->line('メッセージ:')
            ->line($this->message['message']);
    }
}
