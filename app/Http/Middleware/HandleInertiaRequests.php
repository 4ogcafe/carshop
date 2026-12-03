<?php

namespace App\Http\Middleware;

use App\Models\Page;
use App\Models\SiteSetting;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'locale' => fn () => app()->getLocale(),
            'seo' => fn () => Seo::forRequest($request),
            'flash' => [
                'success' => $request->session()->get('success'),
            ],
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'phone'          => fn () => SiteSetting::get('phone', config('bakuri.phone')),
            'line_id'        => fn () => SiteSetting::get('line_id', config('bakuri.line_id')),
            'address'        => fn () => SiteSetting::get('address', config('bakuri.address')),
            'map_url'        => fn () => SiteSetting::get('map_url', config('bakuri.map_url')),
            'business_hours' => fn () => SiteSetting::get('business_hours', ''),
            'carsensor_url'  => fn () => SiteSetting::get('carsensor_url', 'https://www.carsensor.net/shop/tochigi/329057001/#contents'),
            'footerPages' => fn () => Cache::remember('footer_pages', 600, fn (): array => Page::published()
                ->where('show_in_footer', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['slug', 'title_ja', 'title_en'])
                ->toArray()),
        ]);
    }
}
