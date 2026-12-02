<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $latestCar = CarListing::public()->max('updated_at');
        $latestPost = Post::published()->max('updated_at');
        $latestSite = collect([$latestCar, $latestPost])->filter()->max();

        $urls = [];
        foreach (['ja', 'en'] as $locale) {
            $urls[] = [url("/{$locale}"), $latestSite];
            $urls[] = [url("/{$locale}/cars"), $latestCar];
            $urls[] = [url("/{$locale}/blog"), $latestPost];
            $urls[] = [url("/{$locale}/contact"), null];
        }

        foreach (CarListing::public()->get(['id', 'updated_at']) as $car) {
            foreach (['ja', 'en'] as $locale) {
                $urls[] = [url("/{$locale}/cars/{$car->id}"), $car->updated_at];
            }
        }

        foreach (Post::published()->get(['slug', 'updated_at']) as $post) {
            foreach (['ja', 'en'] as $locale) {
                $urls[] = [url("/{$locale}/blog/{$post->slug}"), $post->updated_at];
            }
        }

        foreach (Page::published()->get(['slug', 'updated_at']) as $page) {
            foreach (['ja', 'en'] as $locale) {
                $urls[] = [url("/{$locale}/pages/{$page->slug}"), $page->updated_at];
            }
        }

        $xml = collect($urls)->map(function ($row) {
            $loc = e($row[0]);
            $lastmod = $row[1] ? Carbon::parse($row[1])->toAtomString() : null;

            return "  <url><loc>{$loc}</loc>".($lastmod ? "<lastmod>{$lastmod}</lastmod>" : '').'</url>';
        })->implode("\n");

        return response(
            "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$xml}\n</urlset>\n",
            200,
            ['Content-Type' => 'application/xml; charset=UTF-8']
        );
    }
}
