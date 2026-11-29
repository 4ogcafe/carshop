<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InquiryConfirmation extends Notification
{
    public function __construct(public Inquiry $inquiry, public string $lang = 'ja') {}

    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $car = $this->inquiry->carListing;
        $ja = $this->lang !== 'en';
        $carName = trim("{$car->make} {$car->model}");

        $mail = (new MailMessage)
            ->subject($ja
                ? "【バクリモーター】お問い合わせを受け付けました"
                : 'Bakuri Motor received your inquiry')
            ->greeting($ja ? "{$this->inquiry->full_name} 様" : "Hello {$this->inquiry->full_name}");

        if ($ja) {
            $mail->line("{$carName}（{$car->year}年式）についてのお問い合わせを受け付けました。")
                ->line('営業時間内に担当者からご連絡します。')
                ->line('月〜土 9:00–18:00（日・祝定休）');
        } else {
            $mail->line("We received your inquiry about the {$car->year} {$carName}.")
                ->line('We will contact you during business hours.')
                ->line('Monday–Saturday 9:00–18:00. Closed Sundays and holidays.');
        }

        return $mail;
    }
}
