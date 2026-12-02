<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = $user->orders()
            ->with(['items.product.images'])
            ->paginate(10);

        return view('store.orders', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['items.product.images']);

        return view('store.order-show', [
            'user' => $request->user(),
            'order' => $order,
        ]);
    }

    public function track(Request $request): View
    {
        $orderNumber = strtoupper(trim($request->string('order_number')->toString()));
        $order = null;

        if ($orderNumber !== '') {
            $order = Order::query()
                ->with(['items.product.images'])
                ->where('order_number', $orderNumber)
                ->first();
        }

        return view('store.track-order', [
            'orderNumber' => $orderNumber,
            'order' => $order,
            'searched' => $orderNumber !== '',
        ]);
    }
}
