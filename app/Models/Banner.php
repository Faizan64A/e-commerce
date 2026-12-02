<?php

namespace App\Models;

use App\Support\StorefrontCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'badge',
    'description',
    'image',
    'button_text',
    'button_link',
    'placement',
    'category_id',
    'sort_order',
    'is_active',
])]
class Banner extends Model
{
    public const PLACEMENT_AFTER_DEPARTMENTS = 'after_departments';

    public const PLACEMENT_AFTER_CATEGORY = 'after_category';

    public const PLACEMENT_BOTTOM = 'bottom';

    /**
     * @return array<string, string>
     */
    public static function placements(): array
    {
        return [
            self::PLACEMENT_AFTER_DEPARTMENTS => 'After Shop by Category (Top)',
            self::PLACEMENT_AFTER_CATEGORY => 'After Specific Category',
            self::PLACEMENT_BOTTOM => 'After All Categories (Bottom)',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => StorefrontCache::bump());
        static::deleted(fn () => StorefrontCache::bump());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
