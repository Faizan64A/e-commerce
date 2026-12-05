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
use App\Support\CatalogExpansion;
use App\Support\ProductCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    private const TARGET = 200;

    public function run(): void
    {
        $categories = $this->categories();
        $subcategories = $this->subcategories($categories);
        $suppliers = Supplier::query()->orderBy('id')->pluck('id')->values();
        $customerId = User::query()->where('email', 'customer@ruhza.com')->value('id');

        if ($suppliers->isEmpty()) {
            return;
        }

        $existing = Product::query()->pluck('slug')->flip();
        $made = Product::query()->count();

        DB::transaction(function () use ($subcategories, $categories, $suppliers, $customerId, $existing, &$made): void {
            foreach (CatalogExpansion::products() as $offset => $row) {
                if ($made >= self::TARGET) {
                    break;
                }

                $slug = Str::slug($row['name']);
                if ($slug === '' || isset($existing[$slug])) {
                    continue;
                }

                $subcategory = $subcategories[$row['subcategory']] ?? null;
                $category = $subcategory?->category ?? $categories[$row['category']] ?? null;
                if (! $category) {
                    continue;
                }

                $product = Product::query()->create([
                    'supplier_id' => $suppliers[$made % $suppliers->count()],
                    'category_id' => $category->id,
                    'subcategory_id' => $subcategory?->id,
                    'name' => $row['name'],
                    'slug' => $slug,
                    'description' => $row['name'].' from the Ruh Cloth atelier. Cut for everyday wear and occasion dressing, with a finish checked before it reaches the floor.',
                    'price' => $row['price'],
                    'compare_price' => $row['compare'],
                    'is_new' => $made % 3 === 0,
                    'is_bestseller' => $made % 5 === 0,
                ]);

                foreach ($this->images($row['kind'], $offset) as $index => $url) {
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'url' => $url,
                        'sort_order' => $index,
                    ]);
                }

                [$sizes, $colors] = $this->options($row['kind'], $row['name']);
                $stock = 8 + ($made % 17);

                foreach ($sizes as $sizeIndex => $size) {
                    foreach ($colors as $colorIndex => $color) {
                        ProductVariant::query()->create([
                            'product_id' => $product->id,
                            'sku' => sprintf('RC-%03d-%s-%s', $product->id, Str::upper(Str::slug($size, '')), Str::upper(Str::slug($color, ''))),
                            'size' => $size,
                            'color' => $color,
                            'stock' => max(1, intdiv($stock, count($sizes) * count($colors)) + (($sizeIndex + $colorIndex) % 2)),
                        ]);
                    }
                }

                if ($customerId) {
                    Review::query()->create([
                        'user_id' => $customerId,
                        'product_id' => $product->id,
                        'rating' => 4 + ($made % 2),
                        'comment' => 'The fabric and finish feel considered, and the piece matches the photos.',
                    ]);
                }

                $existing[$slug] = true;
                $made++;
            }
        });
    }

    /**
     * @return array<string, Category>
     */
    private function categories(): array
    {
        $rows = [
            ['slug' => 'women', 'name' => 'Women', 'tagline' => 'Pret, Lawn & Formals', 'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400&h=400&fit=crop'],
            ['slug' => 'men', 'name' => 'Men', 'tagline' => 'Kurtas & Smart Casuals', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=400&h=400&fit=crop'],
            ['slug' => 'kids', 'name' => 'Kids', 'tagline' => 'Comfort & Festive', 'image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=400&h=400&fit=crop'],
            ['slug' => 'jewelry', 'name' => 'Jewelry', 'tagline' => 'Rings, Earrings & Sets', 'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&h=400&fit=crop'],
            ['slug' => 'accessories', 'name' => 'Accessories', 'tagline' => 'Bags, Shawls & More', 'image' => 'https://images.unsplash.com/photo-1544441893-675973e31985?w=400&h=400&fit=crop'],
        ];

        $categories = [];
        foreach ($rows as $index => $row) {
            $categories[$row['slug']] = Category::query()->firstOrCreate(
                ['slug' => $row['slug']],
                [...$row, 'sort_order' => $index + 1, 'show_on_home' => true, 'home_sort_order' => $index + 1],
            );
        }

        return $categories;
    }

    /**
     * @param  array<string, Category>  $categories
     * @return array<string, Subcategory>
     */
    private function subcategories(array $categories): array
    {
        $subcategories = [];

        foreach ($categories as $slug => $category) {
            foreach (ProductCatalog::subcategoriesFor($slug) as $index => $sub) {
                $subcategories[$sub['slug']] = Subcategory::query()->firstOrCreate(
                    ['slug' => $sub['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $sub['name'],
                        'sort_order' => $index + 1,
                    ],
                );
            }
        }

        return $subcategories;
    }

    /**
     * @return list<string>
     */
    private function images(string $kind, int $offset): array
    {
        $pools = [
            'apparel' => [
                '1594633312681-425c7b97ccd1',
                '1515886657613-9f3515b0c78f',
                '1490481651871-ab68de25d43d',
                '1483985988355-763728e1935b',
                '1469334031218-e382a71b716b',
                '1539008835657-9e8e9680c956',
                '1566174053879-31528523f8ae',
                '1515372039744-b8f02a3ae446',
                '1581044777550-4cfa60707c03',
                '1509631179647-0177331693ae',
            ],
            'kids' => [
                '1519238263530-99bdd11df2ea',
                '1503919545889-aef636e10ad4',
                '1514090458221-65bb69cf63e6',
                '1471286174890-9c112ffca5b4',
            ],
            'jewelry' => [
                '1535632066927-ab7c9ab60908',
                '1515562141207-7a88fb7ce338',
                '1611591437281-460bfbe1220a',
                '1573408301185-9146fe634ad0',
            ],
            'accessory' => [
                '1544441893-675973e31985',
                '1584917865442-de89df76afd3',
                '1590874103328-eac38a683ce7',
                '1548036328-c9fa89d128fa',
            ],
        ];

        $pool = $pools[$kind] ?? $pools['apparel'];
        $first = $pool[$offset % count($pool)];
        $second = $pool[($offset + 3) % count($pool)];

        return [
            "https://images.unsplash.com/photo-{$first}?w=900&h=1100&fit=crop",
            "https://images.unsplash.com/photo-{$second}?w=900&h=1100&fit=crop",
        ];
    }

    /**
     * @return array{0: list<string>, 1: list<string>}
     */
    private function options(string $kind, string $name): array
    {
        $sizes = match ($kind) {
            'kids' => ['2-3Y', '4-5Y', '6-7Y'],
            'jewelry', 'accessory' => ['One Size'],
            default => ['S', 'M', 'L'],
        };

        $colors = match (true) {
            str_contains($name, 'Gold') => ['Gold', 'Ivory'],
            str_contains($name, 'Black') => ['Black', 'Ivory'],
            str_contains($name, 'Navy') => ['Navy', 'White'],
            default => ['Ivory', 'Black'],
        };

        if ($kind === 'jewelry') {
            $colors = str_contains($name, 'Silver') ? ['Silver', 'Gold'] : ['Gold', 'Ivory'];
        }

        return [$sizes, $colors];
    }
}
