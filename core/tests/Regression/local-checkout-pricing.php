<?php

require __DIR__ . '/../../app/Http/Services/LocalCheckoutPricing.php';

use App\Http\Services\LocalCheckoutPricing;

$cases = [
    [350.0, 20.0, 0.0, 350.0],
    [350.0, 30.0, 50.0, 300.0],
    [350.0, 70.0, 50.0, 300.0],
    [120.0, 20.0, 1000.0, 20.0],
    [100.0, 20.0, -10.0, 100.0],
    [100.33, 20.0, 10.11, 90.22],
];
foreach ($cases as [$before, $shipping, $discount, $expected]) {
    if (LocalCheckoutPricing::payable($before, $shipping, $discount) !== $expected) {
        throw new RuntimeException('Incorrect payable amount');
    }
}
foreach ([[100.0, 200.0, 100.0], [100.0, 20.0, 20.0], [100.0, -5.0, 0.0], [50.0, 50.0, 50.0]] as [$eligible, $requested, $expected]) {
    if (LocalCheckoutPricing::appliedDiscount($eligible, $requested) !== $expected) {
        throw new RuntimeException('Incorrect applied coupon discount');
    }
}
echo "Passed 10 local checkout arithmetic cases\n";
