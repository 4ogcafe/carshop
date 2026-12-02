<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MailConfigService
{
    public static function apply(): void
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $enabled = SiteSetting::get('smtp_enabled');
            if ($enabled !== '1' && $enabled !== 1 && $enabled !== true) {
                return;
            }

            $host = trim((string) SiteSetting::get('smtp_host', ''));
            if ($host === '') {
                return;
            }

            $port = (int) (SiteSetting::get('smtp_port') ?: 465);
            $scheme = (string) (SiteSetting::get('smtp_scheme') ?: ($port === 465 ? 'smtps' : 'smtp'));
            $username = SiteSetting::get('smtp_username');
            $fromAddress = trim((string) SiteSetting::get('smtp_from_address', ''));
            $fromName = trim((string) SiteSetting::get('smtp_from_name', ''));

            $password = config('mail.mailers.smtp.password');
            $encryptedPassword = SiteSetting::get('smtp_password_encrypted');
            if (is_string($encryptedPassword) && $encryptedPassword !== '') {
                $password = Crypt::decryptString($encryptedPassword);
            }

            config([
                'mail.default'                 => 'smtp',
                'mail.mailers.smtp.host'       => $host,
                'mail.mailers.smtp.port'       => $port,
                'mail.mailers.smtp.scheme'     => $scheme,
                'mail.mailers.smtp.username'   => $username ?: null,
                'mail.mailers.smtp.password'   => $password ?: null,
                'mail.from.address'            => $fromAddress !== '' ? $fromAddress : ($username ?: config('mail.from.address')),
                'mail.from.name'               => $fromName !== '' ? $fromName : config('app.name'),
            ]);

            if (app()->resolved('mail.manager')) {
                app('mail.manager')->purge('smtp');
            }
        } catch (Throwable $e) {
            Log::warning('Failed to apply dynamic SMTP settings from SiteSetting.', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
