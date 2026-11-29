<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function store(Request $request, CartService $cart): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $variant = ProductVariant::query()->with('product')->findOrFail($data['variant_id']);
        $cart->add($variant, (int) ($data['quantity'] ?? 1));

        return $this->payload($cart, 'Added to bag');
    }

    public function buyNow(Request $request, CartService $cart): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $variant = ProductVariant::query()->with('product')->findOrFail($data['variant_id']);
        $cart->buyNow($variant, (int) ($data['quantity'] ?? 1));

        return response()->json([
            'redirect' => route('checkout', ['source' => 'buy_now']),
        ]);
    }

    public function update(Request $request, CartItem $item, CartService $cart): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cart->updateQuantity($item, (int) $data['quantity']);

        return $this->payload($cart, 'Bag updated');
    }

    public function destroy(CartItem $item, CartService $cart): JsonResponse
    {
        $cart->remove($item);

        return $this->payload($cart, 'Removed from bag');
    }

    private function payload(CartService $cart, string $message): JsonResponse
    {
        $lines = $cart->lines();
        $subtotal = collect($lines)->sum(fn (array $line): int => $line['price'] * $line['quantity']);

        return response()->json([
            'message' => $message,
            'cart_count' => collect($lines)->sum('quantity'),
            'empty' => $lines === [],
            'items_html' => view('partials.cart-items', ['lines' => $lines])->render(),
            'summary_html' => view('partials.cart-summary', [
                'lines' => $lines,
                'subtotal' => $subtotal,
            ])->render(),
        ]);
    }
}
