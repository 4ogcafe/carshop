<?php

namespace App\Notifications;

use App\Channels\LineNotifyChannel;
use App\Models\CarListing;
use App\Models\Inquiry;
use App\Support\ShopMail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InquiryReceived extends Notification
{
    public function __construct(public Inquiry $inquiry) {}

    public function via(mixed $notifiable): array
    {
        return ['mail', LineNotifyChannel::class];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $car = $this->inquiry->carListing;
        $carName = trim(CarListing::makeLabel($car->make).' '.$car->model);
        $contactMethodLabel = match ($this->inquiry->preferred_contact) {
            'phone' => '電話',
            'line'  => 'LINE',
            default => 'メール',
        };

        $subject = "【バクリモーター】車両お問い合わせ: {$carName}";

        return (new MailMessage)
            ->subject($subject)
            ->replyTo($this->inquiry->email, $this->inquiry->full_name)
            ->view(['html' => 'emails.inquiry-owner', 'text' => 'emails.inquiry-owner-text'], [
                'title'              => $subject,
                'lang'               => 'ja',
                'inquiry'            => $this->inquiry,
                'car'                => $car,
                'carName'            => $carName,
                'contactMethodLabel' => $contactMethodLabel,
                'carUrl'             => url("/ja/cars/{$car->id}"),
                'adminUrl'           => url('/admin/inquiries'),
                'shop'               => ShopMail::shopInfo(),
            ]);
    }

    public function toLineNotify(mixed $notifiable): string
    {
        $car = $this->inquiry->carListing;

        return "\n【新しいお問い合わせ】\n"
            . "車両: {$car->make} {$car->model} ({$car->year}年)\n"
            . "お名前: {$this->inquiry->full_name}\n"
            . "電話: {$this->inquiry->phone}\n"
            . "希望連絡方法: {$this->inquiry->preferred_contact}";
    }
}
