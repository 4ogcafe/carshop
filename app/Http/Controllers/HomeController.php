<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(string $locale): Response
    {
        // Recommended cars. Pinned listings win; otherwise the most-viewed stock.
        $featured = CarListing::public()->where('status', 'available')
            ->where('is_featured', true)->latest()->limit(6)->get();
        if ($featured->isEmpty()) {
            $featured = CarListing::public()->where('status', 'available')
                ->orderByDesc('views')->latest()->limit(6)->get();
        }

        // Admin-pinned "Popular" cars; fall back to 6 most-inquired if none pinned
        $popular = CarListing::public()->where('status', 'available')
            ->where('is_popular', true)->latest()->get();
        if ($popular->isEmpty()) {
            $popular = CarListing::public()->where('status', 'available')
                ->withCount('inquiries')
                ->orderByDesc('inquiries_count')
                ->orderByDesc('views')
                ->limit(6)->get();
        }

        $recent = CarListing::public()->where('status', 'available')
            ->latest()->orderByDesc('id')->limit(6)->get();

        $heroRecent = CarListing::public()->where('status', 'available')
            ->latest()->orderByDesc('id')->limit(12)->get();

        $recentlySold = CarListing::public()->where('status', 'sold')
            ->orderByDesc('sold_at')->orderByDesc('updated_at')->limit(4)->get();

        $totalAvailable = CarListing::public()->where('status', 'available')->count();

        $makeCounts = Cache::remember('home:make_counts', 300, fn (): array => CarListing::public()->where('status', 'available')
            ->selectRaw('make, count(*) as cnt')
            ->groupBy('make')
            ->pluck('cnt', 'make')
            ->all());

        $bodyCounts = Cache::remember('home:body_counts', 300, fn (): array => CarListing::public()->where('status', 'available')
            ->selectRaw('body_type, count(*) as cnt')
            ->groupBy('body_type')
            ->pluck('cnt', 'body_type')
            ->all());

        $makes = collect(CarListing::makeOptions())->map(fn (string $label, string $value) => [
            'value' => $value,
            'label' => $label,
            'count' => (int) ($makeCounts[$value] ?? 0),
        ])->values();

        $bodyTypes = collect(CarListing::bodyTypeOptions())->map(fn (string $label, string $value) => [
            'value' => $value,
            'label' => $label,
            'count' => (int) ($bodyCounts[$value] ?? 0),
        ])->values();

        return Inertia::render('Home', [
            'featured'            => $featured,
            'recent'              => $recent,
            'heroRecent'          => $heroRecent,
            'popular'           => $popular,
            'recentlySold'      => $recentlySold,
            'totalAvailable'    => $totalAvailable,
            'makes'             => $makes,
            'bodyTypes'         => $bodyTypes,
            'lineId'            => SiteSetting::get('line_id', config('bakuri.line_id')),
            'lineQr'            => SiteSetting::get('line_qr', config('bakuri.line_qr')),
            'heroHeadlineJa'      => SiteSetting::get('hero_headline_ja', '在庫車両一覧'),
            'heroHeadlineEn'      => SiteSetting::get('hero_headline_en', 'Our Stock List'),
            'heroSubtitleJa'      => SiteSetting::get('hero_subtitle_ja', '厳選した優良中古車を豊富に取り揃えています。'),
            'heroSubtitleEn'      => SiteSetting::get('hero_subtitle_en', 'Choose from a wide range of quality used cars.'),
            'heroBackgroundImage' => $this->resolvePublicImage(SiteSetting::get('hero_background_image')),
            'heroCornerImage'     => $this->resolvePublicImage(SiteSetting::get('hero_corner_image')),
            'heroBrandLogo'       => $this->resolvePublicImage(SiteSetting::get('hero_brand_logo')),
        ]);
    }

    private function resolvePublicImage(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        if (preg_match('/^(https?:)?\/\//i', $path) || str_starts_with($path, '/')) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        // Return without an existence check; CSS background-image and <img @error> handle missing files gracefully
        return $normalized;
    }
}
