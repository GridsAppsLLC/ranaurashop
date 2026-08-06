@extends('tenant.admin.admin-master')

@section('title') {{__('Create Campaign')}} @endsection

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
</div>

@can('campaign-create')
<form action="{{ route('tenant.admin.campaign.new') }}" method="POST">
    @csrf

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
                            <p class="text-xs text-muted">{{__('Basic campaign details')}}</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Campaign Name')}} <span class="text-danger">*</span></label>
                        <input type="text" name="campaign_name" id="campaign_name" value="{{old('campaign_name')}}" placeholder="{{__('Enter campaign name')}}" class="lnd-input" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Subtitle')}} <span class="text-danger">*</span></label>
                        <input type="text" name="campaign_subtitle" id="campaign_subtitle" value="{{old('campaign_subtitle')}}" placeholder="{{__('Campaign subtitle')}}" class="lnd-input" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Campaign Image')}}</label>
                        <x-fields.tw-media-upload :name="'image'" :dimentions="'1920x1080'"/>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Status')}}</label>
                        <select name="status" id="status" class="lnd-input">
                            <option value="draft" {{old('status') == 'draft' ? 'selected' : ''}}>{{__('Draft')}}</option>
                            <option value="publish" {{old('status') == 'publish' ? 'selected' : ''}}>{{__('Publish')}}</option>
                        </select>
                    </div>

                    {{-- Dates --}}
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{__('Campaign Duration')}} <span class="text-danger">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <span class="block text-[10px] text-muted mb-1">{{__('Start')}}</span>
                                <input type="date" name="campaign_start_date" id="fixed_from_date" class="lnd-input flatpickr" placeholder="{{__('From Date')}}" required>
                            </div>
                            <div>
                                <span class="block text-[10px] text-muted mb-1">{{__('End')}}</span>
                                <input type="date" name="campaign_end_date" id="fixed_to_date" class="lnd-input flatpickr" placeholder="{{__('To Date')}}" required>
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
                        <i class="mdi mdi-plus-circle-outline text-base"></i> {{__('Create Campaign')}}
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
                @include("campaign::backend.add_new_campaign_product")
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

            // Remove product card
            $(document).on('click', '.cross-btn', function () {
                let container = $(this).closest('.cp-card');
                container.slideUp('slow');
                setTimeout(() => { container.remove(); }, 1000);
            });

            // Product selection: fill stock
            $(document).on('change', '.repeater_product_id', function () {
                let stock = $(this).find('option:checked').data('stock');
                $(this).closest('.cp-card').find('.available_num_of_units').val(stock);
            });

            // Product selection: fill price
            $(document).on('change', '.select_product select', function () {
                let selected_product_id = $(this).val();
                let container = $(this).closest('.cp-card');
                let campaign_price_field = container.find('.campaign_price');
                let data = $(this).find('option:checked').data();
                let product_price = data['sale_price'];

                container.find('.available_num_of_units').val(data['stock']);
                container.find('.original_price').val(product_price);

                if ($('#set_fixed_percentage').is(':checked')) {
                    let percentage = $('#fixed_percentage_amount').val().trim();
                    let price_after_percentage = product_price - (product_price / 100 * percentage);
                    campaign_price_field.val(price_after_percentage.toFixed(2));
                }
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
