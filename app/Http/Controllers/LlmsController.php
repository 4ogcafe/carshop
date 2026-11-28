<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class LlmsController extends Controller
{
    public function index(): Response
    {
        $lines = [
            '# バクリモーター',
            '',
            '> Used-car dealer in Tochigi City, Tochigi, Japan. Cars are inspected at the shop before sale.',
            '',
            'Name: バクリモーター (Bakuri Motor)',
            'Address: 〒322-0602 栃木県栃木市西方町金井1708-1',
            'Hours: Monday–Saturday 09:00–18:00. Closed Sundays and public holidays.',
            'Languages: Japanese (default), English',
            '',
            '## Pages',
        ];

        foreach (['ja', 'en'] as $locale) {
            $lines[] = '- Home: '.url("/{$locale}");
            $lines[] = '- Inventory: '.url("/{$locale}/cars");
            $lines[] = '- Blog: '.url("/{$locale}/blog");
            $lines[] = '- Contact: '.url("/{$locale}/contact");
        }

        $lines[] = '';
        $lines[] = '## Information';
        foreach (Page::published()->orderBy('sort_order')->get() as $page) {
            $lines[] = "- {$page->title_ja} / {$page->title_en}: ".url('/ja/pages/'.$page->slug);
        }

        $lines[] = '';
        $lines[] = '## Articles';
        foreach (Post::published()->orderByDesc('published_at')->get() as $post) {
            $lines[] = "- {$post->title_ja}: ".url('/ja/blog/'.$post->slug);
        }

        $lines[] = '';
        $lines[] = '## Cars in stock';
        foreach (CarListing::public()->orderByDesc('id')->get() as $car) {
            $make = CarListing::makeLabel($car->make);
            $lines[] = "- {$car->year} {$make} {$car->model}, {$car->mileage} km, JPY {$car->price}: ".url('/ja/cars/'.$car->id);
        }

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
