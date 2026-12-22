@extends(route_prefix().'admin.admin-master')
@section('title') {{__('Order Settings')}} @endsection

@section('content')

<x-landlord-flash-msg/>
<x-landlord-error-msg/>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-9">
        <div class="bg-surface rounded-xl shadow-main border border-main overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-main flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-primary-soft flex items-center justify-center flex-shrink-0">
                    <i class="mdi mdi-cog-outline text-primary text-base"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-dark font-urbanist">{{__('Order Settings')}}</h3>
                    <p class="text-xs text-muted">{{__('Configure order notification settings')}}</p>
                </div>
            </div>

            <div class="p-4 sm:p-6">
                <form action="{{route(route_prefix().'admin.product.order.settings')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-2">{{__('Order Receiving Email')}}</label>
                            <div class="flex items-center gap-2.5 bg-secondary border border-main rounded-xl px-4 py-2.5 focus-within:border-primary transition">
                                <i class="mdi mdi-email-outline text-lg text-primary"></i>
                                <input type="email" name="receiving_email"
                                       value="{{get_static_option('order_receiving_email') ?? ''}}"
                                       placeholder="admin@gmail.com"
                                       class="flex-1 bg-transparent text-sm text-dark placeholder-subtle outline-none border-none focus:ring-0 p-0">
                            </div>
                            <p class="text-[11px] text-muted mt-1.5">{{__('Email address where the admin will receive order notification emails')}}</p>
                        </div>

                        @if(tenant()?->theme_slug === 'casual' && !(moduleExists('ShippingPlugin') && isPluginActive('ShippingPlugin')))
                            <div>
                                <label for="local_checkout_country_id" class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-2">{{__('Local Checkout Country')}}</label>
                                <select id="local_checkout_country_id" name="local_checkout_country_id" class="w-full bg-secondary border border-main rounded-xl px-4 py-2.5 text-sm text-dark">
                                    <option value="">{{__('International checkout (default)')}}</option>
                                    @foreach(\Modules\CountryManage\Entities\Country::where('status', 'publish')->orderBy('name')->get() as $country)
                                        <option value="{{$country->id}}" @selected((string)old('local_checkout_country_id', get_static_option('local_checkout_country_id')) === (string)$country->id)>{{$country->name}}</option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-muted mt-1.5">{{__('Local checkout allows guest orders and replaces country, city and ZIP fields with delivery region and detailed address. Configure active shipping methods for every published delivery region first.')}}</p>
                            </div>
                            @php
                                $checkoutFields = \App\Http\Requests\CheckoutFormRequest::localFields();
                                $fieldDefinitions = \App\Http\Requests\CheckoutFormRequest::localFieldDefinitions();
                                $fieldLabels = ['email' => __('Email Address'), 'country' => __('Country (fixed delivery country)'), 'local_city' => __('City/Town (additional address text)'), 'postal_code' => __('ZIP / PIN Code'), 'message' => __('Order Notes'), 'create_account' => __('Create account during checkout')];
                                $modeLabels = ['hidden' => __('Hidden'), 'visible' => __('Visible'), 'optional' => __('Optional'), 'required' => __('Required')];
                            @endphp
                            <section class="border border-main rounded-xl p-4 space-y-3">
                                <h3 class="font-semibold text-dark">{{__('Checkout Fields Settings')}}</h3>
                                <p class="text-xs text-muted">{{__('These settings apply when a local checkout country is selected. Name, phone, delivery region and detailed address are required. Email can be optional or hidden for cash/manual orders, but is required for online payment and account creation.')}}</p>
                                @foreach([__('Full Name'), __('Mobile Number'), __('Delivery Region'), __('Address')] as $label)
                                    <div class="flex items-center justify-between gap-3 border-b border-main py-2">
                                        <span class="text-sm text-dark">{{$label}}</span>
                                        <span class="text-xs font-semibold text-muted">{{__('Required')}}</span>
                                    </div>
                                @endforeach
                                @foreach($fieldDefinitions as $field => $allowed)
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 items-center">
                                        <label for="checkout_field_{{$field}}" class="text-sm text-dark">{{$fieldLabels[$field]}}</label>
                                        <select id="checkout_field_{{$field}}" name="local_checkout_fields[{{$field}}]" class="w-full bg-secondary border border-main rounded-xl px-3 py-2 text-sm text-dark">
                                            @foreach($allowed as $mode)
                                                <option value="{{$mode}}" @selected(old('local_checkout_fields.'.$field, $checkoutFields[$field]) === $mode)>{{$modeLabels[$mode]}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endforeach
                            </section>
                        @endif

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                            <i class="mdi mdi-content-save-outline text-base"></i> {{__('Update')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
