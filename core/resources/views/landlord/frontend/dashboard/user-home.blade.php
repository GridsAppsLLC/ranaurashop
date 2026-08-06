@php use App\Models\PaymentLogs;
use Illuminate\Support\Facades\Auth; @endphp

@extends('landlord.frontend.dashboard.master')

@section('page-title')
    {{__('User Home')}}
@endsection

@section('title')
    {{__('User Home')}}
@endsection

@section('style')
    <style>
        .badge {
            font-size: 15px;
        }

        .payment_getway_image ul {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            align-items: stretch;
        }

        .payment_getway_image ul li {
            width: calc(100% / 5 - 8px);
            transition: 0.3s;
            border: 2px solid transparent;
            cursor: pointer;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            border-color: #ddd;
            overflow: hidden;
            height: 42px;
        }

        .payment_getway_image ul li:is(:hover, .selected) {
            border: 2px solid red;
        }

        .text-center .confirm-details--icon {
            margin-inline: auto;
        }

        .confirm-details--icon {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 50px;
            width: 50px;
            border-radius: 50%;
            background-color: var(--main-color-three);
            color: #fff;
            font-size: 24px;
        }

        .confirm-details--title {
            font-size: 24px;
        }

        .confirm-details--para {
            font-size: 16px;
        }
    </style>
@endsection

@section('section')
    @auth
        <script>
            window.auth_id = {{ auth()->id() }};
        </script>
    @else
        <script>
            window.auth_id = null;
        </script>
    @endauth

    @php
        $auth_user = Auth::guard('web')->user();
        $user = Auth::guard('web')->user();
    @endphp

    <div class="col-span-full lg:col-span-9">
        <!-- Top Header -->
        <header class="bg-[#F8FAFB] lg:sticky top-[78px] z-30 border-b rounded-t-3xl">
            <div class="px-6 py-2.5 flex flex-col lg:flex-row gap-4 lg:gap-0 items-center justify-between">
                <div class="flex items-center w-full lg:w-auto">
                    <!-- Mobile Menu Button -->
                    <button id="menuBtn"
                        class="block lg:hidden text-sub2Title hover:text-teal-600 focus:outline-none pr-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="icon-base ti tabler-menu-2 icon-24px sm:icon-28px"></i>
                    </button>

                    <div class="ml-3 lg:ml-0 flex-1 lg:flex-none">
                        <h1 class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-bold text-gray-800 leading-tight">
                            {{__('Dashboard')}}</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1 line-clamp-1 sm:line-clamp-none">
                            {{__('Welcome back, manage your shops and orders')}}</p>
                    </div>
                </div>

                <button
                    class="w-full lg:w-auto open-purchase-modal btn-primary text-white bg-aside px-4 py-2.5 sm:px-6 lg:px-6 sm:py-2.5 lg:py-2.5 rounded-lg font-normal lg:font-medium shadow-lg text-sm sm:text-base md:text-lg focus:outline-none focus:ring-2 focus:ring-teal-400 focus:ring-offset-2 transition-all hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] min-w-[120px]">
                    {{__('Create Shop')}}
                </button>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Order Card -->
                <div
                    class="stat-card will-animate animate-fade-in delay-100 bg-[#92E721]/10 rounded-xl p-6 border border-[#92E721]">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-lg font-normal text-sub2Title mb-2">{{__('Total Order')}}</p>
                            <h3 class="text-4xl font-bold font-urbanist text-secondary mb-2">{{ $package_orders ?? 0 }}</h3>
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4 text-[#0C4D54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-[#92E721]/30 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#0C4D54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Support Tickets Card -->
                <div
                    class="stat-card will-animate animate-fade-in delay-200 bg-primary/10 rounded-xl p-6 border border-[#0C4D54]">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-lg font-medium text-sub2Title mb-2">{{__('Support Tickets')}}</p>
                            <h3 class="text-4xl font-bold text-gray-800 font-display mb-2">{{ $support_tickets ?? 0 }}</h3>
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4 text-[#0C4D54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#0C4D54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Active Website Card -->
                <div
                    class="stat-card will-animate animate-fade-in delay-200 bg-[#FFB922]/10 rounded-xl p-6 border border-[#FFB922]">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-lg font-medium text-sub2Title mb-2">{{__('Active Website')}}</p>
                            <h3 class="text-4xl font-bold text-gray-800 font-display mb-2">
                                {{ count($user->tenant_details ?? []) }}</h3>
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4 text-[#0C4D54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-[#FFB922]/20 rounded-full flex items-center justify-center">
                            <i class="icon-base ti tabler-activity"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Platform Growth Chart -->
            <div class="will-animate animate-fade-in delay-300 bg-white rounded-xl p-6 mb-8 border border-borderCS">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-medium text-secondary">{{__('Platform Growth')}}</h3>
                        <p class="text-sm text-sub2Title mt-1">{{__('Store creation over the last 6 months')}}</p>
                    </div>
                    <div class="bg-gradient-to-r bg-primary/10 px-4 py-2 rounded-lg">
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4 text-[#0C4D54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="chart-container h-[400px]">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>

            <!-- Your Shops Section -->
            <div class="will-animate animate-fade-in delay-400 bg-white rounded-xl p-6 border border-borderCS">
                <div class="mb-4">
                    <h3 class="text-xl font-medium text-secondary">{{__('Your Shops')}}</h3>
                    <p class="text-sm text-sub2Title mt-1">{{__('Manage and access your online stores')}}</p>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-2xl">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr class="border-b">
                                    <th class="text-left py-3 px-4 text-base font-medium text-secondary">{{__('ID')}}</th>
                                    <th class="text-left py-3 px-4 text-base font-medium text-secondary">{{__('Site')}}</th>
                                    <th class="text-right py-3 px-4 text-base font-medium text-secondary">{{__('Actions')}}
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                @foreach($tenant_details ?? [] as $key => $data)
                                    @php
                                        $url = '';
                                        $central = '.' . env('CENTRAL_DOMAIN');

                                        if (!empty($data->custom_domain?->custom_domain) && $data->custom_domain?->custom_domain_status == 'connected') {
                                            $custom_url = $data->custom_domain?->custom_domain;
                                            $url = tenant_url_with_protocol($custom_url);
                                        } else {
                                            $local_url = $data->id . $central;
                                            $url = tenant_url_with_protocol($local_url);
                                        }

                                        $hash_token = hash_hmac('sha512', $user->username . '_' . $data->id, $data->unique_key);
                                        $visit_url = $url;
                                        $admin_login_url = $url . '/token-login/' . $hash_token;
                                    @endphp

                                    <tr class="{{ !$loop->last ? 'border-b border-borderCS' : '' }}">
                                        <td class="py-4 px-4">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary/10 text-[#0C4D54] flex items-center justify-center text-sm font-semibold">
                                                {{ $tenant_details->firstItem() + $key }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-2 h-2 rounded-full bg-primary animate-pulse"></div>
                                                <span class="text-base font-normal text-sub2Title">{{ $url }}</span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4 text-right">
                                            <button
                                                class="action-btn text-gray-400 hover:text-sub2Title border rounded-md hover:bg-gray-50"
                                                data-visit-url="{{ $visit_url }}" data-admin-url="{{ $admin_login_url }}">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class=" {{ $tenant_details->hasPages() ? 'p-6' : '' }} ">
                    {!! $tenant_details->links('vendor.pagination.tailwind') !!}
                </div>
            </div>


        </main>
    </div>

    {{-- Legacy modals hidden — purchase flow now handled by #purchaseFlowModal in footer --}}
    <div id="user_add_subscription" style="display:none!important" aria-hidden="true">
        <div
            class="fixed z-40 bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden max-h-[90vh] overflow-y-auto">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 pt-6 pb-4">
                <h2 class="text-lg font-bold text-gray-800">{{__('Create Shop')}}</h2>
                <button
                    class="btn-close-modal w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition text-gray-500"
                    data-modal-target="#user_add_subscription">
                    <i class="ti tabler-x text-lg"></i>
                </button>
            </div>

            <!-- Body -->
            <form action="{{route(route_prefix() . 'frontend.order.payment.form')}}" id="user_add_subscription_form"
                method="post" enctype="multipart/form-data">
                @csrf

                <div class="px-6 pb-6 flex flex-col gap-5">
                    <input type="hidden" name="subs_user_id" id="subs_user_id" value="{{$user->id}}">
                    <input type="hidden" name="package_id" id="subs_pack_id">
                    <input type="hidden" name="name" id="name" value="{{$auth_user->name}}">
                    <input type="hidden" name="email" id="email" value="{{$auth_user->email}}">
                    <input type="hidden" name="payment_gateway" value="manual_payment"
                        class="payment_gateway_passing_clicking_name">

                    <!-- Shops -->
                    <div class="flex flex-col gap-1.5">
                        <label for="subdomain" class="text-sm font-semibold text-gray-800">{{__('Shops')}}</label>
                        <div class="relative">
                            <select
                                class="subdomain w-full appearance-none border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition bg-white pr-10 cursor-pointer"
                                id="subdomain" name="subdomain">
                                <option value="" selected disabled>{{__('Select a shop')}}</option>
                                @foreach($user->tenant_details ?? [] as $tenant)
                                    @continue($tenant->payment_log?->package?->type == \App\Enums\PricePlanTypEnums::LIFETIME)
                                    <option value="{{$tenant->id}}">{{optional($tenant->domain)->domain}}</option>
                                @endforeach
                                <option value="custom_domain__dd">{{__('Add new shop')}}</option>
                            </select>
                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <i class="ti tabler-chevron-down text-gray-400 text-base"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Add new shop -->
                    <div class="flex flex-col gap-1.5 custom_subdomain_wrapper">
                        <label for="custom-subdomain"
                            class="text-sm font-semibold text-gray-800">{{__('Add new shop')}}</label>
                        <input
                            class="custom_subdomain w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 placeholder-gray-400 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition"
                            id="custom-subdomain" type="text" autocomplete="off" value="{{old('subdomain')}}"
                            placeholder="{{__('Shop name')}}">
                        <div id="subdomain-wrap"></div>
                    </div>

                    <!-- Package -->
                    <div class="flex flex-col gap-1.5">
                        @php
                            $price_plan = \App\Models\PricePlan::where('status', \App\Enums\StatusEnums::PUBLISH)->get();
                        @endphp
                        <label for="package" class="text-sm font-semibold text-gray-800">{{__('Package')}}</label>
                        <div class="relative">
                            <select
                                class="package_id_selector w-full appearance-none border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition bg-white pr-10 cursor-pointer"
                                name="package" id="package">
                                <option value="" selected disabled>{{__('Select a package')}}</option>
                                @foreach($price_plan as $plan)
                                    @php
                                        $planTypeLabel = match ((int) $plan->type) {
                                            \App\Enums\PricePlanTypEnums::LIFETIME => __('Lifetime'),
                                            \App\Enums\PricePlanTypEnums::MONTHLY => __('Monthly'),
                                            \App\Enums\PricePlanTypEnums::YEARLY => __('Yearly'),
                                            default => $plan->validity . ' ' . __('Days'),
                                        };
                                    @endphp
                                    <option value="{{$plan->id}}">{{$plan->title}} -
                                        {{ amount_with_currency_symbol($plan->price) }}
                                        / {{ $planTypeLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <i class="ti tabler-chevron-down text-gray-400 text-base"></i>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mt-2">
                            <span class="coupon-result-text text-sm"></span>
                            <button class="have-coupon-btn text-sm font-medium text-teal-700 hover:text-teal-900 transition"
                                type="button">
                                {{__('Have Coupon?')}}
                            </button>
                        </div>

                        <div class="coupon-wrapper" style="display: none">
                            <div class="flex gap-2 mt-2" id="coupon-form">
                                <input type="text"
                                    class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 placeholder-gray-400 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition"
                                    name="coupon" placeholder="{{__('Coupon Code')}}">
                                <button
                                    class="px-4 py-3 rounded-xl text-sm font-semibold border border-teal-700 text-teal-700 hover:bg-teal-50 transition"
                                    type="button">{{__('Apply')}}</button>
                            </div>
                        </div>
                    </div>

                    <!-- Theme (hidden by default) -->
                    <div class="flex flex-col gap-1.5" style="display: none">
                        @php
                            $themes = getAllThemeSlug();
                        @endphp
                        <label for="custom-theme" class="text-sm font-semibold text-gray-800">{{__('Add Theme')}}</label>
                        <div class="relative">
                            <select
                                class="w-full appearance-none border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition bg-white pr-10 cursor-pointer capitalize"
                                name="theme_slug" id="custom-theme">
                                @foreach($themes as $theme)
                                    @php
                                        $custom_theme_name = get_static_option_central("${theme}_theme_name") ?? $theme;
                                    @endphp
                                    <option value="{{$theme}}" {{$theme === get_static_option('default_theme') ? 'selected' : ''}}>{{$custom_theme_name}}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <i class="ti tabler-chevron-down text-gray-400 text-base"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Gateway -->
                    <div>
                        {!! \App\Helpers\PaymentGatewayRenderHelper::renderPaymentGatewayForForm() !!}
                    </div>

                    <!-- Manual Transaction -->
                    <div class="hidden manual_transaction_id">
                        @php
                            $payment_gateways = \App\Models\PaymentGateway::where(['status' => \App\Enums\StatusEnums::PUBLISH, 'name' => 'manual_payment'])->first();
                        @endphp
                        @if(!empty($payment_gateways))
                            <p class="text-sm text-teal-700 bg-teal-50 border border-teal-200 rounded-xl px-4 py-3 mb-3">
                                {{json_decode($payment_gateways->credentials)->description ?? ''}}
                            </p>
                        @endif

                        <input type="text" name="trasaction_id"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 placeholder-gray-400 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition mb-3"
                            placeholder="{{__('Transaction ID')}}">

                        <input type="file" name="trasaction_attachment"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none focus:ring-2 focus:ring-teal-200 focus:border-teal-400 transition"
                            placeholder="{{__('Transaction Attachment')}}" accept="image/*">
                    </div>

                    <!-- Footer Buttons -->
                    <div class="flex items-center gap-3 pt-2">
                        <button type="button"
                            class="btn-close-modal px-6 py-3 rounded-xl text-sm font-semibold border border-gray-300 text-gray-700 hover:bg-gray-50 transition"
                            data-modal-target="#user_add_subscription">
                            {{__('Discard')}}
                        </button>
                        <button type="button" id="submit-btn"
                            class="px-6 py-3 rounded-xl text-sm font-semibold text-white bg-aside hover:opacity-90 transition">
                            {{__('Create')}}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="final_result" style="display:none!important" aria-hidden="true">
        <div class="fixed z-40 bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 pt-6 pb-4">
                <h2 class="text-lg font-bold text-gray-800">{{__('Confirm Details')}}</h2>
                <button
                    class="btn-close-modal w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition text-gray-500"
                    data-modal-target="#final_result">
                    <i class="ti tabler-x text-lg"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="px-6 pb-6">
                <div class="confirm-details text-center">
                    <div class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center mx-auto">
                        <i class="las la-check text-2xl text-teal-700"></i>
                    </div>
                    <h4 class="confirm-details--title text-xl font-bold text-gray-800 mt-3">{{__('New Purchase')}}</h4>

                    <div class="grid grid-cols-2 gap-4 mt-4 text-left">
                        <div class="flex flex-col gap-3">
                            <p class="confirm-details--para text-sm text-gray-600">
                                <span class="font-semibold text-gray-800 block">{{__('Shop Name:')}}</span>
                                <span class="shop_name">Null</span>
                            </p>
                            <p class="confirm-details--para text-sm text-gray-600">
                                <span class="font-semibold text-gray-800 block">{{__('Package Name:')}}</span>
                                <span class="package_name">Null</span>
                            </p>
                            <p class="confirm-details--para text-sm text-gray-600">
                                <span class="font-semibold text-gray-800 block">{{__('Theme:')}}</span>
                                <span class="theme"></span>
                            </p>
                        </div>

                        <div class="flex flex-col gap-3">
                            <p class="confirm-details--para text-sm text-gray-600">
                                <span class="font-semibold text-gray-800 block">{{__('Price:')}}</span>
                                <span class="price"></span>
                            </p>
                            <p class="confirm-details--para text-sm text-gray-600">
                                <span class="font-semibold text-gray-800 block">{{__('Validity:')}}</span>
                                <span class="validity"></span>
                            </p>
                            <p class="confirm-details--para text-sm text-gray-600">
                                <span class="font-semibold text-gray-800 block">{{__('Payment Gateway:')}}</span>
                                <span class="payment_gateway"></span>
                            </p>
                            <p class="confirm-details--para text-sm text-gray-600 hidden coupon-row">
                                <span class="font-semibold text-gray-800 block">{{__('Coupon:')}}</span>
                                <span class="coupon_used"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex items-center gap-3 pt-6">
                    <button type="button"
                        class="btn-close-modal px-6 py-3 rounded-xl text-sm font-semibold border border-gray-300 text-gray-700 hover:bg-gray-50 transition"
                        data-modal-target="#final_result">
                        {{__('Discard')}}
                    </button>
                    <button type="button" id="final-submit"
                        class="px-6 py-3 rounded-xl text-sm font-semibold text-white bg-aside hover:opacity-90 transition">
                        {{__('Submit')}}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @php

        $auth = auth()->guard('web')->user();
        $auth_id = $auth->id;
        $subdomain = request()->getHost();
        $PaymentLogs = PaymentLogs::where(['user_id' => $auth_id, 'tenant_id' => $subdomain])->latest()->first() ?? '';

    @endphp

    <!-- Action Popover -->
    <div id="action-popover"
        class="hidden fixed p-4 w-[180px] bg-white shadow-2xl rounded-2xl border border-gray-100 z-[9999]">
        <div class="flex flex-col items-center space-y-2">
            <a id="popover-visit-link" href="#" target="_blank"
                class="w-full bg-primary text-white flex items-center justify-center gap-2 text-xs px-3 py-2 rounded-lg font-medium hover:bg-[#0a3f45] transition-colors">
                <i class="ti tabler-external-link text-xs"></i>
                {{__('Visit Website')}}
            </a>
            <a id="popover-admin-link" href="#" target="_blank"
                class="w-full bg-teal-700 hover:bg-teal-800 text-white flex items-center justify-center gap-2 text-xs px-3 py-2 rounded-lg font-medium transition-colors">
                <i class="ti tabler-login text-xs"></i>
                {{__('Admin Login')}}
            </a>
        </div>
    </div>
@endsection

@section('scripts')
    @parent
    <script src="{{ asset('assets/new-landlord/js/chart.umd.min.js') }}"></script>
    <script>
        // Dynamic chart data passed from controller
        window.growthChartLabels = @json($growthLabels);
        window.growthChartData = @json($growthValues);

        (function () {
            function initGrowthChart() {
                var canvas = document.getElementById('growthChart');
                if (!canvas) {
                    console.warn('Growth chart canvas not found');
                    return;
                }

                if (typeof Chart === 'undefined') {
                    console.error('Chart.js library not loaded yet. Retrying...');
                    setTimeout(initGrowthChart, 500);
                    return;
                }

                var ctx = canvas.getContext('2d');
                var labels = window.growthChartLabels || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
                var data = window.growthChartData || [0, 0, 0, 0, 0, 0];

                // Ensure data array has content to prevent empty chart
                if (data.length === 0) data = [0, 0, 0, 0, 0, 0];

                var gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(12, 77, 84, 0.2)');
                gradient.addColorStop(1, 'rgba(12, 77, 84, 0.0)');

                // Destroy existing chart if it exists (for re-initialization)
                if (window.myGrowthChart instanceof Chart) {
                    window.myGrowthChart.destroy();
                }

                window.myGrowthChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Stores',
                            data: data,
                            borderColor: '#0C4D54',
                            backgroundColor: gradient,
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 2,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#0C4D54',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1f2937',
                                padding: 12,
                                borderColor: '#0C4D54',
                                borderWidth: 1,
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                displayColors: false,
                                callbacks: {
                                    label: function (context) {
                                        return 'Stores: ' + context.parsed.y.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                                ticks: { color: '#6b7280', font: { size: 12 } }
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: '#f3f4f6', drawTicks: false },
                                ticks: {
                                    color: '#6b7280',
                                    font: { size: 12 },
                                    padding: 10,
                                    precision: 0,
                                    callback: function (value) { return value.toLocaleString(); }
                                }
                            }
                        }
                    }
                });
            }

            // Execute when DOM is ready or immediately if it already is
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () {
                    setTimeout(initGrowthChart, 300);
                });
            } else {
                setTimeout(initGrowthChart, 300);
            }
        })();
    </script>
    {{-- Legacy modal JS removed — purchase flow handled by purchase-modal.blade.php --}}
    <script>
        // Dashboard sidebar toggle only
        (function () {

            // Legacy modal JS removed — purchase flow handled by #purchaseFlowModal

            // ---- placeholder to maintain structure ----
            // Sidebar toggle
            $('.close-bars, .body-overlay').on('click', function () {
                $('.dashboard-close, .dashboard-close-main, .body-overlay').removeClass('active');
            });
            $('.sidebar-icon').on('click', function () {
                $('.dashboard-close, .dashboard-close-main, .body-overlay').addClass('active');
            });

        })(); // end IIFE
    </script>
@endsection
