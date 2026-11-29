<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function cart(): ?Cart
    {
        if ($user = auth()->user()) {
            return Cart::query()->where('user_id', $user->id)->first();
        }

        return Cart::query()
            ->where('session_id', session()->getId())
            ->whereNull('user_id')
            ->first();
    }

    public function cartOrCreate(): Cart
    {
        $cart = $this->cart();

        if ($cart) {
            return $cart;
        }

        return Cart::query()->create([
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : session()->getId(),
        ]);
    }

    public function count(): int
    {
        $cart = $this->cart();

        if (! $cart) {
            return 0;
        }

        return (int) $cart->items()->sum('quantity');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function lines(): array
    {
        $cart = $this->cart();

        if (! $cart) {
            return [];
        }

        $cart->load([
            'items.variant.product.images',
            'items.product',
        ]);

        $lines = [];

        foreach ($cart->items as $item) {
            $variant = $item->variant;
            $product = $variant?->product;

            if (! $variant || ! $product || ! $product->is_active || ! $variant->is_active) {
                $item->delete();

                continue;
            }

            $quantity = min($item->quantity, max($variant->stock, 0));

            if ($quantity < 1) {
                $item->delete();

                continue;
            }

            $price = $variant->unitPrice();

            if ($item->quantity !== $quantity || $item->unit_price !== $price) {
                $item->update([
                    'quantity' => $quantity,
                    'unit_price' => $price,
                ]);
            }

            $image = $product->images->firstWhere('product_variant_id', $variant->id)?->url
                ?? $product->images->sortBy('sort_order')->first()?->url;

            $lines[] = [
                'id' => $item->id,
                'variant_id' => $variant->id,
                'product_id' => $product->id,
                'product_slug' => $product->slug,
                'name' => $product->name,
                'price' => $price,
                'quantity' => $quantity,
                'stock' => $variant->stock,
                'size' => $variant->size,
                'color' => $variant->color,
                'sku' => $variant->sku,
                'image' => $image,
            ];
        }

        return $lines;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function buyNowLines(): array
    {
        $payload = session('buy_now');

        if (! is_array($payload)) {
            return [];
        }

        $variant = ProductVariant::query()
            ->with(['product.images'])
            ->where('is_active', true)
            ->find($payload['variant_id'] ?? null);

        if (! $variant || ! $variant->product?->is_active) {
            session()->forget('buy_now');

            return [];
        }

        $quantity = min((int) ($payload['quantity'] ?? 1), $variant->stock);

        if ($quantity < 1) {
            return [];
        }

        $product = $variant->product;
        $image = $product->images->firstWhere('product_variant_id', $variant->id)?->url
            ?? $product->images->sortBy('sort_order')->first()?->url;

        return [[
            'id' => 'buy-now',
            'variant_id' => $variant->id,
            'product_id' => $product->id,
            'product_slug' => $product->slug,
            'name' => $product->name,
            'price' => $variant->unitPrice(),
            'quantity' => $quantity,
            'stock' => $variant->stock,
            'size' => $variant->size,
            'color' => $variant->color,
            'sku' => $variant->sku,
            'image' => $image,
        ]];
    }

    public function add(ProductVariant $variant, int $quantity): void
    {
        $variant->loadMissing('product');
        $this->guardVariant($variant, $quantity);

        $cart = $this->cartOrCreate();
        $item = $cart->items()->where('product_variant_id', $variant->id)->first();
        $nextQuantity = $quantity + (int) ($item?->quantity ?? 0);
        $this->guardVariant($variant, $nextQuantity);

        if ($item) {
            $item->update([
                'quantity' => $nextQuantity,
                'unit_price' => $variant->unitPrice(),
            ]);

            return;
        }

        $cart->items()->create([
            'product_id' => $variant->product_id,
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
            'unit_price' => $variant->unitPrice(),
        ]);
    }

    public function buyNow(ProductVariant $variant, int $quantity): void
    {
        $variant->loadMissing('product');
        $this->guardVariant($variant, $quantity);

        session([
            'buy_now' => [
                'variant_id' => $variant->id,
                'quantity' => $quantity,
            ],
        ]);
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        $this->assertOwns($item);
        $variant = $item->variant()->with('product')->firstOrFail();
        $this->guardVariant($variant, $quantity);

        $item->update([
            'quantity' => $quantity,
            'unit_price' => $variant->unitPrice(),
        ]);
    }

    public function remove(CartItem $item): void
    {
        $this->assertOwns($item);
        $item->delete();
    }

    public function clear(): void
    {
        $this->cart()?->items()->delete();
    }

    public function adoptGuest(string $sessionId, User $user): void
    {
        $guest = Cart::query()
            ->where('session_id', $sessionId)
            ->whereNull('user_id')
            ->first();

        if (! $guest) {
            return;
        }

        $userCart = Cart::query()->where('user_id', $user->id)->first();

        if (! $userCart) {
            $guest->update([
                'user_id' => $user->id,
                'session_id' => null,
            ]);

            return;
        }

        foreach ($guest->items as $item) {
            $existing = $userCart->items()->where('product_variant_id', $item->product_variant_id)->first();

            if ($existing) {
                $existing->update([
                    'quantity' => $existing->quantity + $item->quantity,
                ]);
            } else {
                $item->update(['cart_id' => $userCart->id]);
            }
        }

        $guest->delete();
    }

    public function assertOwns(CartItem $item): void
    {
        $cart = $this->cart();

        if (! $cart || $item->cart_id !== $cart->id) {
            abort(404);
        }
    }

    private function guardVariant(ProductVariant $variant, int $quantity): void
    {
        if (! $variant->is_active || ! $variant->product?->is_active) {
            throw ValidationException::withMessages([
                'variant' => 'This option is no longer available.',
            ]);
        }

        if ($quantity < 1 || $quantity > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'Only '.$variant->stock.' left for '.$variant->size.' / '.$variant->color.'.',
            ]);
        }
    }
}
