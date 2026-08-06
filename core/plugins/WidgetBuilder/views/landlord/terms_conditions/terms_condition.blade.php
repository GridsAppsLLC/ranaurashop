<section class="py-16 lg:py-24 px-4">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        @if(!empty($noticeContent))
        <div class="border border-[#92E721] bg-[#F5FCEB] rounded-xl p-8">
            <h4 class="text-xl font-medium text-secondary leading-7">{{ $noticeTitle }}</h4>
            <p class="font-normal text-base text-quate mt-4">{{ $noticeContent }}</p>
        </div>
        @endif

        @if(!empty($sections))
        <div class="bg-[#F8FAFB] rounded-2xl shadow-sm p-4 lg:p-8 border border-borderCS mt-8 min-h-screen">
            <article class="space-y-8">
                @foreach($sections as $section)
                <section class="space-y-4">
                    @if(!empty($section['title']))
                    <h4 class="text-xl font-urbanist font-semibold text-secondary lg:text-3xl">{{ $section['title'] }}</h4>
                    @endif
                    @if(!empty($section['content']))
                    <div class="text-quate text-base leading-6 wrap-break-word terms-content">
                        {!! nl2br(e($section['content'])) !!}
                    </div>
                    @endif
                </section>
                @endforeach
            </article>
        </div>
        @endif

    </div>
</section>
