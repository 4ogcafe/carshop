<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\HtmlSanitizer;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(string $locale): Response
    {
        $paginated = Post::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->through(fn (Post $post) => $this->card($post, $locale));

        return Inertia::render('Blog/Index', [
            'posts' => $paginated->items(),
            'pagination' => [
                'last_page' => $paginated->lastPage(),
                'links' => $paginated->linkCollection()->toArray(),
            ],
        ]);
    }

    public function show(string $locale, Post $post): Response
    {
        abort_unless($post->published, 404);

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
            ->map(fn (Post $item) => $this->card($item, $locale));

        return Inertia::render('Blog/Show', [
            'post' => [
                ...$this->card($post, $locale),
                'body' => HtmlSanitizer::clean($post->body($locale)),
            ],
            'related' => $related,
        ]);
    }

    private function card(Post $post, string $locale): array
    {
        return [
            'slug' => $post->slug,
            'title' => $post->title($locale),
            'excerpt' => $post->excerpt($locale),
            'cover' => $post->cover,
            'published_at' => $post->published_at?->format('Y.m.d'),
        ];
    }
}
