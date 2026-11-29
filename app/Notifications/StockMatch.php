<?php

namespace App\Notifications;

use App\Models\CarListing;
use App\Models\StockAlert;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StockMatch extends Notification
{
    public function __construct(public StockAlert $alert, public CarListing $car) {}

    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $name = $this->alert->name ?: 'お客';
        $carName = trim("{$this->car->make} {$this->car->model}");
        $url = url('/ja/cars/'.$this->car->id);

        return (new MailMessage)
            ->subject("【バクリモーター】ご希望に近い車両が入荷しました")
            ->greeting("{$name} 様")
            ->line("{$carName}（{$this->car->year}年式）が入荷しました。")
            ->line('本体価格: ¥'.number_format((int) $this->car->price))
            ->action('車両を見る', $url)
            ->line('A similar car is now in stock. Open the link above to see it.');
    }
}
