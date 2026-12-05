<?php

namespace App\Models;

use App\Support\StorefrontCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'body',
    'cover_image',
    'cover_alt',
    'meta_title',
    'meta_description',
    'canonical_url',
    'author_name',
    'reading_time_minutes',
    'is_published',
    'published_at',
])]
class Post extends Model
{
    use SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'reading_time_minutes' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => StorefrontCache::bump());
        static::deleted(fn () => StorefrontCache::bump());
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: $this->title.' — Revecart Blog';
    }

    public function seoDescription(): string
    {
        return $this->meta_description
            ?: ($this->excerpt ?: str(strip_tags($this->body))->squish()->limit(155)->toString());
    }

    public function seoUrl(): string
    {
        return filled($this->canonical_url) ? $this->canonical_url : route('blog.show', $this->slug);
    }

    public function ogImage(): ?string
    {
        return $this->cover_image;
    }

    public function publishedOn(): ?Carbon
    {
        return $this->published_at;
    }
}
