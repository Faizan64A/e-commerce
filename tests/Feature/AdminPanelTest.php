<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_customers_cannot_open_the_admin_desk(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_create_a_supplier(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->post('/admin/suppliers', [
            'name' => 'Hira Noor',
            'shop_name' => 'Ruh Atelier House',
            'contact_address' => 'Gulberg III, Lahore',
            'city' => 'Lahore',
            'is_active' => '1',
        ])->assertRedirect(route('admin.suppliers.index'));

        $this->assertDatabaseHas('suppliers', [
            'shop_name' => 'Ruh Atelier House',
        ]);
    }

    public function test_admin_can_view_a_product_and_supplier(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $supplier = Supplier::query()->create([
            'name' => 'Hira Noor',
            'shop_name' => 'Ruh Atelier House',
            'phone' => '03001112233',
            'contact_address' => 'Gulberg III, Lahore',
            'city' => 'Lahore',
            'notes' => 'Net 15 contract.',
            'is_active' => true,
        ]);
        $category = Category::query()->create([
            'name' => 'Women',
            'slug' => 'women',
        ]);
        $product = Product::query()->create([
            'supplier_id' => $supplier->id,
            'category_id' => $category->id,
            'name' => 'Ivory Lawn Kurta',
            'slug' => 'ivory-lawn-kurta',
            'description' => 'Soft lawn kurta.',
            'price' => 4500,
            'is_active' => true,
        ]);
        ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'RC-IVORY-S',
            'size' => 'S',
            'color' => 'Ivory',
            'stock' => 4,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.show', $product))
            ->assertOk()
            ->assertSee('Ivory Lawn Kurta')
            ->assertSee('RC-IVORY-S')
            ->assertSee('Ruh Atelier House');

        $this->actingAs($admin)
            ->get(route('admin.suppliers.show', $supplier))
            ->assertOk()
            ->assertSee('Net 15 contract.')
            ->assertSee('Ivory Lawn Kurta')
            ->assertSee('03001112233');
    }

    public function test_admin_can_search_and_filter_orders(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->order('RC-FINDME', 'Sara Ali', 'pending', 'paid', 2500);
        $this->order('RC-OTHER', 'Hira Noor', 'shipped', 'pending', 1800);

        $this->actingAs($admin)
            ->get('/admin/orders?q=Sara')
            ->assertOk()
            ->assertSee('RC-FINDME')
            ->assertDontSee('RC-OTHER')
            ->assertSee('Shipped');

        $this->actingAs($admin)
            ->get('/admin/orders?status=shipped')
            ->assertOk()
            ->assertSee('RC-OTHER')
            ->assertDontSee('RC-FINDME');
    }

    private function order(string $number, string $name, string $status, string $payment, int $total): void
    {
        Order::query()->create([
            'order_number' => $number,
            'customer_name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.com',
            'phone' => '03001234567',
            'street' => '1 Mall Road',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'zip' => '54000',
            'payment_method' => 'cod',
            'payment_status' => $payment,
            'status' => $status,
            'subtotal' => $total,
            'shipping_fee' => 0,
            'total' => $total,
        ]);
    }
}
