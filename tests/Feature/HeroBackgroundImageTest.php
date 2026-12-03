<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettingsPage;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class HeroBackgroundImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_receives_null_hero_images_by_default(): void
    {
        $response = $this->get('/ja');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('heroBackgroundImage', null)
            ->where('heroCornerImage', null)
        );
    }

    public function test_home_page_receives_configured_hero_images_and_subtitles(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero/showroom.jpg', 'fake-image');
        Storage::disk('public')->put('hero/badge.png', 'fake-image');

        SiteSetting::set('hero_background_image', 'hero/showroom.jpg');
        SiteSetting::set('hero_corner_image', 'hero/badge.png');
        SiteSetting::set('hero_subtitle_ja', 'テストサブタイトル');
        SiteSetting::set('hero_subtitle_en', 'Test Subtitle');

        $response = $this->get('/ja');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('heroBackgroundImage', 'hero/showroom.jpg')
            ->where('heroCornerImage', 'hero/badge.png')
            ->where('heroSubtitleJa', 'テストサブタイトル')
            ->where('heroSubtitleEn', 'Test Subtitle')
        );
    }

    public function test_home_page_returns_null_when_configured_hero_images_are_missing_on_disk(): void
    {
        Storage::fake('public');

        SiteSetting::set('hero_background_image', 'hero/missing-bg.webp');
        SiteSetting::set('hero_corner_image', 'hero/missing-corner.webp');
        SiteSetting::set('hero_brand_logo', 'hero/missing-logo.webp');

        $response = $this->get('/ja');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('heroBackgroundImage', null)
            ->where('heroCornerImage', null)
            ->where('heroBrandLogo', null)
        );
    }

    public function test_admin_can_upload_and_clear_hero_images_in_site_settings(): void
    {
        Storage::fake('public');

        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        $bgFile = UploadedFile::fake()->image('hero-banner.jpg', 1920, 1080);
        $cornerFile = UploadedFile::fake()->image('hero-corner.png', 400, 200);

        Livewire::test(SiteSettingsPage::class)
            ->fillForm([
                'hero_background_image' => $bgFile,
                'hero_corner_image' => $cornerFile,
                'hero_subtitle_ja' => '厳選中古車一覧',
                'hero_subtitle_en' => 'Quality Used Cars',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $savedBgPath = SiteSetting::get('hero_background_image');
        $savedCornerPath = SiteSetting::get('hero_corner_image');

        $this->assertNotNull($savedBgPath);
        $this->assertStringStartsWith('hero/', $savedBgPath);
        Storage::disk('public')->assertExists($savedBgPath);

        $this->assertNotNull($savedCornerPath);
        $this->assertStringStartsWith('hero/', $savedCornerPath);
        Storage::disk('public')->assertExists($savedCornerPath);

        $this->assertSame('厳選中古車一覧', SiteSetting::get('hero_subtitle_ja'));
        $this->assertSame('Quality Used Cars', SiteSetting::get('hero_subtitle_en'));

        Livewire::test(SiteSettingsPage::class)
            ->fillForm([
                'hero_background_image' => null,
                'hero_corner_image' => null,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertNull(SiteSetting::get('hero_background_image'));
        $this->assertNull(SiteSetting::get('hero_corner_image'));
        Storage::disk('public')->assertMissing($savedBgPath);
        Storage::disk('public')->assertMissing($savedCornerPath);
    }
}
