<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class StorefrontCache
{
    public const VERSION_KEY = 'storefront.products.version';

    public static function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn (): int => 1);
    }

    public static function bump(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    public static function listingKey(string $scope, int $page, string $extra = ''): string
    {
        return sprintf(
            'storefront.v%d.list.%s.p%d.%s',
            self::version(),
            $scope,
            max(1, $page),
            md5($extra),
        );
    }

    public static function detailKey(int|string $id): string
    {
        return sprintf('storefront.v%d.product.%d', self::version(), $id);
    }

    public static function clearAll(): void
    {
        Cache::flush();
        Artisan::call('view:clear');
        self::bump();
    }
}
