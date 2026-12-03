<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Services\MailConfigService;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationSender;
use Throwable;

class ShopMail
{
    /** @return list<string> */
    public static function shopRecipients(): array
    {
        $configured = self::valid([SiteSetting::get('notification_email')]);
        if ($configured !== []) {
            return $configured;
        }

        return self::valid([config('bakuri.inquiry_email')]);
    }

    public static function replyToAddress(): string
    {
        return self::shopRecipients()[0]
            ?? (string) config('mail.from.address', 'info@bakurimotor.jp');
    }

    /** @return array{phone: string, address: string, hours: string, url: string} */
    public static function shopInfo(): array
    {
        return [
            'phone'   => (string) SiteSetting::get('phone', config('bakuri.phone', '')),
            'address' => (string) SiteSetting::get('address', config('bakuri.address', '')),
            'hours'   => trim((string) SiteSetting::get('business_hours', '')),
            'url'     => rtrim((string) config('app.url', 'https://bakurimotor.jp'), '/'),
        ];
    }

    /** @param list<string|null> $addresses */
    public static function valid(array $addresses): array
    {
        $clean = [];
        foreach ($addresses as $address) {
            $address = trim((string) $address);
            if (filter_var($address, FILTER_VALIDATE_EMAIL)) {
                $clean[strtolower($address)] = $address;
            }
        }

        return array_values($clean);
    }

    public static function send(?string $to, Notification $notification): bool
    {
        MailConfigService::apply();

        $sent = false;

        foreach (self::valid([$to]) as $address) {
            try {
                NotificationSender::route('mail', $address)->notifyNow($notification);
                $sent = true;
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $sent;
    }

    public static function sendShop(Notification $notification): void
    {
        foreach (self::shopRecipients() as $address) {
            self::send($address, $notification);
        }
    }
}
