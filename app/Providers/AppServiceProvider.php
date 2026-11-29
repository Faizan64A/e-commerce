<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\FavoriteService;
use App\Support\Pricing;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (request()->header('x-forwarded-proto') === 'https' || str_contains((string) request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }

        View::composer([
            'layouts.store',
            'layouts.auth',
            'products.index',
            'products.category',
            'products.search',
            'products.show',
        ], function ($view): void {
            $favorites = app(FavoriteService::class)->ids();

            $view->with([
                'storeFavoriteIds' => $favorites,
                'storeFavCount' => count($favorites),
                'storeCartCount' => app(CartService::class)->count(),
                'storeAnnouncement' => Setting::getValue(
                    'announcement',
                    'Complimentary Nationwide Shipping on Orders Over ₨'.number_format(Pricing::FREE_SHIPPING_THRESHOLD),
                ),
                'storeCategories' => Category::query()
                    ->where('is_active', true)
                    ->with(['subcategories' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                    ->orderBy('sort_order')
                    ->get(),
            ]);
        });
    }
}
