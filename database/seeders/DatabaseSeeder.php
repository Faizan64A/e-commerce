<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Subcategory;
use App\Models\Supplier;
use App\Models\User;
use App\Support\ProductCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::query()->create([
            'name' => 'Ayesha Khan',
            'email' => 'customer@ruhza.com',
            'phone' => '03001234567',
            'password' => 'password',
        ]);

        $admin = User::query()->create([
            'name' => 'Ruh Admin',
            'email' => 'admin@ruhza.com',
            'password' => 'password',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $atelier = Supplier::query()->create([
            'name' => 'Hira Noor',
            'shop_name' => 'Ruh Atelier House',
            'phone' => '03001112233',
            'email' => 'atelier@ruhza.com',
            'contact_address' => '12-C MM Alam Road, Gulberg III',
            'city' => 'Lahore',
            'notes' => 'Primary pret and formal supplier. Net 15 contract.',
        ]);

        $looms = Supplier::query()->create([
            'name' => 'Usman Qureshi',
            'shop_name' => 'Noor Heritage Looms',
            'phone' => '03219876543',
            'email' => 'looms@ruhza.com',
            'contact_address' => 'Shop 18, Bohri Bazaar, Saddar',
            'city' => 'Karachi',
            'notes' => 'Lawn, kids, and jewelry lots.',
        ]);

        $categoryRows = [
            ['slug' => 'women', 'name' => 'Women', 'tagline' => 'Pret, Lawn & Formals', 'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400&h=400&fit=crop'],
            ['slug' => 'men', 'name' => 'Men', 'tagline' => 'Kurtas & Smart Casuals', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=400&h=400&fit=crop'],
            ['slug' => 'kids', 'name' => 'Kids', 'tagline' => 'Comfort & Festive', 'image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=400&h=400&fit=crop'],
            ['slug' => 'jewelry', 'name' => 'Jewelry', 'tagline' => 'Rings, Earrings & Sets', 'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&h=400&fit=crop'],
            ['slug' => 'accessories', 'name' => 'Accessories', 'tagline' => 'Bags, Shawls & More', 'image' => 'https://images.unsplash.com/photo-1544441893-675973e31985?w=400&h=400&fit=crop'],
        ];

        $categories = [];
        foreach ($categoryRows as $index => $row) {
            $categories[$row['slug']] = Category::query()->create([
                ...$row,
                'sort_order' => $index + 1,
                'show_on_home' => true,
                'home_sort_order' => $index + 1,
            ]);
        }

        $subcategories = [];
        foreach ($categories as $slug => $category) {
            foreach (ProductCatalog::subcategoriesFor($slug) as $index => $sub) {
                $subcategories[$sub['slug']] = Subcategory::query()->create([
                    'category_id' => $category->id,
                    'name' => $sub['name'],
                    'slug' => $sub['slug'],
                    'sort_order' => $index + 1,
                ]);
            }
        }

        $comments = [
            'Beautiful fabric and the stitching feels premium. It looks exactly like the photos.',
            'Comfortable for a full day and the colour is true to the listing.',
            'Packed carefully and the size I chose fit well. I would order again.',
        ];

        foreach (ProductCatalog::all() as $item) {
            $subSlug = $item['subcategory_slug'];
            $subcategory = $subcategories[$subSlug] ?? null;
            $category = $subcategory?->category
                ?? $categories[$item['category_slug']]
                ?? null;

            if (! $category) {
                continue;
            }

            $product = Product::query()->create([
                'supplier_id' => $item['id'] % 2 === 0 ? $looms->id : $atelier->id,
                'category_id' => $category->id,
                'subcategory_id' => $subcategory?->id,
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'description' => $item['description'],
                'price' => $item['price'],
                'compare_price' => $item['original_price'] > $item['price'] ? $item['original_price'] : null,
                'is_new' => $item['is_new'],
                'is_bestseller' => $item['is_bestseller'],
            ]);

            foreach ($item['images'] as $index => $url) {
                ProductImage::query()->create([
                    'product_id' => $product->id,
                    'url' => $url,
                    'sort_order' => $index,
                ]);
            }

            [$sizes, $colors] = $this->optionsFor($item);
            $slots = count($sizes) * count($colors);
            $stock = (int) $item['stock_count'];
            $base = intdiv($stock, $slots);
            $remainder = $stock % $slots;
            $slot = 0;

            foreach ($sizes as $size) {
                foreach ($colors as $color) {
                    ProductVariant::query()->create([
                        'product_id' => $product->id,
                        'sku' => sprintf(
                            'RC-%03d-%s-%s',
                            $product->id,
                            Str::upper(Str::slug($size, '')),
                            Str::upper(Str::slug($color, '')),
                        ),
                        'size' => $size,
                        'color' => $color,
                        'stock' => $base + ($slot < $remainder ? 1 : 0),
                    ]);
                    $slot++;
                }
            }

            Review::query()->create([
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'rating' => max(1, min(5, (int) $item['rating'])),
                'comment' => $comments[$product->id % count($comments)],
            ]);
        }

        $this->call([
            CatalogSeeder::class,
            BannerSeeder::class,
            BlogSeeder::class,
        ]);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{0: list<string>, 1: list<string>}
     */
    private function optionsFor(array $item): array
    {
        $category = (string) $item['category_slug'];
        $subcategory = (string) $item['subcategory_slug'];

        $sizes = match (true) {
            in_array($category, ['jewelry', 'accessories'], true),
            in_array($subcategory, ['earrings', 'necklaces', 'dupattas-shawls'], true) => ['One Size'],
            $category === 'kids' || str_starts_with($subcategory, 'kids') => ['2-3Y', '4-5Y', '6-7Y'],
            default => ['S', 'M', 'L'],
        };

        $colors = match (true) {
            str_contains($item['name'], 'Gold') => ['Gold', 'Ivory'],
            str_contains($item['name'], 'White') => ['White', 'Ivory'],
            str_contains($item['name'], 'Midnight'), str_contains($item['name'], 'Charcoal') => ['Midnight', 'Charcoal'],
            str_contains($item['name'], 'Pearl') => ['Pearl', 'Gold'],
            default => ['Ivory', 'Black'],
        };

        return [$sizes, $colors];
    }
}
