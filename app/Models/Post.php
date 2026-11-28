<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'slug', 'title_ja', 'title_en', 'excerpt_ja', 'excerpt_en',
        'body_ja', 'body_en', 'cover', 'published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    public function title(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->title_en ? $this->title_en : $this->title_ja;
    }

    public function excerpt(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->excerpt_en ? $this->excerpt_en : (string) $this->excerpt_ja;
    }

    public function body(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->body_en ? $this->body_en : $this->body_ja;
    }
}
