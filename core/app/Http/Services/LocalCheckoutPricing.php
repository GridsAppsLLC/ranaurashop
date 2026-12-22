<?php

namespace App\Http\Services;

final class LocalCheckoutPricing
{
    public static function appliedDiscount(float $eligibleSubtotal, float $requestedDiscount): float
    {
        return round(max(0, min($eligibleSubtotal, $requestedDiscount)), 2);
    }

    public static function payable(float $beforeCoupon, float $shipping, float $discount): float
    {
        return round(max(0, $beforeCoupon - $shipping - max(0, $discount)) + max(0, $shipping), 2);
    }
}
