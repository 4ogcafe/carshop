<?php

namespace App\Notifications;

use App\Support\ShopMail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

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
        $subject = $ja
            ? '【バクリモーター】お問い合わせを受け付けました'
            : 'Bakuri Motor — We received your message';

        return (new MailMessage)
            ->subject($subject)
            ->replyTo(ShopMail::replyToAddress(), $ja ? 'バクリモーター' : 'Bakuri Motor')
            ->withSymfonyMessage(function (Email $message): void {
                $message->getHeaders()->addTextHeader('Auto-Submitted', 'auto-replied');
            })
            ->view(['html' => 'emails.contact-customer', 'text' => 'emails.contact-customer-text'], [
                'title'   => $subject,
                'lang'    => $ja ? 'ja' : 'en',
                'contact' => $this->message,
                'homeUrl' => url($ja ? '/ja' : '/en'),
                'shop'    => ShopMail::shopInfo(),
            ]);
    }
}
