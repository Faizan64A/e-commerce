<?php

namespace App\Support;

class Pricing
{
    public const FREE_SHIPPING_THRESHOLD = 2000;

    public const SHIPPING_FEE = 500;

    public static function shipping(int $subtotal): int
    {
        if ($subtotal <= 0 || $subtotal >= self::FREE_SHIPPING_THRESHOLD) {
            return 0;
        }

        return self::SHIPPING_FEE;
    }
}
