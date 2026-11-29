<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'ordersToday' => Order::query()->whereDate('created_at', today())->count(),
            'pendingOrders' => Order::query()->where('status', 'pending')->count(),
            'revenue' => (int) Order::query()->where('status', '!=', 'cancelled')->sum('total'),
            'productCount' => Product::query()->count(),
            'lowStock' => ProductVariant::query()->where('is_active', true)->where('stock', '<=', 3)->count(),
            'customers' => User::query()->where('role', 'customer')->count(),
            'recentOrders' => Order::query()->with('user')->latest()->limit(8)->get(),
            'lowStockItems' => ProductVariant::query()->with('product')->where('stock', '<=', 3)->orderBy('stock')->limit(6)->get(),
            'announcement' => Setting::getValue('announcement', ''),
        ]);
    }
}
