<section>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h3 class="font-urbanist font-semibold text-secondary text-2xl sm:text-3xl md:text-4xl lg:text-5xl mt-4 lg:mt-6 leading-7 lg:leading-[3.25rem] mb-4">
                {{ $title }}
            </h3>
            <span class="font-normal text-quate select-none">{{ $subtitle }}</span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden my-14">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-sm">

                    <!-- Header -->
                    <thead>
                    <tr style="background-color: {{ $headerBg }};" class="text-white">
                        <th class="py-5 px-6 text-left font-semibold text-base tracking-wide">
                            Features
                        </th>
                        @foreach($planNames as $name)
                        <th class="py-5 px-6 font-semibold text-base tracking-wide">
                            {{ $name }}
                        </th>
                        @endforeach
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                    @foreach($featureRows as $index => $row)
                    <tr class="{{ $index % 2 === 0 ? 'bg-gray-50 hover:bg-gray-50/70' : 'hover:bg-gray-50/40' }} transition-colors">
                        <td class="py-4 px-6 font-medium text-gray-800">{{ $row['name'] }}</td>
                        @foreach($row['values'] as $value)
                        <td class="py-4 px-6 text-center">
                            @if($row['type'] === 'check')
                                @if($value === '✓')
                                    <span class="text-2xl text-blue-600">✓</span>
                                @elseif($value === '✕')
                                    <span class="text-xl text-gray-400">✕</span>
                                @else
                                    <span class="text-sm text-gray-900">{{ $value }}</span>
                                @endif
                            @else
                                <span class="text-gray-900 font-medium">{{ $value }}</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
