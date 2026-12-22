<div class="col-xl-8 col-lg-7 mt-4">
    <div class="checkout-wrapper">
        @if(!Auth::guard('web')->check())
            @include(include_theme_path('shop.checkout.partials.sign_in'))
        @endif

        @php
            $readonly = $billing_info && empty($localCountryId) ? 'readonly' : '';
            $localFields = !empty($localCountryId) ? \App\Http\Requests\CheckoutFormRequest::localFields() : [];
        @endphp
        <div class="checkout-inner mt-4 mt-lg-5">
            <h4 class="checkout-inner-title fw-500"> {{__('Billing Details')}} </h4>
            <div class="checkout-inner-contents">
                <div class="checkout-form-wrapper mt-2">
                    <form action="{{route('tenant.shop.checkout')}}" method="POST" class="checkout-form" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="payment_gateway" value="{{get_static_option('site_default_payment_gateway')}}"
                               class="payment_gateway_passing_clicking_name">
                        <input type="hidden" name="manual_trasaction_id" class="form-control" value="">
                        <input type="hidden" class="shift_another_address" name="shift_another_address">
                        <input type="hidden" class="used_coupon" name="used_coupon">
                        <input type="hidden" class="cash_on_delivery" name="cash_on_delivery">
                        <input type="hidden" class="shipping-method" name="shipping_method">

                        <div class="checkout-form-flex">
                            <div class="single-input mt-4">
                                <label class="label-title mb-3"> {{__('Full Name')}}<x-fields.mandatory-indicator/> </label>
                                <input class="form--control" type="text" name="name" placeholder="{{__('Type Full Name')}}" value="@auth('web'){{$billing_info ? $billing_info->full_name:auth('web')->user()?->name}}@else{{old('name')}}@endauth" {{$readonly}}>
                            </div>
                        </div>
                        <div class="checkout-form-flex">
                            <div class="single-input mt-4">
                                <label class="label-title mb-3"> {{__('Mobile Number')}}<x-fields.mandatory-indicator/> </label>
                                <input class="form--control" type="tel" placeholder="{{__('Type Mobile Number')}}" name="phone" value="@auth('web'){{$billing_info ? $billing_info->phone : (!empty(auth('web')->user()?->mobile) ? auth('web')->user()?->mobile : old('phone'))}}@else{{old('phone')}}@endauth" {{$readonly}}>
                            </div>
                            <div class="single-input mt-4" @if(!empty($localCountryId)) data-local-email-mode="{{$localFields['email']}}" @endif>
                                <label class="label-title mb-3"> {{__('Email Address')}} <span class="local-email-required" @if(!empty($localCountryId) && $localFields['email'] !== 'required') style="display:none" @endif><x-fields.mandatory-indicator/></span> </label>
                                <input class="form--control" type="email" placeholder="{{__('Type Email')}}" name="email" value="@auth('web'){{$billing_info ? $billing_info->email : auth('web')->user()?->email}}@else{{old('email')}}@endauth" {{$readonly}}>
                            </div>

                            @if(empty($localCountryId) || $localFields['postal_code'] !== 'hidden')
                            <div class="single-input mt-4">
                                <label class="label-title mb-3"> {{__('ZIP / PIN Code')}} @if(empty($localCountryId) || $localFields['postal_code'] === 'required')<x-fields.mandatory-indicator/>@endif </label>
                                <input class="form--control" type="text" placeholder="{{__('ZIP / PIN Code')}}" name="postal_code" maxlength="6" @required(!empty($localCountryId) && $localFields['postal_code'] === 'required') value="@auth('web'){{$billing_info ? $billing_info->postal_code : auth('web')->user()?->postal_code}}@else{{old('postal_code')}}@endauth" {{$readonly}}>
                            </div>
                            @endif
                        </div>
                        <div class="checkout-form-flex">
                            @if(!empty($localCountryId))
                                <input type="hidden" name="country" value="{{$localCountryId}}">
                                @if($localFields['country'] === 'visible')
                                    <div class="single-input mt-4">
                                        <label class="label-title mb-3">{{__('Country')}}</label>
                                        <input class="form--control" type="text" value="{{$countries->firstWhere('id', $localCountryId)?->name}}" readonly>
                                    </div>
                                @endif
                                <div class="single-input mt-4">
                                    <label for="local-delivery-region" class="label-title mb-3">{{__('Delivery Region')}}<x-fields.mandatory-indicator/></label>
                                    <select required class="form--control" name="state" id="local-delivery-region">
                                        <option value="">{{__('Select delivery region')}}</option>
                                        @foreach($states->where('country_id', $localCountryId) as $region)
                                            <option value="{{$region->id}}" @selected((string)old('state', $billing_info?->state_id) === (string)$region->id)>{{$region->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if($localFields['local_city'] !== 'hidden')
                                    <div class="single-input mt-4">
                                        <label class="label-title mb-3" for="local-city">{{__('City/Town')}} @if($localFields['local_city'] === 'required')<x-fields.mandatory-indicator/>@endif</label>
                                        <input id="local-city" class="form--control" type="text" name="local_city" maxlength="191" value="{{old('local_city')}}" @required($localFields['local_city'] === 'required')>
                                    </div>
                                @endif
                            @else
                            <div class="single-input mt-4">
                                <label class="label-title mb-3"> {{__('Country')}}<x-fields.mandatory-indicator/> </label>
                                <select class="form--control billing_address_country" name="country" id="country">
                                    @if($billing_info == null)
                                        <option value="" selected disabled>{{__('Select a country')}}</option>
                                        @foreach($countries as $country)
                                            <option value="{{$country->id}}">{{$country->name}}</option>
                                        @endforeach
                                    @else
                                        <option {{$readonly}}>{{$billing_info?->country?->name}}</option>
                                    @endif
                                </select>
                            </div>
{{--                            <div class="single-input mt-4">--}}
{{--                                <label class="label-title mb-3"> {{__('State')}} </label>--}}
{{--                                <input type="text"--}}
{{--                                       class="form--control billing_address_state stateField"--}}
{{--                                       name="state"--}}
{{--                                       id="state"--}}
{{--                                       value="@auth('web'){{$billing_info ? $billing_info->state : (!empty(auth('web')->user()?->state) ? auth('web')->user()?->state : old('state'))}}@else{{old('state')}}@endauth" {{$readonly}}"--}}
{{--                                {{ $readonly }}>--}}
{{--                            </div>--}}
{{--                            <div class="single-input mt-4">--}}
{{--                                <label class="label-title mb-3"> {{__('City/Town')}} </label>--}}
{{--                                <input type="text"--}}
{{--                                       class="form--control billing_address_city cityField"--}}
{{--                                       name="city"--}}
{{--                                       id="city"--}}
{{--                                       value="@auth('web'){{$billing_info ? $billing_info->city : (!empty(auth('web')->user()?->city) ? auth('web')->user()?->city : old('city'))}}@else{{old('city')}}@endauth"--}}
{{--                                    {{$readonly}}>--}}
{{--                            </div>--}}
                            @include(('themes.components.state-city-input'))
                            @endif

                        </div>
                        <div class="checkout-form-flex">
                            <div class="single-input mt-4">
                                <label class="label-title mb-3"> {{__('Address')}}<x-fields.mandatory-indicator/> </label>
                                <textarea class="form--control form--message" name="address" placeholder="{{!empty($localCountryId) ? __('City, street and detailed address') : __('Type Address')}}" {{$readonly}}>@auth('web'){{$billing_info ? $billing_info->address : (!empty(auth('web')->user()?->address) ? auth('web')->user()?->address : old('address'))}}@else{{old('address')}}@endauth</textarea>
                            </div>
                        </div>

                        @if(!Auth::guard('web')->check() && (empty($localCountryId) || $localFields['create_account'] !== 'hidden'))
                            <div class="create-account-wrapper mt-4 mt-lg-5">
                                <a href="javascript:void(0)" class="create-accounts click-open-form2 fw-500 color-heading"> {{__('Create An Accounts')}} </a>
                                <input type="hidden" class="create_accounts_input" name="create_accounts_input">

                                <div class="checkout-form-open">
                                    <div class="checkout-form-flex">
                                        <div class="single-input">
                                            <label class="label-title mb-3"> {{__('Username')}} </label>
                                            <input class="form--control" type="text" name="create_username" placeholder="{{__('Type a unique username')}}">
                                        </div>
                                    </div>

                                    <div class="checkout-form-flex">
                                        <div class="single-input mt-4">
                                            <label class="label-title mb-3"> {{__('Password')}} </label>
                                            <input class="form--control" type="password" name="create_password" placeholder="{{__('Type a strong password')}}">
                                        </div>

                                        <div class="single-input mt-4">
                                            <label class="label-title mb-3"> {{__('Confirm Password')}} </label>
                                            <input class="form--control" type="password" name="create_password_confirmation" placeholder="{{__('Confirm your password')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($billing_info != null && empty($localCountryId))
                            @include(include_theme_path('shop.checkout.partials.shift_another_address'))
                        @endif

                        @if(empty($localCountryId) || $localFields['message'] !== 'hidden')
                        <div class="checkout-form-flex">
                            <div class="single-input mt-4">
                                <label class="label-title mb-3"> {{__('Order Notes')}} @if(!empty($localCountryId) && $localFields['message'] === 'required')<x-fields.mandatory-indicator/>@endif </label>
                                <textarea class="form--control form--message" name="message" placeholder="{{__('Type Messages')}}" @required(!empty($localCountryId) && $localFields['message'] === 'required')>{{old('message')}}</textarea>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
