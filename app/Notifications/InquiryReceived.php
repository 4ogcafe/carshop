<?php

namespace App\Notifications;

use App\Channels\LineNotifyChannel;
use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InquiryReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Inquiry $inquiry) {}

    public function via(mixed $notifiable): array
    {
        return ['mail', LineNotifyChannel::class];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $car = $this->inquiry->carListing;

        return (new MailMessage)
            ->subject("【バクリモーター】新しいお問い合わせ: {$car->make} {$car->model}")
            ->greeting('新しいお問い合わせが届きました')
            ->line("車両: {$car->make} {$car->model} ({$car->year}年)")
            ->line("お名前: {$this->inquiry->full_name}")
            ->line("電話: {$this->inquiry->phone}")
            ->line("メール: {$this->inquiry->email}")
            ->line("ご希望連絡方法: {$this->inquiry->preferred_contact}")
            ->line("ご希望来店日: " . ($this->inquiry->preferred_viewing_date ?? '未記入'))
            ->line("メッセージ: " . ($this->inquiry->message ?? '---'));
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
