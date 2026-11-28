<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\HtmlSanitizer;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function show(string $locale, Page $page): Response
    {
        abort_unless($page->published, 404);

        return Inertia::render('Page', [
            'page' => [
                'slug' => $page->slug,
                'title' => $page->title($locale),
                'body' => HtmlSanitizer::clean($page->body($locale)),
                'updated' => $page->updated_at?->format('Y-m-d'),
            ],
        ]);
    }
}
