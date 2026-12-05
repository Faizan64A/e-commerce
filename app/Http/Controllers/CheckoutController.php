<?php

namespace App\Http\Controllers;

use App\Mail\OrderStatusMail;
use App\Models\Address;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Support\Provinces;
use App\Support\Recaptcha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function store(Request $request, CheckoutService $checkout, CartService $cart): JsonResponse
    {
        $user = $request->user();
        $usingSavedAddress = $user !== null && $request->filled('address_id') && $request->input('address_id') !== 'new';

        if ($usingSavedAddress) {
            $validated = $request->validate([
                'address_id' => [
                    'required',
                    Rule::exists('addresses', 'id')->where('user_id', $user->id),
                ],
                'payment' => ['required', Rule::in(['cash-on-delivery', 'jazzcash', 'easypaisa'])],
                'source' => ['nullable', Rule::in(['cart', 'buy_now'])],
                ...Recaptcha::rules('checkout'),
            ], Recaptcha::messages());

            /** @var Address $savedAddress */
            $savedAddress = $user->addresses()->findOrFail($validated['address_id']);

            $data = [
                'name' => $savedAddress->name ?: $user->name,
                'email' => $user->email,
                'phone' => $savedAddress->phone ?: $user->phone,
                'street' => $savedAddress->street,
                'city' => $savedAddress->city,
                'province' => $savedAddress->province,
                'zip' => $savedAddress->zip ?: '00000',
                'payment' => $validated['payment'],
                'source' => $validated['source'] ?? 'cart',
                'used_saved_address' => true,
            ];
        } else {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'string', 'max:30'],
                'street' => ['required', 'string', 'max:255'],
                'city' => ['required', 'string', 'max:120'],
                'province' => ['required', Rule::in(Provinces::all())],
                'zip' => ['required', 'string', 'max:20'],
                'payment' => ['required', Rule::in(['cash-on-delivery', 'jazzcash', 'easypaisa'])],
                'source' => ['nullable', Rule::in(['cart', 'buy_now'])],
                'save_address' => ['nullable', 'boolean'],
                ...Recaptcha::rules('checkout'),
            ], Recaptcha::messages());
            unset($data['g-recaptcha-response']);
            $data['used_saved_address'] = false;
            $data['save_address'] = $request->boolean('save_address', true);
        }

        $source = ($data['source'] ?? 'cart') === 'buy_now' ? 'buy_now' : 'cart';
        $order = $checkout->place($user, $data, $source);

        Mail::to($order->email)->queue(new OrderStatusMail($order, 'placed'));

        return response()->json([
            'message' => 'Order placed',
            'order_number' => $order->order_number,
            'order_url' => $user ? route('orders.show', $order) : null,
            'cart_count' => $cart->count(),
        ]);
    }
}
