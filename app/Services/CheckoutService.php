<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\Pricing;
use App\Support\StorefrontCache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private CartService $cart) {}

    /**
     * @param  array{name: string, email: string, phone?: string|null, street: string, city: string, province: string, zip: string, payment: string}  $data
     */
    public function place(?User $user, array $data, string $source): Order
    {
        return DB::transaction(function () use ($user, $data, $source): Order {
            $lines = $source === 'buy_now' ? $this->cart->buyNowLines() : $this->cart->lines();

            if ($lines === []) {
                throw ValidationException::withMessages([
                    'cart' => 'Your bag is empty.',
                ]);
            }

            $subtotal = 0;
            $locked = [];

            foreach ($lines as $line) {
                $variant = ProductVariant::query()
                    ->with('product')
                    ->lockForUpdate()
                    ->find($line['variant_id']);

                if (! $variant || ! $variant->is_active || ! $variant->product?->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One of the selected pieces is no longer available.',
                    ]);
                }

                if ($variant->stock < $line['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => 'Only '.$variant->stock.' left for '.$variant->product->name.' ('.$variant->size.' / '.$variant->color.').',
                    ]);
                }

                $unit = $variant->unitPrice();
                $lineTotal = $unit * $line['quantity'];
                $subtotal += $lineTotal;
                $locked[] = [$variant, $line['quantity'], $unit, $lineTotal];
            }

            $shipping = Pricing::shipping($subtotal);
            $order = Order::query()->create([
                'user_id' => $user?->id,
                'order_number' => $this->orderNumber(),
                'customer_name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'street' => $data['street'],
                'city' => $data['city'],
                'province' => $data['province'],
                'zip' => $data['zip'],
                'payment_method' => $data['payment'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            foreach ($locked as [$variant, $quantity, $unit, $lineTotal]) {
                $variant->decrement('stock', $quantity);
                $order->items()->create([
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'supplier_id' => $variant->product->supplier_id,
                    'product_name' => $variant->product->name,
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'sku' => $variant->sku,
                    'unit_price' => $unit,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
            }

            if ($source === 'buy_now') {
                session()->forget('buy_now');
            } else {
                $this->cart->clear();
            }

            if ($user) {
                if (! empty($data['phone']) && empty($user->phone)) {
                    $user->update(['phone' => $data['phone']]);
                }

                if (empty($data['used_saved_address'])) {
                    $hasDefault = $user->addresses()->where('is_default', true)->exists();
                    $shouldSave = ! $hasDefault || ! empty($data['save_address']);

                    if ($shouldSave) {
                        $user->addresses()->create([
                            'name' => $data['name'],
                            'phone' => $data['phone'] ?? $user->phone,
                            'street' => $data['street'],
                            'city' => $data['city'],
                            'province' => $data['province'],
                            'zip' => $data['zip'],
                            'is_default' => ! $hasDefault,
                        ]);
                    }
                }
            }

            StorefrontCache::bump();

            return $order;
        });
    }

    private function orderNumber(): string
    {
        do {
            $number = 'RC-'.Str::upper(Str::random(8));
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
