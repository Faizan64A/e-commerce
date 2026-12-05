<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_category_soft_deletes_related_subcategories_and_products(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $category = Category::query()->create([
            'name' => 'Women',
            'slug' => 'women',
        ]);
        $subcategory = Subcategory::query()->create([
            'category_id' => $category->id,
            'name' => 'Kurtas',
            'slug' => 'kurtas',
        ]);
        $product = Product::query()->create([
            'supplier_id' => $this->supplier()->id,
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'name' => 'Ivory Lawn Kurta',
            'slug' => 'ivory-lawn-kurta',
            'description' => 'Soft lawn kurta.',
            'price' => 4500,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSoftDeleted($category);
        $this->assertSoftDeleted($subcategory);
        $this->assertSoftDeleted($product);
        $this->assertNull(Category::query()->find($category->id));
        $this->assertNull(Product::query()->find($product->id));
    }

    public function test_deleting_a_subcategory_soft_deletes_related_products(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $category = Category::query()->create([
            'name' => 'Women',
            'slug' => 'women',
        ]);
        $subcategory = Subcategory::query()->create([
            'category_id' => $category->id,
            'name' => 'Kurtas',
            'slug' => 'kurtas',
        ]);
        $product = Product::query()->create([
            'supplier_id' => $this->supplier()->id,
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'name' => 'Ivory Lawn Kurta',
            'slug' => 'ivory-lawn-kurta',
            'description' => 'Soft lawn kurta.',
            'price' => 4500,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.subcategories.destroy', $subcategory))
            ->assertRedirect(route('admin.subcategories.index'));

        $this->assertNotSoftDeleted($category);
        $this->assertSoftDeleted($subcategory);
        $this->assertSoftDeleted($product);
    }

    private function supplier(): Supplier
    {
        return Supplier::query()->create([
            'name' => 'Hira Noor',
            'shop_name' => 'Ruh Atelier House',
            'contact_address' => 'Gulberg III, Lahore',
            'city' => 'Lahore',
        ]);
    }
}
