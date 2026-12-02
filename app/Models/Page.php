<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title_ja', 'title_en', 'body_ja', 'body_en',
        'published', 'show_in_footer', 'sort_order',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('footer_pages'));
        static::deleted(fn () => Cache::forget('footer_pages'));
    }

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'show_in_footer' => 'boolean',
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

    public function body(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' && $this->body_en ? $this->body_en : $this->body_ja;
    }
}
