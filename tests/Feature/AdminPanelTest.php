<?php

namespace Tests\Feature;

use App\Models\Order;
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
