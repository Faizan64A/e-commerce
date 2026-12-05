<?php

namespace App\Support;

use App\Models\Setting;

class Pricing
{
    public const FREE_SHIPPING_THRESHOLD = 2000;

    public const SHIPPING_FEE = 500;

    public static function shippingFee(): int
    {
        return max(0, (int) Setting::getValue('shipping_fee', (string) self::SHIPPING_FEE));
    }

    public static function freeShippingThreshold(): int
    {
        return max(0, (int) Setting::getValue('free_shipping_threshold', (string) self::FREE_SHIPPING_THRESHOLD));
    }

    public static function shipping(int $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        $fee = self::shippingFee();
        if ($fee === 0) {
            return 0;
        }

        $threshold = self::freeShippingThreshold();
        if ($threshold > 0 && $subtotal >= $threshold) {
            return 0;
        }

        return $fee;
    }
}
