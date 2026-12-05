<?php

namespace Tests\Feature;

use App\Mail\OrderStatusMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StoreCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withCredentials();
    }

    public function test_guest_can_add_a_variant_and_place_an_order(): void
    {
        Mail::fake();

        $variant = $this->variant(8);

        $this->keepCookies($this->postJson('/cart', [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]))->assertOk()->assertJsonPath('cart_count', 2);

        $this->postJson('/checkout', [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'phone' => '03001112233',
            'street' => '12 Gulberg',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'zip' => '54000',
            'payment' => 'cash-on-delivery',
            'source' => 'cart',
        ])->assertOk()->assertJsonStructure(['order_number']);

        $this->assertDatabaseHas('orders', [
            'email' => 'sara@example.com',
            'user_id' => null,
        ]);
        $this->assertSame(6, $variant->fresh()->stock);

        Mail::assertQueued(OrderStatusMail::class, function (OrderStatusMail $mail): bool {
            return $mail->eventType === 'placed'
                && $mail->hasTo('sara@example.com')
                && $mail->order->items->isNotEmpty();
        });

        $order = Order::query()->firstOrFail();
        $html = (new OrderStatusMail($order, 'placed'))->render();
        $this->assertStringContainsString($order->order_number, $html);
        $this->assertStringContainsString('Thank you, Sara Ali.', $html);
        $this->assertStringContainsString($order->shipping_fee === 0 ? 'Free' : (string) $order->shipping_fee, $html);
    }

    public function test_login_keeps_the_guest_cart(): void
    {
        $variant = $this->variant(5);
        $user = User::factory()->create([
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
        ]);

        $this->keepCookies($this->postJson('/cart', [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]))->assertOk();

        $this->keepCookies($this->post('/login', [
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
        ]))->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('cart_items', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
    }

    private function keepCookies(TestResponse $response): TestResponse
    {
        foreach ($response->headers->getCookies() as $cookie) {
            $this->unencryptedCookies[$cookie->getName()] = $cookie->getValue();
        }

        return $response;
    }

    private function variant(int $stock): ProductVariant
    {
        $supplier = Supplier::query()->create([
            'name' => 'Hira',
            'shop_name' => 'Ruh Atelier',
            'contact_address' => 'Gulberg',
            'city' => 'Lahore',
        ]);
        $category = Category::query()->create([
            'name' => 'Women',
            'slug' => 'women',
        ]);
        $product = Product::query()->create([
            'supplier_id' => $supplier->id,
            'category_id' => $category->id,
            'name' => 'Test Kurta',
            'slug' => 'test-kurta',
            'description' => 'Soft lawn.',
            'price' => 3000,
            'compare_price' => 4000,
        ]);

        return ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'RC-TEST-S-IVORY',
            'size' => 'S',
            'color' => 'Ivory',
            'stock' => $stock,
        ]);
    }
}
