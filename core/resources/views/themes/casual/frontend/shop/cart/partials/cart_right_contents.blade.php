<div class="col-xl-4 mt-4">
    <div class="coupon-wrapper border-1">
        <div class="coupon-contents coupon-padding">
            @php
                $subtotal = 0;
                $regularSubtotal = 0;
                $carts = Cart::content();
                foreach ($carts ?? [] as $item)
                {
                    $unitPrice = calculatePrice($item->price, $item->options);
                    $regular = $item->options->regular_price;
                    $regularUnit = is_numeric($regular) && $regular > 0 ? calculatePrice($regular, $item->options) : $unitPrice;
                    $subtotal += $unitPrice * $item->qty;
                    $regularSubtotal += max($unitPrice, $regularUnit) * $item->qty;
                }

                $total = $subtotal;
            @endphp

            <h4 class="coupon-contents-title"> {{__('Cart Total:')}} </h4>
            <div class="coupon-contents-details mt-4">
                <ul class="coupon-contents-details-list coupon-border">
                    <li class="coupon-contents-details-list-item">
                        <h6 class="coupon-contents-details-list-item-title"> {{__('Before product discounts')}} </h6><span>{{amount_with_currency_symbol($regularSubtotal)}}</span>
                    </li>
                    <li class="coupon-contents-details-list-item">
                        <h6 class="coupon-contents-details-list-item-title">{{__('Product savings')}}</h6><span>{{amount_with_currency_symbol(max(0, $regularSubtotal - $subtotal))}}</span>
                    </li>
                    <li class="coupon-contents-details-list-item">
                        <h6 class="coupon-contents-details-list-item-title"> {{__('Sub Total')}} </h6> <span class="coupon-contents-details-list-item-price fw-500"> {{amount_with_currency_symbol($subtotal)}} </span>
                    </li>
                </ul>
                <ul class="coupon-contents-details-list coupon-border">
                    <li class="coupon-contents-details-list-item"> <span> {{__('Tax')}} ({{__('Incl')}}. --%) </span> <span> -- </span> </li>
                </ul>
                <ul class="coupon-contents-details-list coupon-border">
                    <li class="coupon-contents-details-list-item">
                        <h6 class="coupon-title"> {{__('Total Amount')}} </h6> <span class="coupon-price fw-500 color-heading"> {{amount_with_currency_symbol($total)}} </span>
                    </li>
                </ul>
                <div class="btn-wrapper mt-3">
                    <a href="{{route('tenant.shop.checkout')}}" class="cmn-btn cmn-btn-bg-1 w-100 radius-0"> {{__('Proceed to Checkout')}} </a>
                </div>
            </div>
        </div>
    </div>
</div>
