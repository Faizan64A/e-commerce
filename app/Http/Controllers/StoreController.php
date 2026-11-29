<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\FavoriteService;
use App\Support\Pricing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function cart(CartService $cart): View
    {
        $lines = $cart->lines();
        $subtotal = collect($lines)->sum(fn (array $line): int => $line['price'] * $line['quantity']);

        return view('store.cart', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => Pricing::shipping($subtotal),
        ]);
    }

    public function checkout(Request $request, CartService $cart): View
    {
        $source = $request->query('source') === 'buy_now' ? 'buy_now' : 'cart';
        $lines = $source === 'buy_now' ? $cart->buyNowLines() : $cart->lines();
        $subtotal = collect($lines)->sum(fn (array $line): int => $line['price'] * $line['quantity']);
        $user = $request->user();
        $addresses = $user
            ? $user->addresses()->orderByDesc('is_default')->latest()->get()
            : collect();

        return view('store.checkout', [
            'lines' => $lines,
            'source' => $source,
            'subtotal' => $subtotal,
            'shipping' => Pricing::shipping($subtotal),
            'addresses' => $addresses,
            'address' => $addresses->firstWhere('is_default', true) ?? $addresses->first(),
        ]);
    }

    public function favorites(FavoriteService $favorites): View
    {
        return view('store.favorites', [
            'products' => $favorites->cards(),
        ]);
    }
}
