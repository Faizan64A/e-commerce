<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::post('cache/clear', CacheController::class)->name('cache.clear');
Route::put('announcement', [AnnouncementController::class, 'update'])->name('announcement.update');

Route::resource('suppliers', SupplierController::class);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('subcategories', SubcategoryController::class)->except(['show']);
Route::resource('banners', BannerController::class)->except(['show']);
Route::post('blog/upload', [BlogController::class, 'upload'])->name('blog.upload');
Route::resource('blog', BlogController::class)->except(['show'])->parameters(['blog' => 'post']);
Route::resource('products', ProductController::class);

Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');

Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');

Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
Route::post('seo/generate', [SeoController::class, 'generate'])->name('seo.generate');

Route::get('shipping', [ShippingController::class, 'index'])->name('shipping.index');
Route::put('shipping', [ShippingController::class, 'update'])->name('shipping.update');
