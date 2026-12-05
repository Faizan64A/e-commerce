<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Pricing;
use App\Support\StorefrontCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingController extends Controller
{
    public function index(): View
    {
        return view('admin.shipping.edit', [
            'shippingFee' => Pricing::shippingFee(),
            'freeShippingThreshold' => Pricing::freeShippingThreshold(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_fee' => ['required', 'integer', 'min:0', 'max:100000'],
            'free_shipping_threshold' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        Setting::putValue('shipping_fee', (string) $data['shipping_fee']);
        Setting::putValue('free_shipping_threshold', (string) $data['free_shipping_threshold']);
        StorefrontCache::bump();

        return redirect()->route('admin.shipping.index')->with('status', 'Shipping charges updated.');
    }
}
