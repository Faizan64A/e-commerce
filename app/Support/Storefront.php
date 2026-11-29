<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class Storefront
{
    /**
     * @param  Collection<int, Product>  $products
     * @return list<array<string, mixed>>
     */
    public static function cards(Collection $products): array
    {
        return $products->map(fn (Product $product): array => self::card($product))->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function card(Product $product): array
    {
        $images = $product->images->pluck('url')->all();
        if ($images === []) {
            $images = ['https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=900&h=1100&fit=crop'];
        }

        $stock = (int) $product->variants->sum('stock');
        $default = self::defaultVariant($product);
        $price = $default?->unitPrice() ?? (int) $product->price;
        $compare = $default?->comparePrice() ?? (int) ($product->compare_price ?? $price);
        $discount = $compare > $price ? (int) round((($compare - $price) / $compare) * 100) : 0;

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $price,
            'original_price' => $compare,
            'rating' => (int) round((float) ($product->reviews_avg_rating ?? 0)),
            'reviews' => (int) ($product->reviews_count ?? 0),
            'is_new' => $product->is_new,
            'is_bestseller' => $product->is_bestseller,
            'discount' => $discount,
            'in_stock' => $stock > 0,
            'stock_count' => $stock,
            'category_slug' => $product->category?->slug ?? '',
            'category' => $product->category?->name ?? '',
            'subcategory_slug' => $product->subcategory?->slug ?? '',
            'subcategory' => $product->subcategory?->name ?? '',
            'description' => $product->description,
            'images' => $images,
            'default_variant_id' => $default?->id,
            'supplier' => $product->supplier?->shop_name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function detail(Product $product): array
    {
        $card = self::card($product);
        $variants = $product->variants->map(function (ProductVariant $variant) use ($product): array {
            $image = $product->images->firstWhere('product_variant_id', $variant->id);

            return [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'size' => $variant->size,
                'color' => $variant->color,
                'price' => $variant->unitPrice(),
                'compare_price' => $variant->comparePrice(),
                'stock' => $variant->stock,
                'image' => $image?->url,
            ];
        })->values()->all();

        $card['variants'] = $variants;
        $card['sizes'] = array_values(array_unique(array_column($variants, 'size')));
        $card['colors'] = array_values(array_unique(array_column($variants, 'color')));
        $card['review_list'] = $product->reviews
            ->sortByDesc('created_at')
            ->map(fn ($review): array => [
                'name' => $review->user?->name ?? 'Customer',
                'rating' => $review->rating,
                'comment' => $review->comment,
                'date' => $review->created_at?->diffForHumans() ?? '',
            ])
            ->values()
            ->all();

        return $card;
    }

    public static function defaultVariant(Product $product): ?ProductVariant
    {
        return $product->variants->firstWhere('stock', '>', 0) ?? $product->variants->first();
    }
}
