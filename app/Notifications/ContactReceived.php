<?php

namespace App\Notifications;

use App\Support\ShopMail;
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
        $cleanSubject = str_replace(["\r", "\n"], '', (string) $this->message['subject']);
        $subject = "【バクリモーター】お問い合わせ: {$cleanSubject}";

        return (new MailMessage)
            ->subject($subject)
            ->replyTo($this->message['email'], $this->message['name'])
            ->view(['html' => 'emails.contact-owner', 'text' => 'emails.contact-owner-text'], [
                'title'   => $subject,
                'lang'    => 'ja',
                'contact' => $this->message,
                'subject' => $cleanSubject,
                'shop'    => ShopMail::shopInfo(),
            ]);
    }
}
