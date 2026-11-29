<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactConfirmation extends Notification
{
    public function __construct(public array $message, public string $lang = 'ja') {}

    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $ja = $this->lang !== 'en';

        $mail = (new MailMessage)
            ->subject($ja
                ? '【バクリモーター】お問い合わせを受け付けました'
                : 'Bakuri Motor received your message')
            ->greeting($ja ? "{$this->message['name']} 様" : "Hello {$this->message['name']}");

        if ($ja) {
            $mail->line('お問い合わせを受け付けました。営業時間内に折り返しご連絡します。')
                ->line('件名: '.$this->message['subject']);
        } else {
            $mail->line('We received your message and will reply during business hours.')
                ->line('Subject: '.$this->message['subject']);
        }

        return $mail;
    }
}
