<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Support\StorefrontCache;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $women = Category::query()->where('slug', 'women')->first();
        $jewelry = Category::query()->where('slug', 'jewelry')->first();

        $banners = [
            [
                'title' => 'Festive Pret & Seasonal Edit — Up to 25% Off',
                'badge' => 'Seasonal Promotion',
                'description' => 'Hand-finished kurtas, embroidered ensembles, and everyday silhouettes crafted for effortless elegance.',
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1600&h=650&fit=crop',
                'button_text' => 'Shop Women',
                'button_link' => $women ? route('products.category', $women->slug, false) : '/category/women',
                'placement' => $women ? Banner::PLACEMENT_AFTER_CATEGORY : Banner::PLACEMENT_AFTER_DEPARTMENTS,
                'category_id' => $women?->id,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Timeless Gold & Heirloom Jewelry',
                'badge' => 'Limited Edition',
                'description' => 'Discover statement earrings, sculpted rings, and delicate sets designed to elevate every occasion.',
                'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=1600&h=650&fit=crop',
                'button_text' => 'Explore Jewelry',
                'button_link' => $jewelry ? route('products.category', $jewelry->slug, false) : '/category/jewelry',
                'placement' => $jewelry ? Banner::PLACEMENT_AFTER_CATEGORY : Banner::PLACEMENT_BOTTOM,
                'category_id' => $jewelry?->id,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'New Arrivals Are Here — Fresh Atelier Drops Weekly',
                'badge' => 'Just Landed',
                'description' => 'Be the first to wear our newest curated pieces with fast nationwide delivery across Pakistan.',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1600&h=650&fit=crop',
                'button_text' => 'View New Arrivals',
                'button_link' => '/category/new-arrivals',
                'placement' => Banner::PLACEMENT_BOTTOM,
                'category_id' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $row) {
            Banner::query()->updateOrCreate(
                ['title' => $row['title']],
                $row,
            );
        }

        StorefrontCache::bump();
    }
}
