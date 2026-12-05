<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeCategoryBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_category_sections_and_admin_banners(): void
    {
        $women = Category::query()->create([
            'name' => 'Women',
            'slug' => 'women',
            'tagline' => 'Pret, Lawn & Formals',
            'sort_order' => 1,
            'show_on_home' => true,
            'home_sort_order' => 1,
            'is_active' => true,
        ]);

        $men = Category::query()->create([
            'name' => 'Men',
            'slug' => 'men',
            'tagline' => 'Kurtas & Smart Casuals',
            'sort_order' => 2,
            'show_on_home' => true,
            'home_sort_order' => 2,
            'is_active' => true,
        ]);

        $womenProduct = Product::query()->create([
            'category_id' => $women->id,
            'name' => 'Silk Kurta Set',
            'slug' => 'silk-kurta-set',
            'price' => 4500,
            'is_active' => true,
        ]);
        ProductVariant::query()->create([
            'product_id' => $womenProduct->id,
            'sku' => 'WM-001',
            'price' => 4500,
            'stock' => 5,
            'is_active' => true,
        ]);

        $menProduct = Product::query()->create([
            'category_id' => $men->id,
            'name' => 'Linen Waistcoat',
            'slug' => 'linen-waistcoat',
            'price' => 5200,
            'is_active' => true,
        ]);
        ProductVariant::query()->create([
            'product_id' => $menProduct->id,
            'sku' => 'MN-001',
            'price' => 5200,
            'stock' => 5,
            'is_active' => true,
        ]);

        Banner::query()->create([
            'title' => 'Eid Festive Promo',
            'badge' => 'Limited Offer',
            'placement' => Banner::PLACEMENT_AFTER_CATEGORY,
            'category_id' => $women->id,
            'button_text' => 'Shop Women',
            'button_link' => '/category/women',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Silk Kurta Set')
            ->assertSee('Linen Waistcoat')
            ->assertSee('Eid Festive Promo')
            ->assertSee('View All')
            ->assertSee('/category/women')
            ->assertSee('/category/men')
            ->assertSee('Shop by Category')
            ->assertSee('Pret, Lawn & Formals')
            ->assertSee('Kurtas & Smart Casuals');
    }

    public function test_homepage_departments_respect_admin_selection_and_order(): void
    {
        Category::query()->create([
            'name' => 'Kids',
            'slug' => 'kids',
            'show_on_home' => false,
            'home_sort_order' => 1,
            'is_active' => true,
        ]);
        Category::query()->create([
            'name' => 'Jewelry',
            'slug' => 'jewelry',
            'show_on_home' => true,
            'home_sort_order' => 2,
            'is_active' => true,
        ]);
        Category::query()->create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'show_on_home' => true,
            'home_sort_order' => 1,
            'is_active' => true,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Accessories', $html);
        $this->assertStringContainsString('Jewelry', $html);
        $this->assertTrue(strpos($html, 'Accessories') < strpos($html, 'Jewelry'));
        $this->assertStringNotContainsString('href="'.route('products.category', 'kids').'"', $html);
    }

    public function test_admin_cannot_pin_more_than_five_homepage_categories(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        for ($i = 1; $i <= 5; $i++) {
            Category::query()->create([
                'name' => 'Cat '.$i,
                'slug' => 'cat-'.$i,
                'show_on_home' => true,
                'home_sort_order' => $i,
                'is_active' => true,
            ]);
        }

        $extra = Category::query()->create([
            'name' => 'Extra',
            'slug' => 'extra',
            'show_on_home' => false,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.categories.edit', $extra))
            ->put(route('admin.categories.update', $extra), [
                'name' => 'Extra',
                'slug' => 'extra',
                'show_on_home' => '1',
                'home_sort_order' => 6,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.edit', $extra))
            ->assertSessionHasErrors('show_on_home');
    }

    public function test_admin_can_create_and_update_promotional_banner(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $category = Category::query()->create([
            'name' => 'Jewelry',
            'slug' => 'jewelry',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/banners', [
                'title' => 'Gold Plated Collection',
                'badge' => 'New Season',
                'placement' => Banner::PLACEMENT_AFTER_CATEGORY,
                'category_id' => $category->id,
                'button_text' => 'Explore',
                'button_link' => '/category/jewelry',
                'sort_order' => 0,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/banners');

        $banner = Banner::query()->firstOrFail();
        $this->assertSame('Gold Plated Collection', $banner->title);
        $this->assertSame($category->id, $banner->category_id);
        $this->assertTrue($banner->is_active);
    }
}
