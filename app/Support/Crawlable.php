<?php

namespace App\Support;

use App\Models\CarListing;

class Crawlable
{
    public static function forPage(array $page): array
    {
        $props = $page['props'] ?? [];
        $locale = $props['locale'] ?? 'ja';
        $ja = $locale === 'ja';
        $component = $page['component'] ?? '';

        [$html, $items] = match ($component) {
            'Home' => self::home($props, $locale),
            'Cars/Index' => self::inventory($props, $locale),
            'Cars/Show' => self::car($props, $locale),
            'Blog/Index' => self::blogIndex($props, $locale),
            'Blog/Show' => self::blogShow($props, $locale),
            'Page' => self::page($props, $locale),
            'Contact' => self::contact($props, $locale),
            default => [
                '<h1>'.e($ja ? 'バクリモーター' : 'Bakuri Motor').'</h1>'
                .'<p>'.e($ja
                    ? '栃木県栃木市の中古車店です。月〜土 9:00–18:00、日曜・祝日定休。'
                    : 'Used-car shop in Tochigi City. Open Monday–Saturday 9:00–18:00. Closed Sundays and holidays.').'</p>',
                [],
            ],
        };

        $html = '<article id="geo">'.$html.self::shopLine($props, $locale).'</article>';
        $json = null;
        if ($items) {
            $json = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'itemListElement' => $items,
            ];
        }

        return ['html' => $html, 'json_ld' => $json];
    }

    private static function home(array $props, string $locale): array
    {
        $ja = $locale === 'ja';
        $headline = $ja
            ? ($props['heroHeadlineJa'] ?? '在庫車両一覧')
            : ($props['heroHeadlineEn'] ?? 'Our Stock List');
        $subtitle = $ja
            ? ($props['heroSubtitleJa'] ?? '厳選した優良中古車を豊富に取り揃えています。')
            : ($props['heroSubtitleEn'] ?? 'Choose from a wide range of quality used cars.');
        $html = '<h1>'.e($headline).'</h1>';
        $html .= '<p>'.e($subtitle).'</p>';
        if (isset($props['totalAvailable'])) {
            $html .= '<p>'.e($ja
                ? "現在の在庫は {$props['totalAvailable']} 台です。"
                : "{$props['totalAvailable']} cars are in stock.").'</p>';
        }

        $html .= '<h2>'.e($ja ? 'メーカーから探す' : 'Shop by maker').'</h2><ul>';
        foreach ($props['makes'] ?? [] as $make) {
            if (empty($make['count'])) {
                continue;
            }
            $href = url("/{$locale}/cars?make=".urlencode($make['value']));
            $html .= '<li>'.self::link($href, $make['label'].' '.$make['count']).'</li>';
        }
        $html .= '</ul>';

        $html .= '<h2>'.e($ja ? 'ボディタイプから探す' : 'Shop by body type').'</h2><ul>';
        foreach ($props['bodyTypes'] ?? [] as $type) {
            if (empty($type['count'])) {
                continue;
            }
            $href = url("/{$locale}/cars?body_type=".urlencode($type['value']));
            $html .= '<li>'.self::link($href, $type['label'].' '.$type['count']).'</li>';
        }
        $html .= '</ul>';

        $items = [];
        $seen = [];
        foreach ([
            'featured' => $ja ? 'あなたにおすすめの中古車' : 'Recommended used cars',
            'recent' => $ja ? '新着中古車両' : 'New arrivals',
            'popular' => $ja ? '人気中古車ランキング' : 'Popular used cars',
        ] as $key => $heading) {
            $cars = self::cars($props[$key] ?? []);
            if (! $cars) {
                continue;
            }
            $html .= '<h2>'.e($heading).'</h2><ul>';
            foreach ($cars as $car) {
                $href = url("/{$locale}/cars/{$car['id']}");
                $label = self::carLabel($car, $locale);
                $html .= '<li>'.self::link($href, $label).'</li>';
                if (! isset($seen[$car['id']])) {
                    $seen[$car['id']] = true;
                    $items[] = self::item(count($items) + 1, $label, $href);
                }
            }
            $html .= '</ul>';
        }

        return [$html, $items];
    }

    private static function inventory(array $props, string $locale): array
    {
        $ja = $locale === 'ja';
        $html = '<h1>'.e($ja ? '在庫一覧' : 'Car Inventory').'</h1>';
        $html .= '<p>'.e($ja
            ? '栃木市のバクリモーターの中古車在庫です。メーカー、価格、年式から探せます。'
            : 'Used cars in stock at Bakuri Motor in Tochigi City.').'</p><ul>';
        $items = [];
        foreach (self::cars($props['cars']['data'] ?? []) as $car) {
            $href = url("/{$locale}/cars/{$car['id']}");
            $label = self::carLabel($car, $locale);
            $html .= '<li>'.self::link($href, $label).'</li>';
            $items[] = self::item(count($items) + 1, $label, $href);
        }
        $html .= '</ul>';

        return [$html, $items];
    }

    private static function car(array $props, string $locale): array
    {
        $ja = $locale === 'ja';
        $car = $props['car'] ?? [];
        $make = $ja ? CarListing::makeLabel($car['make'] ?? '') : ($car['make'] ?? '');
        $html = '<h1>'.e(trim("{$make} ".($car['model'] ?? ''))).'</h1>';
        $copy = trim(strip_tags($ja ? (string) ($car['description_ja'] ?? '') : (string) ($car['description_en'] ?? '')));
        if ($copy !== '') {
            $html .= '<p>'.e($copy).'</p>';
        }
        $rows = $ja
            ? [
                '在庫番号' => $car['id'] ?? '',
                '年式' => ($car['year'] ?? '').'年',
                '走行距離' => number_format((int) ($car['mileage'] ?? 0)).'km',
                '本体価格' => number_format((int) ($car['price'] ?? 0)).'円',
                '燃料' => CarListing::fuelTypeOptions()[$car['fuel_type'] ?? ''] ?? '',
                'ミッション' => CarListing::transmissionOptions()[$car['transmission'] ?? ''] ?? '',
                'ボディタイプ' => CarListing::bodyTypeOptions()[$car['body_type'] ?? ''] ?? ($car['body_type'] ?? ''),
                '色' => $car['body_color'] ?? '',
                '状態' => CarListing::statusOptions()[$car['status'] ?? ''] ?? '',
            ]
            : [
                'Stock' => $car['id'] ?? '',
                'Year' => $car['year'] ?? '',
                'Mileage' => number_format((int) ($car['mileage'] ?? 0)).' km',
                'Price' => '¥'.number_format((int) ($car['price'] ?? 0)),
                'Fuel' => $car['fuel_type'] ?? '',
                'Transmission' => $car['transmission'] ?? '',
                'Body' => $car['body_type'] ?? '',
                'Color' => $car['body_color'] ?? '',
                'Status' => $car['status'] ?? '',
            ];
        $html .= '<ul>';
        foreach ($rows as $label => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            $html .= '<li>'.e($label).': '.e((string) $value).'</li>';
        }
        $html .= '</ul>';

        return [$html, []];
    }

    private static function blogIndex(array $props, string $locale): array
    {
        $ja = $locale === 'ja';
        $html = '<h1>'.e($ja ? 'ブログ' : 'Blog').'</h1>';
        $html .= '<p>'.e($ja
            ? '中古車の選び方、点検、納車までの読みもの。栃木市のバクリモーターが書いています。'
            : 'Notes on choosing, checking, and taking delivery of a used car.').'</p><ul>';
        $items = [];
        foreach ($props['posts'] ?? [] as $post) {
            $href = url("/{$locale}/blog/{$post['slug']}");
            $label = $post['title'].($post['excerpt'] ? ' — '.$post['excerpt'] : '');
            $html .= '<li>'.self::link($href, $label).'</li>';
            $items[] = self::item(count($items) + 1, $post['title'], $href);
        }
        $html .= '</ul>';

        return [$html, $items];
    }

    private static function blogShow(array $props, string $locale): array
    {
        $post = $props['post'] ?? [];
        $html = '<h1>'.e($post['title'] ?? '').'</h1>';
        if (! empty($post['excerpt'])) {
            $html .= '<p>'.e($post['excerpt']).'</p>';
        }
        $html .= self::body($post['body'] ?? '');

        return [$html, []];
    }

    private static function page(array $props, string $locale): array
    {
        $page = $props['page'] ?? [];
        $html = '<h1>'.e($page['title'] ?? '').'</h1>';
        $html .= self::body($page['body'] ?? '');

        return [$html, []];
    }

    private static function contact(array $props, string $locale): array
    {
        $ja = $locale === 'ja';
        $html = '<h1>'.e($ja ? 'お問い合わせ' : 'Contact Us').'</h1>';
        $html .= '<p>'.e($ja
            ? '在庫・お見積り・ご来店のご相談を受け付けています。栃木県栃木市西方町金井1708-1。月〜土 9:00–18:00、日曜・祝日定休。'
            : 'Ask about stock, a price, or a visit. 1708-1 Kanai, Nishikata-machi, Tochigi City. Monday–Saturday 9:00–18:00. Closed Sundays and holidays.').'</p>';

        return [$html, []];
    }

    private static function shopLine(array $props, string $locale): string
    {
        $ja = $locale === 'ja';
        $address = $props['address'] ?: ($ja
            ? '〒322-0602 栃木県栃木市西方町金井1708-1'
            : '1708-1 Kanai, Nishikata-machi, Tochigi City, Tochigi 322-0602');

        return '<p>'.e($ja
            ? "店舗: バクリモーター。{$address}。営業時間は月〜土 9:00–18:00。日曜・祝日は定休です。"
            : "Shop: Bakuri Motor. {$address}. Open Monday–Saturday 9:00–18:00. Closed Sundays and public holidays.").'</p>';
    }

    private static function cars(mixed $cars): array
    {
        if ($cars instanceof \Illuminate\Support\Collection) {
            $cars = $cars->all();
        }
        $rows = [];
        foreach ($cars as $car) {
            $rows[] = $car instanceof \Illuminate\Database\Eloquent\Model ? $car->toArray() : (array) $car;
        }

        return $rows;
    }

    private static function carLabel(array $car, string $locale): string
    {
        $ja = $locale === 'ja';
        $make = $ja ? CarListing::makeLabel($car['make'] ?? '') : ($car['make'] ?? '');
        $sold = ($car['status'] ?? '') === 'sold' ? ($ja ? ' 売約済' : ' sold') : '';

        return $ja
            ? "{$make} {$car['model']} {$car['year']}年式 走行".number_format((int) $car['mileage']).'km '.number_format((int) $car['price'])."円 在庫番号{$car['id']}{$sold}"
            : "{$car['year']} {$make} {$car['model']} ".number_format((int) $car['mileage']).' km ¥'.number_format((int) $car['price'])." No.{$car['id']}{$sold}";
    }

    private static function link(string $href, string $text): string
    {
        return '<a href="'.e($href).'">'.e($text).'</a>';
    }

    private static function item(int $position, string $name, string $url): array
    {
        return [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $name,
            'url' => $url,
        ];
    }

    private static function body(string $html): string
    {
        return HtmlSanitizer::clean($html);
    }
}
