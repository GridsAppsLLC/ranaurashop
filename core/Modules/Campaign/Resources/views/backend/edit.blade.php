@extends('tenant.admin.admin-master')

@section('title') {{__('Update Campaign')}} @endsection

@section('style')
    <link rel="stylesheet" href="{{ global_asset('assets/common/css/flatpickr.min.css') }}">
@endsection

@section('content')

<x-error-msg-tw/>
<x-flash-msg-tw/>

{{-- Top Bar --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <a href="{{ route('tenant.admin.campaign.all') }}"
       class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:opacity-80 transition">
        <i class="mdi mdi-arrow-left text-base"></i> {{__('All Campaigns')}}
    </a>
    <a href="{{ route('frontend.products.campaign', $campaign->id) }}" target="_blank"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-secondary border border-main text-xs font-semibold text-dark hover:bg-primary-soft hover:text-primary transition">
        <i class="mdi mdi-eye-outline text-sm"></i> {{__('Preview Campaign')}}
    </a>
</div>

@can('campaign-edit')
<form action="{{ route('tenant.admin.campaign.update') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $campaign->id }}">

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

        {{-- ============ LEFT: Campaign Info ============ --}}
        <div class="xl:col-span-4">
            <div class="bg-surface rounded-xl shadow-main border border-main overflow-hidden sticky top-20">

                <div class="px-5 py-4 border-b border-main bg-secondary">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-primary-soft flex items-center justify-center flex-shrink-0">
                            <i class="mdi mdi-bullhorn-outline text-primary text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-dark font-urbanist">{{__('Campaign Info')}}</h3>
                            <p class="text-xs text-muted">{{__('Update campaign details')}}</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Campaign Name')}} <span class="text-danger">*</span></label>
                        <input type="text" name="campaign_name" id="campaign_name" value="{{ $campaign->title }}" placeholder="{{__('Enter campaign name')}}" class="lnd-input" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Subtitle')}} <span class="text-danger">*</span></label>
                        <input type="text" name="campaign_subtitle" id="campaign_subtitle" value="{{ html_entity_decode($campaign->subtitle) }}" placeholder="{{__('Campaign subtitle')}}" class="lnd-input" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Campaign Image')}}</label>
                        <x-fields.tw-media-upload :name="'image'" :id="$campaign?->campaignImage?->id" :dimentions="'1920x1080'"/>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Status')}}</label>
                        <select name="status" id="status" class="lnd-input">
                            <option value="draft" @if($campaign->status == 'draft') selected @endif>{{__('Draft')}}</option>
                            <option value="publish" @if($campaign->status == 'publish') selected @endif>{{__('Publish')}}</option>
                        </select>
                    </div>

                    {{-- Dates --}}
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Campaign Duration')}} <span class="text-danger">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <span class="block text-[10px] text-muted mb-1">{{__('Start')}}</span>
                                <input type="text" name="campaign_start_date" id="fixed_from_date" class="lnd-input flatpickr" placeholder="{{__('From Date')}}" value="{{ $campaign->start_date }}" required>
                            </div>
                            <div>
                                <span class="block text-[10px] text-muted mb-1">{{__('End')}}</span>
                                <input type="text" name="campaign_end_date" id="fixed_to_date" class="lnd-input flatpickr" placeholder="{{__('To Date')}}" value="{{ $campaign->end_date }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- Fixed Percentage Sync --}}
                    <div class="campaign-sync-box">
                        <label class="flex items-center gap-2.5 cursor-pointer mb-2">
                            <input type="checkbox" id="set_fixed_percentage"
                                   class="w-3.5 h-3.5 rounded border-gray-300 text-primary focus:ring-primary focus:ring-offset-0">
                            <span class="text-xs font-bold text-dark">{{__('Fixed Percentage Discount')}}</span>
                        </label>
                        <p class="text-[11px] text-muted mb-2">{{__('Set a percentage then click Sync to apply to all products')}}</p>
                        <div id="fixe_price_cut_container" class="hidden">
                            <div class="flex items-center gap-2">
                                <input type="number" id="fixed_percentage_amount" class="lnd-input flex-1" placeholder="{{__('e.g. 20')}}">
                                <button type="button" id="fixed_price_sync_all"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 transition whitespace-nowrap">
                                    <i class="mdi mdi-sync text-sm"></i> {{__('Sync')}}
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                        <i class="mdi mdi-content-save-outline text-base"></i> {{__('Update Campaign')}}
                    </button>
                </div>
            </div>
        </div>

        {{-- ============ RIGHT: Products ============ --}}
        <div class="xl:col-span-8">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-sm font-bold text-dark font-urbanist flex items-center gap-2">
                    <i class="mdi mdi-package-variant-closed text-primary text-base"></i>
                    {{__('Campaign Products')}}
                </h4>
                <button type="button" id="add_product_btn"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-secondary border border-main text-xs font-semibold text-dark hover:bg-primary-soft hover:text-primary hover:border-primary transition">
                    <i class="mdi mdi-plus text-sm"></i> {{__('Add Product')}}
                </button>
            </div>

            <div id="product_repeater_container">
                @if($campaign->products->count() == 0)
                    @php $remove_btn = true; @endphp
                    @include("campaign::backend.add_new_campaign_product")
                @endif

                @if($campaign->products)
                    @foreach ($campaign->products as $campaign_product)
                        @php
                            $sale_price = optional($campaign_product->product)->sale_price;
                            $sale_price = $sale_price != null ? $sale_price : 1;
                            $new_price = $campaign_product->campaign_price;
                            $percentage = round(100 - (($new_price / $sale_price) * 100), 1);
                        @endphp
                        <div class="cp-card bg-surface rounded-xl border border-main mb-4">
                            <div class="flex items-center justify-between px-4 py-2.5 bg-secondary border-b border-main rounded-t-xl">
                                <span class="text-xs font-bold text-dark flex items-center gap-1.5">
                                    <i class="mdi mdi-package-variant-closed text-primary text-sm"></i>
                                    {{ __('Product') }}
                                </span>
                                <div class="flex items-center gap-2">
                                    @if($percentage > 0)
                                        <span class="campaign-discount-badge product_percentage">-{{$percentage}}%</span>
                                    @else
                                        <span class="campaign-discount-badge product_percentage" style="display:none"></span>
                                    @endif
                                    <button type="button" class="delete-campaign w-6 h-6 rounded-md flex items-center justify-center text-muted hover:bg-danger-soft hover:text-danger transition">
                                        <i class="mdi mdi-close text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="p-4 space-y-3">
                                <div class="select_product">
                                    <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1">{{ __('Select Product') }}</label>
                                    <input type="hidden" name="campaign_product_id[]" class="campaign_product_id" value="{{ $campaign_product->id }}">
                                    <input type="hidden" name="product_id[]" class="product_id" value="{{ $campaign_product->product_id }}">
                                    <select class="lnd-input">
                                        @foreach ($all_products as $product)
                                            <option value="{{ $product->id }}"
                                                    data-price="{{ $product->price }}"
                                                    data-sale_price="{{ $product->sale_price }}"
                                                    data-stock="{{ optional($product->inventory)->stock_count ?? 0 }}"
                                                    @if($campaign_product->product_id == $product->id) selected @endif>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1">{{ __('Original Price') }}</label>
                                        <input type="number" class="lnd-input product_original_price" disabled value="{{ optional($campaign_product->product)->sale_price }}" step="0.01">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1">{{ __('Campaign Price') }} <span class="text-danger">*</span></label>
                                        <input type="number" name="campaign_price[]" class="lnd-input campaign_price" value="{{ $campaign_product->campaign_price }}" step="0.01">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1">{{ __('Stock') }}</label>
                                        <input type="number" class="lnd-input available_num_of_units" disabled value="{{ optional(optional($campaign_product->product)->inventory)->stock_count ?? 0 }}">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1">{{ __('Units for Sale') }} <span class="text-danger">*</span></label>
                                        <input type="number" name="units_for_sale[]" class="lnd-input units_for_sale" value="{{ $campaign_product->units_for_sale }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

    </div>
</form>
@endcan

<x-media-upload.tw-markup/>

@endsection

@section('scripts')
    <x-media-upload.tw-js/>
    <script src="{{ global_asset('assets/common/js/flatpickr.js') }}"></script>
    <script>
    (function ($) {
        $(document).ready(function () {
            flatpickr(".flatpickr", {
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
            });

            // Remove new product card
            $(document).on('click', '.cross-btn', function () {
                let container = $(this).closest('.cp-card');
                container.slideUp('slow');
                setTimeout(() => { container.remove(); }, 1000);
            });

            // Fixed percentage toggle
            $('#set_fixed_percentage').on('change', function () {
                if ($(this).is(':checked')) {
                    $('#fixe_price_cut_container').slideDown(300);
                } else {
                    $('#fixe_price_cut_container').slideUp(300);
                    setTimeout(function () { $('#fixed_percentage_amount').val(''); }, 300);
                }
            });

            // Sync price
            $('#fixed_price_sync_all').on('click', function () {
                let fixed_percentage = $('#fixed_percentage_amount').val().trim();
                if (!fixed_percentage.length) {
                    Swal.fire({ position: 'top-end', icon: 'warning', title: '{{ __("Set percentage first") }}', showConfirmButton: false, timer: 1500 });
                    return;
                }

                let all_prices = $('.product_original_price');
                for (let i = 0; i < all_prices.length; i++) {
                    let product_price = $(all_prices[i]).val().trim();
                    if (product_price) {
                        let price_after = (product_price - (product_price / 100 * fixed_percentage)).toFixed(2);
                        $(all_prices[i]).closest('.cp-card').find('.campaign_price').val(price_after);
                    }
                }
                toastr.success('{{ __("Prices synced successfully") }}');
            });

            // Discount percentage badge
            $(document).on('keyup', '.campaign_price', function () {
                let card = $(this).closest('.cp-card');
                let main_price = card.find('.product_original_price').val();
                let new_price = $(this).val();
                let badge = card.find('.product_percentage');

                if (main_price && new_price) {
                    let percentage = (100 - ((new_price / main_price) * 100)).toFixed(1);
                    badge.text('-' + percentage + '%').show();
                } else {
                    badge.hide();
                }
            });

            // Product selection: fill price & stock
            $(document).on('change', '.select_product select', function () {
                let selected_product_id = $(this).val();
                let container = $(this).closest('.cp-card');
                $(this).closest('.select_product').find('.product_id').val(selected_product_id);
                let data = $(this).find('option:checked').data();
                let product_price = data['sale_price'];

                container.find('.available_num_of_units').val(data['stock']);
                container.find('.product_original_price').val(product_price);

                if ($('#set_fixed_percentage').is(':checked')) {
                    let percentage = $('#fixed_percentage_amount').val().trim();
                    let price_after = product_price - (product_price / 100 * percentage);
                    container.find('.campaign_price').val(price_after.toFixed(2));
                }
            });

            // Delete existing campaign product
            $(document).on('click', '.delete-campaign', function () {
                let container = $(this).closest('.cp-card');

                Swal.fire({
                    title: "{{ __('Remove this product?') }}",
                    text: "{{ __('This product will be removed from the campaign') }}",
                    showCancelButton: true,
                    confirmButtonText: '{{ __("Remove") }}',
                    confirmButtonColor: '#dd3333',
                }).then((result) => {
                    if (result.isConfirmed) {
                        container.slideUp('slow');
                        setTimeout(() => { container.remove(); }, 600);
                    }
                });
            });

            // Add product
            $('#add_product_btn').on('click', function () {
                let container = $('#product_repeater_container');
                let newProduct = `@include("campaign::backend.add_new_campaign_product", ["remove_btn" => true])`;
                container.append(newProduct);
                let newEl = container.children().last();

                newEl.find('.campaign_price').val('');
                newEl.find('.units_for_sale').val('');
                newEl.hide().slideDown('slow');
            });
        });
    })(jQuery);
    </script>
@endsection
