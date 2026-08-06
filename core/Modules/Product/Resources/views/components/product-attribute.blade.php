@php
    if(!isset($inventorydetails)){
        $inventorydetails = [];
    }
@endphp

<div class="variant_info_container">
    <h4 class="product-section-title">{{ __('Custom Inventory variant') }}</h4>

    <div class="flex items-start gap-3 p-4 rounded-xl bg-info-soft border border-main text-sm text-dark mb-4">
        <i class="mdi mdi-information-outline text-lg mt-0.5"></i>
        <div>
            {{ __('Inventory will be variant of this product.') }}<br>
            {{ __('All inventory stock count will be merged and replace to main stock of this product.') }}<br>
            {{ __('Stock count filed is required.') }}
        </div>
    </div>

    <div class="inventory_items_container">
        @forelse($inventorydetails as $key => $detail)
            <x-product::variant-info.repeater
                :detail="$detail"
                :is-first='false' :colors="$colors" :sizes="$sizes"
                :all-available-attributes="$allAttributes" :key="$key" />
        @empty
            <x-product::variant-info.repeater
                    :is-first="true" :colors="$colors" :sizes="$sizes"
                    :all-available-attributes="$allAttributes" />
        @endforelse
    </div>
</div>

{{-- Custom Specifications --}}
<div class="mt-8">
    <h4 class="product-section-title">
        <i class="mdi mdi-tag-multiple-outline mr-2"></i>{{ __('Custom Product Specifications') }}
        <span class="text-xs text-muted font-normal ml-1">({{ __('Optional') }})</span>
    </h4>

    <div class="custom_specifications_container">

        @php
            $specifications = collect();

            if (old('custom_spec_title')) {
                $specifications = collect(old('custom_spec_title'))->map(function ($title, $i) {
                    return [
                        'title' => $title,
                        'value' => old('custom_spec_value')[$i] ?? ''
                    ];
                });
            } elseif (isset($product) && $product->custom_specifications) {
                $specifications = $product->custom_specifications->map(function($spec) {
                    return [
                        'title' => $spec->title,
                        'value' => $spec->value,
                    ];
                });
            }
        @endphp

        @forelse($specifications as $index => $spec)
            <div class="custom_specification_item custom-spec-item"
                 data-id="{{ $index }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_2fr_auto] gap-4 items-end">
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{ __('Specification Title') }}</label>
                        <div class="flex items-center gap-2.5 bg-surface border border-main rounded-xl px-3.5 py-2 focus-within:border-primary transition">
                            <input type="text"
                                   name="custom_spec_title[]"
                                   class="flex-1 bg-transparent text-sm text-dark placeholder-subtle outline-none border-none focus:ring-0 p-0"
                                   value="{{ $spec['title'] ?? '' }}"
                                   placeholder="{{ __('e.g., Fabric Type, Care Instructions') }}"
                                   maxlength="100">
                        </div>
                        <p class="text-xs text-muted mt-1">{{ __('Max 100 characters') }}</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{ __('Specification Value') }}</label>
                        <div class="flex items-center gap-2.5 bg-surface border border-main rounded-xl px-3.5 py-2 focus-within:border-primary transition">
                            <input type="text"
                                   name="custom_spec_value[]"
                                   class="flex-1 bg-transparent text-sm text-dark placeholder-subtle outline-none border-none focus:ring-0 p-0"
                                   placeholder="{{ __('e.g., 65% Cotton, 33% Polyester, 2% Elastane') }}"
                                   value="{{ $spec['value'] ?? '' }}"
                                   maxlength="500">
                        </div>
                        <p class="text-xs text-muted mt-1">{{ __('Max 500 characters') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="variant-repeater-btn add add_custom_spec">
                            <i class="mdi mdi-plus"></i>
                        </button>
                        <button type="button" class="variant-repeater-btn remove remove_custom_spec" {{ $loop->first ? 'style=display:none;' : '' }}>
                            <i class="mdi mdi-trash-can-outline"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="custom_specification_item custom-spec-item"
                 data-id="0">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_2fr_auto] gap-4 items-end">
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{ __('Specification Title') }}</label>
                        <div class="flex items-center gap-2.5 bg-surface border border-main rounded-xl px-3.5 py-2 focus-within:border-primary transition">
                            <input type="text"
                                   name="custom_spec_title[]"
                                   class="flex-1 bg-transparent text-sm text-dark placeholder-subtle outline-none border-none focus:ring-0 p-0"
                                   placeholder="{{ __('e.g., Fabric Type, Care Instructions') }}"
                                   maxlength="100">
                        </div>
                        <p class="text-xs text-muted mt-1">{{ __('Max 100 characters') }}</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold tracking-widest text-muted uppercase mb-1.5">{{ __('Specification Value') }}</label>
                        <div class="flex items-center gap-2.5 bg-surface border border-main rounded-xl px-3.5 py-2 focus-within:border-primary transition">
                            <input type="text"
                                   name="custom_spec_value[]"
                                   class="flex-1 bg-transparent text-sm text-dark placeholder-subtle outline-none border-none focus:ring-0 p-0"
                                   placeholder="{{ __('e.g., 65% Cotton, 33% Polyester, 2% Elastane') }}"
                                   maxlength="500">
                        </div>
                        <p class="text-xs text-muted mt-1">{{ __('Max 500 characters') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="variant-repeater-btn add add_custom_spec">
                            <i class="mdi mdi-plus"></i>
                        </button>
                        <button type="button" class="variant-repeater-btn remove remove_custom_spec" style="display: none;">
                            <i class="mdi mdi-trash-can-outline"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="flex items-start gap-3 p-4 rounded-xl bg-info-soft border border-main text-sm text-dark mt-4">
        <i class="mdi mdi-lightbulb-on-outline text-lg mt-0.5"></i>
        <div>
            <strong>{{ __('Tip:') }}</strong>
            {{ __('Add custom specifications like fabric type, care instructions, origin, closure type, etc. These will be displayed on the product detail page.') }}
        </div>
    </div>
</div>

{{-- Navigation Buttons --}}
<div class="product-nav-buttons">
    <button type="button" class="prev-step inline-flex items-center gap-2 px-5 py-2 rounded-xl text-sm font-semibold text-dark bg-secondary border border-main hover:border-hover transition">
        <i class="mdi mdi-arrow-left"></i> {{ __('Previous') }}
    </button>
    <button type="button" class="next-step inline-flex items-center gap-2 px-5 py-2 rounded-xl text-sm font-semibold text-white bg-primary hover:opacity-90 transition">
        {{ __('Next') }} <i class="mdi mdi-arrow-right"></i>
    </button>
    <button type="submit" class="submit-form inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-success hover:opacity-90 transition" style="display: none;">
        <i class="mdi mdi-check"></i> {{ isset($product) ? __('Update Product') : __('Create Product') }}
    </button>
</div>
