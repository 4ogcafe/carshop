<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];
        foreach (['ja', 'en'] as $locale) {
            $urls[] = [url("/{$locale}"), now()];
            $urls[] = [url("/{$locale}/cars"), now()];
            $urls[] = [url("/{$locale}/blog"), now()];
            $urls[] = [url("/{$locale}/contact"), now()];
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
            $lastmod = optional($row[1])->toAtomString();

            return "  <url><loc>{$loc}</loc>".($lastmod ? "<lastmod>{$lastmod}</lastmod>" : '').'</url>';
        })->implode("\n");

        return response(
            "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$xml}\n</urlset>\n",
            200,
            ['Content-Type' => 'application/xml; charset=UTF-8']
        );
    }
}
