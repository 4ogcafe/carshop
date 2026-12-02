<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettingsPage;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\MailConfigService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class SmtpSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_encrypted_smtp_settings_and_apply_mail_config(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        Livewire::test(SiteSettingsPage::class)
            ->fillForm([
                'smtp_enabled'      => true,
                'smtp_host'         => 'smtp.hostinger.com',
                'smtp_port'         => '465',
                'smtp_scheme'       => 'smtps',
                'smtp_username'     => 'info@bakurimotor.jp',
                'smtp_password'     => 'super-secret-pass',
                'smtp_from_address' => 'info@bakurimotor.jp',
                'smtp_from_name'    => 'Bakuri Motor',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $storedEncrypted = SiteSetting::where('key', 'smtp_password_encrypted')->value('value');
        $this->assertNotNull($storedEncrypted);
        $this->assertNotSame('super-secret-pass', $storedEncrypted);
        $this->assertSame('super-secret-pass', Crypt::decryptString($storedEncrypted));
        $this->assertNull(SiteSetting::where('key', 'smtp_password')->value('value'));

        MailConfigService::apply();

        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.hostinger.com', config('mail.mailers.smtp.host'));
        $this->assertSame(465, config('mail.mailers.smtp.port'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('info@bakurimotor.jp', config('mail.mailers.smtp.username'));
        $this->assertSame('super-secret-pass', config('mail.mailers.smtp.password'));
        $this->assertSame('info@bakurimotor.jp', config('mail.from.address'));
        $this->assertSame('Bakuri Motor', config('mail.from.name'));

        // Re-saving without entering a new password preserves the encrypted password
        Livewire::test(SiteSettingsPage::class)
            ->fillForm([
                'smtp_enabled'  => true,
                'smtp_host'     => 'smtp.hostinger.com',
                'smtp_port'     => '465',
                'smtp_scheme'   => 'smtps',
                'smtp_username' => 'info@bakurimotor.jp',
                'smtp_password' => '',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $stillEncrypted = SiteSetting::where('key', 'smtp_password_encrypted')->value('value');
        $this->assertSame('super-secret-pass', Crypt::decryptString($stillEncrypted));
    }

    public function test_admin_can_send_test_email_action(): void
    {
        Mail::fake();

        $manager = User::factory()->create([
            'role'  => 'manager',
            'email' => 'admin@bakurimotor.jp',
        ]);
        $this->actingAs($manager);

        Livewire::test(SiteSettingsPage::class)
            ->callAction('sendTestMail', data: [
                'test_email' => 'receiver@example.com',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified();
    }
}
