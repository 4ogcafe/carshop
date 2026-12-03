<?php

namespace App\Providers;

use App\Models\CarListing;
use App\Models\SiteSetting;
use App\Observers\CarListingObserver;
use App\Services\MailConfigService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        CarListing::observe(CarListingObserver::class);
        MailConfigService::apply();

        RateLimiter::for('public-forms', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        if (app()->environment('production')) {
            URL::forceScheme('https');
            config(['session.secure' => true]);

            if (config('app.debug')) {
                throw new \RuntimeException('APP_DEBUG must be false in production.');
            }
            if ((string) config('database.connections.mysql.password') === '') {
                throw new \RuntimeException('DB_PASSWORD must be set in production.');
            }

            if (! app()->runningInConsole()) {
                try {
                    if (! Cache::has('hero_bg_seeded_v2')) {
                        $knownFile = 'hero/UmM6Mejd8264Nj8A7y6fSEkEVrGnemEyuVncyFaG.webp';
                        $existing  = SiteSetting::where('key', 'hero_background_image')
                            ->whereNotNull('value')
                            ->where('value', '!=', '')
                            ->value('value');
                        $existingOnDisk = $existing && file_exists(public_path('media/'.ltrim($existing, '/')));
                        if (! $existingOnDisk && file_exists(public_path('media/'.$knownFile))) {
                            SiteSetting::set('hero_background_image', $knownFile);
                        }
                        Cache::put('hero_bg_seeded_v2', true, 86400 * 365);
                    }
                } catch (\Throwable) {
                    // never break a request over this
                }
            }
        }

        Inertia::share([
            'phone'   => config('bakuri.phone'),
            'line_id' => config('bakuri.line_id'),
            'line_qr' => config('bakuri.line_qr'),
        ]);
    }
}
