<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'slug', 'image', 'tagline', 'sort_order', 'is_active', 'show_on_home', 'home_sort_order'])]
class Category extends Model
{
    use SoftDeletes;

    public const HOME_LIMIT = 5;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'home_sort_order' => 'integer',
        ];
    }

    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class)->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Category $category): void {
            $category->products()->chunkById(100, function ($products): void {
                $products->each->delete();
            });
            $category->subcategories()->chunkById(100, function ($subcategories): void {
                $subcategories->each->delete();
            });
        });
    }
}
