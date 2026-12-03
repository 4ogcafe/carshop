<?php

namespace App\Support;

use App\Models\CarListing;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class Seo
{
    public static function forRequest(Request $request): array
    {
        $locale = in_array($request->segment(1), ['ja', 'en'], true) ? $request->segment(1) : 'ja';
        $ja = $locale === 'ja';
        $route = $request->route()?->getName();
        $canonical = url($request->path());
        $pageNumber = (int) $request->query('page', 1);
        $hasFilterParams = count(array_diff(array_keys($request->query()), ['page'])) > 0;
        if (in_array($route, ['cars.index', 'blog.index'], true) && $pageNumber > 1 && ! $hasFilterParams) {
            $canonical .= '?page='.$pageNumber;
        }
        $robots = 'index, follow';

        $title = $ja ? '栃木市の中古車 | バクリモーター' : 'Used cars in Tochigi | Bakuri Motor';
        $description = $ja
            ? '栃木県栃木市の中古車店バクリモーター。軽自動車からミニバンまで、状態と価格の根拠を店頭でご案内します。月〜土 9:00–18:00。'
            : 'Bakuri Motor is a used-car shop in Tochigi City, Japan. We explain the condition and the price of each car before you buy.';

        $heroBg = SiteSetting::get('hero_background_image');
        $image = ($route === 'home' && is_string($heroBg) && $heroBg !== '')
            ? url(Media::url($heroBg))
            : url('/images/logo.webp');
        $ogType = 'website';
        $brand = $ja ? 'バクリモーター' : 'Bakuri Motor';
        $crumbs = [['name' => $ja ? 'トップ' : 'Home', 'url' => url("/{$locale}")]];
        $extra = [];

        if ($route === 'cars.index') {
            $title = $ja ? '中古車在庫一覧 | バクリモーター' : 'Used car inventory | Bakuri Motor';
            $description = $ja
                ? 'バクリモーターの中古車在庫。栃木市の店舗で現車確認と試乗ができます。メーカー、価格、年式から探せます。'
                : 'Browse used cars in stock at Bakuri Motor in Tochigi City. Filter by maker, price, and year, then inspect the car at the shop.';
            $crumbs[] = ['name' => $ja ? '在庫一覧' : 'Inventory', 'url' => $canonical];
        } elseif ($route === 'cars.show' && ($car = $request->route('car')) instanceof CarListing) {
            $make = $ja ? CarListing::makeLabel($car->make) : $car->make;
            $title = $ja
                ? "{$make} {$car->model} {$car->year}年式 No.{$car->id} | {$brand}"
                : "{$car->year} {$car->make} {$car->model} No.{$car->id} | {$brand}";
            $description = $ja
                ? "{$make} {$car->model} {$car->year}年式、走行".number_format($car->mileage)."km、本体価格".number_format($car->price)."円。在庫番号{$car->id}。栃木市のバクリモーター在庫です。"
                : "{$car->year} {$car->make} {$car->model}, ".number_format($car->mileage)." km, ¥".number_format($car->price).". Stock No.{$car->id} at Bakuri Motor, Tochigi City.";
            $ogType = 'product';
            if (! empty($car->photos[0])) {
                $image = url(Media::url($car->photos[0]));
            }
            $crumbs[] = ['name' => $ja ? '在庫一覧' : 'Inventory', 'url' => url("/{$locale}/cars")];
            $crumbs[] = ['name' => "{$make} {$car->model}", 'url' => $canonical];
            $extra[] = self::vehicle($car, $make, $canonical, $image, $locale);
        } elseif ($route === 'blog.index') {
            $title = $ja ? '中古車ブログ | バクリモーター' : 'Used car blog | Bakuri Motor';
            $description = $ja
                ? '中古車の選び方、展示前の確認、ご来店の案内。栃木市のバクリモーターが書いています。'
                : 'How to choose a used car, what we check, and how to visit Bakuri Motor in Tochigi.';
            $crumbs[] = ['name' => $ja ? 'ブログ' : 'Blog', 'url' => $canonical];
        } elseif ($route === 'blog.show' && ($post = $request->route('post')) instanceof Post) {
            $title = $post->title($locale).' | '.$brand;
            $description = $post->excerpt($locale) ?: $description;
            $ogType = 'article';
            if ($post->cover) {
                $image = url(Media::url($post->cover));
            }
            $crumbs[] = ['name' => $ja ? 'ブログ' : 'Blog', 'url' => url("/{$locale}/blog")];
            $crumbs[] = ['name' => $post->title($locale), 'url' => $canonical];
            $extra[] = self::article($post, $locale, $canonical, $description, $image);
        } elseif ($route === 'pages.show' && ($page = $request->route('page')) instanceof Page) {
            $title = $page->title($locale).' | '.$brand;
            $description = self::pageDescription($page, $locale, $description);
            $ogType = 'article';
            $crumbs[] = ['name' => $page->title($locale), 'url' => $canonical];
            if ($page->slug === 'faq') {
                $faq = self::faq($page->body($locale));
                if ($faq) {
                    $extra[] = $faq;
                }
            }
        } elseif ($route === 'contact') {
            $title = $ja ? 'お問い合わせ | バクリモーター' : 'Contact Bakuri Motor';
            $description = $ja
                ? 'バクリモーターへのお問い合わせ。栃木県栃木市西方町金井1708-1。月〜土 9:00–18:00、日曜・祝日定休。'
                : 'Contact Bakuri Motor in Tochigi City. Open Monday–Saturday 9:00–18:00. Closed Sundays and holidays.';
            $crumbs[] = ['name' => $ja ? 'お問い合わせ' : 'Contact', 'url' => $canonical];
        } elseif (in_array($route, ['favorites', 'compare'], true)) {
            $title = $route === 'favorites'
                ? ($ja ? 'お気に入り | バクリモーター' : 'Favourites | Bakuri Motor')
                : ($ja ? '車両比較 | バクリモーター' : 'Compare cars | Bakuri Motor');
            $robots = 'noindex, follow';
        }

        $graph = [self::dealer()];
        if (count($crumbs) > 1) {
            $graph[] = self::breadcrumbs($crumbs);
        }
        foreach ($extra as $node) {
            $graph[] = $node;
        }

        return [
            'title' => $title,
            'description' => mb_substr($description, 0, 160),
            'canonical' => $canonical,
            'robots' => $robots,
            'site_name' => $brand,
            'og_locale' => $ja ? 'ja_JP' : 'en_US',
            'og_type' => $ogType,
            'image' => $image,
            'alternates' => [
                'ja' => self::localized($request, 'ja'),
                'en' => self::localized($request, 'en'),
            ],
            'json_ld' => $graph,
        ];
    }

    private static function localized(Request $request, string $locale): string
    {
        $parts = explode('/', $request->path());
        $parts[0] = $locale;

        return url(implode('/', $parts));
    }

    private static function dealer(): array
    {
        $phone = SiteSetting::get('phone', config('bakuri.phone'));
        $data = [
            '@type' => 'AutoDealer',
            '@id' => url('/ja').'#shop',
            'name' => 'バクリモーター',
            'url' => url('/ja'),
            'image' => url('/images/logo.webp'),
            'address' => [
                '@type' => 'PostalAddress',
                'postalCode' => '322-0602',
                'addressCountry' => 'JP',
                'addressRegion' => '栃木県',
                'addressLocality' => '栃木市',
                'streetAddress' => '西方町金井1708-1',
            ],
            'openingHours' => 'Mo-Sa 09:00-18:00',
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '09:00',
                'closes' => '18:00',
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => '栃木市',
                'containedInPlace' => [
                    '@type' => 'AdministrativeArea',
                    'name' => '栃木県',
                ],
            ],
            'sameAs' => array_values(array_filter([
                SiteSetting::get('carsensor_url', 'https://www.carsensor.net/shop/tochigi/329057001/#contents'),
            ])),
        ];
        if ($phone) {
            $data['telephone'] = $phone;
        }

        return $data;
    }

    private static function vehicle(CarListing $car, string $make, string $url, string $image, string $locale): array
    {
        $ja = $locale === 'ja';
        $fuels = ['gasoline' => 'Gasoline', 'hybrid' => 'Hybrid', 'ev' => 'Electric', 'diesel' => 'Diesel'];
        $gears = ['at' => 'Automatic', 'mt' => 'Manual'];
        $body = $ja
            ? (CarListing::bodyTypeOptions()[$car->body_type] ?? $car->body_type)
            : $car->body_type;
        $copy = trim(preg_replace('/\s+/u', ' ', strip_tags($ja ? (string) $car->description_ja : (string) $car->description_en)) ?? '');

        $photos = is_array($car->photos) && count($car->photos) > 0
            ? array_values(array_map(fn ($photo) => url(Media::url((string) $photo)), $car->photos))
            : [$image];

        $data = [
            '@type' => 'Vehicle',
            'name' => "{$make} {$car->model}",
            'sku' => (string) $car->id,
            'brand' => ['@type' => 'Brand', 'name' => $make],
            'model' => $car->model,
            'vehicleModelDate' => (string) $car->year,
            'itemCondition' => 'https://schema.org/UsedCondition',
            'image' => count($photos) === 1 ? $photos[0] : $photos,
            'mileageFromOdometer' => [
                '@type' => 'QuantitativeValue',
                'value' => (int) $car->mileage,
                'unitCode' => 'KMT',
            ],
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'JPY',
                'price' => (int) $car->price,
                'availability' => $car->status === 'sold'
                    ? 'https://schema.org/SoldOut'
                    : 'https://schema.org/InStock',
                'url' => $url,
                'seller' => ['@id' => url('/ja').'#shop'],
            ],
        ];
        if ($body) {
            $data['bodyType'] = $body;
        }
        if (! empty($fuels[$car->fuel_type])) {
            $data['fuelType'] = $fuels[$car->fuel_type];
        }
        if (! empty($gears[$car->transmission])) {
            $data['vehicleTransmission'] = $gears[$car->transmission];
        }
        if ($car->body_color) {
            $data['color'] = $car->body_color;
        }
        if ($copy !== '') {
            $data['description'] = mb_substr($copy, 0, 500);
        }

        return $data;
    }

    private static function article(Post $post, string $locale, string $url, string $description, string $image): array
    {
        $body = trim(preg_replace('/\s+/u', ' ', strip_tags($post->body($locale))) ?? '');

        $data = [
            '@type' => 'BlogPosting',
            'headline' => $post->title($locale),
            'description' => $description,
            'image' => $image,
            'articleBody' => $body,
            'inLanguage' => $locale,
            'mainEntityOfPage' => $url,
            'author' => ['@id' => url('/ja').'#shop'],
            'publisher' => ['@id' => url('/ja').'#shop'],
        ];
        if ($post->published_at) {
            $data['datePublished'] = $post->published_at->toAtomString();
        }
        if ($post->updated_at) {
            $data['dateModified'] = $post->updated_at->toAtomString();
        }

        return $data;
    }

    private static function pageDescription(Page $page, string $locale, string $fallback): string
    {
        $written = [
            'about' => [
                'ja' => 'バクリモーターは栃木県栃木市西方町の中古車店です。一台ごとに状態と価格の根拠を店頭で説明します。',
                'en' => 'Bakuri Motor is a used-car shop in Tochigi City. We explain the condition and the price of each car at the shop.',
            ],
            'faq' => [
                'ja' => '支払い、試乗、保証、納車、キャンセル。栃木市のバクリモーターへのよくある質問です。',
                'en' => 'Payment, test drives, warranty, delivery, and cancellation at Bakuri Motor in Tochigi City.',
            ],
            'privacy' => [
                'ja' => 'バクリモーターがお問い合わせと来店で扱う個人情報の利用目的と保管について。',
                'en' => 'How Bakuri Motor uses and keeps personal information from inquiries and shop visits.',
            ],
            'terms' => [
                'ja' => 'バクリモーターの中古車販売とこのサイトの利用条件です。',
                'en' => 'Terms for buying a used car from Bakuri Motor and for using this site.',
            ],
            'refund' => [
                'ja' => 'バクリモーターの契約後のキャンセルと返金の条件です。',
                'en' => 'Cancellation and refund terms after you agree to buy a car from Bakuri Motor.',
            ],
            'warranty' => [
                'ja' => 'バクリモーターの保証の範囲と、保証の対象外になる場合です。',
                'en' => 'What the Bakuri Motor warranty covers, and what it does not.',
            ],
            'delivery' => [
                'ja' => '栃木市の店舗での納車と、県外への配送について。',
                'en' => 'Delivery at the Tochigi shop, and transport outside the prefecture.',
            ],
        ];
        if (isset($written[$page->slug][$locale])) {
            return $written[$page->slug][$locale];
        }
        if (preg_match('/<p>(.*?)<\/p>/su', $page->body($locale), $match)) {
            $text = trim(strip_tags($match[1]));
            if ($text !== '') {
                return $text;
            }
        }

        return $fallback;
    }

    private static function breadcrumbs(array $crumbs): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($crumb, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ])->all(),
        ];
    }

    private static function faq(string $html): ?array
    {
        preg_match_all('/<h2>(.*?)<\/h2>\s*<p>(.*?)<\/p>/su', $html, $matches, PREG_SET_ORDER);
        if (! $matches) {
            return null;
        }

        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($match) => [
                '@type' => 'Question',
                'name' => trim(strip_tags($match[1])),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(strip_tags($match[2])),
                ],
            ], $matches),
        ];
    }

}
