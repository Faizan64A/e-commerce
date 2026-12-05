<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecaptchaProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.recaptcha.site_key' => 'test-site-key',
            'services.recaptcha.secret' => 'test-secret',
            'services.recaptcha.min_score' => 0.5,
        ]);
    }

    public function test_login_page_loads_invisible_recaptcha_v3(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('recaptcha/api.js?render=test-site-key', false)
            ->assertSee('data-recaptcha-action="login"', false)
            ->assertDontSee('class="g-recaptcha"', false);
    }

    public function test_login_is_rejected_without_recaptcha(): void
    {
        $this->from(route('login'))->post('/login', [
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('g-recaptcha-response');
    }

    public function test_signup_is_rejected_without_recaptcha(): void
    {
        $this->from(route('register'))->post('/signup', [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('g-recaptcha-response');
    }

    public function test_forgot_password_is_rejected_without_recaptcha(): void
    {
        $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'sara@example.com',
        ])->assertRedirect(route('password.request'))->assertSessionHasErrors('g-recaptcha-response');
    }

    public function test_reset_password_is_rejected_without_recaptcha(): void
    {
        $this->from(route('password.reset', ['token' => 'reset-token']))->post(route('password.update'), [
            'token' => 'reset-token',
            'email' => 'sara@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('g-recaptcha-response');
    }

    public function test_contact_page_loads_invisible_recaptcha_v3(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('recaptcha/api.js?render=test-site-key', false)
            ->assertSee('data-recaptcha-action="contact"', false);
    }

    public function test_contact_is_rejected_without_recaptcha(): void
    {
        $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'message' => 'I have a question about my order.',
        ])->assertRedirect(route('contact'))->assertSessionHasErrors('g-recaptcha-response');
    }

    public function test_checkout_is_rejected_without_recaptcha(): void
    {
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
        ])->assertUnprocessable()->assertJsonValidationErrors('g-recaptcha-response');
    }

    public function test_login_succeeds_when_google_verifies_the_token(): void
    {
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
                'action' => 'login',
            ]),
        ]);

        $user = User::factory()->create([
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
            'g-recaptcha-response' => 'valid-token',
        ])->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);

        Http::assertSent(fn ($request) => $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
            && $request['response'] === 'valid-token'
            && $request['secret'] === 'test-secret');
    }

    public function test_login_is_rejected_when_recaptcha_score_is_too_low(): void
    {
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.1,
                'action' => 'login',
            ]),
        ]);

        User::factory()->create([
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
        ]);

        $this->from(route('login'))->post('/login', [
            'email' => 'shopper@ruhza.com',
            'password' => 'password',
            'g-recaptcha-response' => 'low-score-token',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('g-recaptcha-response');

        $this->assertGuest();
    }

    public function test_checkout_succeeds_when_google_verifies_the_token(): void
    {
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
                'action' => 'checkout',
            ]),
        ]);

        $variant = $this->variant(8);

        $this->postJson('/cart', [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertOk();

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
            'g-recaptcha-response' => 'valid-token',
        ])->assertOk()->assertJsonStructure(['order_number']);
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
