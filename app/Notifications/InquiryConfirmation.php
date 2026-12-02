<?php

namespace App\Notifications;

use App\Models\CarListing;
use App\Models\Inquiry;
use App\Support\ShopMail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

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
        $carName = $ja
            ? trim(CarListing::makeLabel($car->make).' '.$car->model)
            : trim("{$car->make} {$car->model}");

        $contactMethodLabel = $ja
            ? match ($this->inquiry->preferred_contact) {
                'phone' => '電話',
                'line'  => 'LINE',
                default => 'メール',
            }
            : match ($this->inquiry->preferred_contact) {
                'phone' => 'Phone',
                'line'  => 'LINE',
                default => 'Email',
            };

        $subject = $ja
            ? '【バクリモーター】お問い合わせを受け付けました'
            : 'Bakuri Motor — We received your vehicle inquiry';

        return (new MailMessage)
            ->subject($subject)
            ->replyTo(ShopMail::replyToAddress(), $ja ? 'バクリモーター' : 'Bakuri Motor')
            ->withSymfonyMessage(function (Email $message): void {
                $message->getHeaders()->addTextHeader('Auto-Submitted', 'auto-replied');
            })
            ->view(['html' => 'emails.inquiry-customer', 'text' => 'emails.inquiry-customer-text'], [
                'title'              => $subject,
                'lang'               => $ja ? 'ja' : 'en',
                'inquiry'            => $this->inquiry,
                'car'                => $car,
                'carName'            => $carName,
                'contactMethodLabel' => $contactMethodLabel,
                'carUrl'             => url(($ja ? '/ja/cars/' : '/en/cars/').$car->id),
                'shop'               => ShopMail::shopInfo(),
            ]);
    }
}
