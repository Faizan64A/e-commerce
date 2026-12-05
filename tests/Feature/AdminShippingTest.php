<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Pricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminShippingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_shipping_fee_and_free_threshold(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->put('/admin/shipping', [
                'shipping_fee' => 300,
                'free_shipping_threshold' => 5000,
            ])
            ->assertRedirect('/admin/shipping');

        $this->assertSame(300, Pricing::shippingFee());
        $this->assertSame(5000, Pricing::freeShippingThreshold());
        $this->assertSame(300, Pricing::shipping(2500));
        $this->assertSame(0, Pricing::shipping(5000));
    }

    public function test_admin_can_disable_free_threshold_or_make_shipping_free(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->put('/admin/shipping', [
            'shipping_fee' => 250,
            'free_shipping_threshold' => 0,
        ]);

        $this->assertSame(250, Pricing::shipping(10000));

        $this->actingAs($admin)->put('/admin/shipping', [
            'shipping_fee' => 0,
            'free_shipping_threshold' => 2000,
        ]);

        $this->assertSame(0, Pricing::shipping(500));
    }
}
