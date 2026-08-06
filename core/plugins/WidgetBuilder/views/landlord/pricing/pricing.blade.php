<!-- pricing -->
<section class="py-20 lg:py-36">
    <div class="container mx-auto px-8">
        <div class="max-w-2xl mx-auto text-center">
            <span class="rounded-lg py-1 px-3 border-2 bg-subTitle text-base-200 border-borderCS">
                {{ $badgeText }}
            </span>
            <h3 class="font-urbanist font-semibold text-secondary text-2xl sm:text-3xl md:text-4xl lg:text-5xl mt-4 lg:mt-6 leading-7 lg:leading-[3.25rem]">
                {{ $title }}
            </h3>
        </div>

        @if(count($availableTypes) > 1)
            <div class="max-w-xl mx-auto flex flex-wrap items-end justify-center gap-6 mt-2 min-h-[40px] relative">
                @foreach($availableTypes as $index => $type)
                    <div class="flex items-center gap-2">
                        <label class="relative flex items-center cursor-pointer">
                            <input type="radio" name="payment" value="{{ $type['key'] }}"
                                   {{ $index === 0 ? 'checked' : '' }}
                                   class="sr-only peer pricing-type-radio">
                            <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center
                                  peer-checked:border-[#92E721] peer-checked:bg-[#92E721] transition-all">
                                <div class="w-2.5 h-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <span class="ml-2 font-medium text-secondary select-none">{{ $type['label'] }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
        @endif

        @foreach($plansByType as $type => $plans)
            <div class="pricing-group grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-[4.375rem]"
                 data-type="{{ $type }}"
                 style="{{ $loop->first || count($availableTypes) <= 1 ? '' : 'display:none;' }}">
                @foreach($plans as $plan)
                    <div class="flex flex-col h-full group transition-all duration-300 ease-in-out lg:hover:bg-primary lg:hover:shadow-xl relative bg-white border rounded-xl p-8 md:p-6 overflow-hidden">

                        <!-- Decorative Dots Image -->
                        @if(!empty($decorativeImage))
                            <img src="{{ $decorativeImage }}" alt="decorative dots"
                                 class="absolute z-10 top-0 right-0 w-32 h-32 md:w-56 md:h-60 [transform:rotateY(180deg)] opacity-60 pointer-events-none">
                        @endif

                        <!-- Card Header -->
                        <div class="relative z-20 mb-7">
                            @if($plan['is_popular'])
                                <div class="flex items-center justify-between flex-wrap">
                                    <h2 class="font-urbanist text-2xl md:text-[1.75rem] font-bold text-secondary mb-1 tracking-tight group-hover:lg:text-white">
                                        {{ $plan['plan_name'] }}
                                    </h2>
                                    <span class="py-1 px-4 main-color-two text-black rounded-lg">{{ $plan['popular_text'] }}</span>
                                </div>
                            @else
                                <h2 class="font-urbanist text-2xl md:text-[1.75rem] font-bold text-secondary mb-1 tracking-tight group-hover:lg:text-white">
                                    {{ $plan['plan_name'] }}
                                </h2>
                            @endif
                            <p class="text-xl font-normal text-sub2Title group-hover:lg:text-base-100">{{ $plan['subtitle'] }}</p>
                        </div>

                        <!-- Price Section -->
                        <div class="mb-8 min-h-[72px] flex items-center">
                            @if(!empty($plan['price']))
                                <div class="flex items-baseline">
                        <span class="text-4xl md:text-5xl font-urbanist font-bold text-secondary group-hover:lg:text-white">
                            {{ $plan['price'] }}
                        </span>
                                    <span class="text-base text-quate ml-1 group-hover:lg:text-base-100">
                            {{ $plan['period'] }}
                        </span>
                                </div>
                            @endif
                        </div>

                        <!-- Divider -->
                        <hr class="border-t border-gray-200 mb-8 group-hover:lg:border-white/20">

                        <!-- Features List -->
                        @if(!empty($plan['features']))
                            <ul class="space-y-4 mb-8">
                                @foreach($plan['features'] as $feature)
                                    <li class="flex items-center text-quate group-hover:lg:text-white">
                                        <i class="icon-base ti tabler-check w-5 h-5 text-quate mr-3 flex-shrink-0 group-hover:lg:text-base-100"
                                           aria-hidden="true"></i>
                                        <span class="text-xl">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <!-- CTA Button -->
{{--                        <div class="w-full flex justify-center gap-2 mt-auto">--}}
{{--                            <a href="{{ $plan['btn_url'] }}"--}}
{{--                               class="flex-1 max-w-full py-2.5 px-6 border--}}
{{--                               border-quate text-secondary font-medium text-base--}}
{{--                               rounded-lg text-center transition-all duration-300 ease-in-out--}}
{{--                               hover:lg:bg-primary hover:lg:border-primary--}}
{{--                               hover:lg:text-white group-hover:lg:bg-white group-hover:lg:text-secondary--}}
{{--                               group-hover:lg:border-white">--}}
{{--                                {{ $plan['btn_text'] }}--}}
{{--                            </a>--}}
{{--                        </div>--}}
                        <div class="group w-full flex justify-center gap-2 mt-auto">
                            <a href="{{ $plan['btn_url'] }}"
                               class="flex-1 max-w-full py-2.5 px-6 border
       border-quate text-secondary font-medium text-base
       rounded-lg text-center transition-all duration-300 ease-in-out
       hover:lg:bg-primary hover:lg:border-primary hover:lg:text-white
       group-hover:lg:bg-white group-hover:lg:text-secondary
       group-hover:lg:border-white">
                                {{ $plan['btn_text'] }}
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.pricing-type-radio');
        const groups = document.querySelectorAll('.pricing-group');

        radios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                const selectedType = this.value;
                groups.forEach(function (group) {
                    group.style.display = group.dataset.type === selectedType ? '' : 'none';
                });
            });
        });
    });
</script>
