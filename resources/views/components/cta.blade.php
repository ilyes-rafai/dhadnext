<section
    class="relative py-16 overflow-hidden transition-colors duration-300 bg-neutral-50 dark:bg-neutral-900 rounded-3xl mx-4 my-12 shadow-xl dark:shadow-2xl border border-neutral-200 dark:border-transparent">
    <div
        class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-[#FF0000]/5 dark:bg-[#FF0000]/10 rounded-full blur-3xl">
    </div>
    <div
        class="absolute bottom-0 left-0 -mb-20 -ml-20 w-64 h-64 bg-[#FF0000]/5 dark:bg-[#FF0000]/10 rounded-full blur-3xl">
    </div>

    <div class="relative max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-5xl text-neutral-900 dark:text-white mb-6 tracking-tight">
            {!! __('cta.heading') !!}
        </h2>

        <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto mb-10">
            {!! __('cta.paragraph') !!}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="https://dhadhackers.com" target="_blank"
                class="rounded-md bg-[#FF0000] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-[#FF0000]/50 hover:bg-red-700 hover:scale-105 transition-all focus-visible:outline-2 focus-visible:outline-[#FF0000]">
                {{ __('cta.explore_academy') }}
            </a>

            <a href="{{ route('about') }}"
                class="text-sm font-bold leading-6 text-neutral-900 dark:text-neutral-300 hover:text-[#FF0000] dark:hover:text-[#FF0000] transition-colors flex items-center group">
                {{ __('cta.learn_methodology') }} <span
                    class="{{ app()->getLocale() === 'ar' ? 'mr-2' : 'ml-2' }} transition-transform {{ app()->getLocale() === 'ar' ? 'group-hover:-translate-x-1' : 'group-hover:translate-x-1' }}"
                    aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
            </a>
        </div>

        <div
            class="mt-12 pt-8 border-t border-neutral-200 dark:border-white/5 flex flex-wrap justify-center gap-8 text-neutral-400 dark:text-neutral-500 text-sm font-mono uppercase tracking-widest">
            <div class="flex items-center gap-2">
                <span class="text-[#FF0000] font-bold">01</span> {{ __('cta.feature_1') }}
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[#FF0000] font-bold">02</span> {{ __('cta.feature_2') }}
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[#FF0000] font-bold">03</span> {{ __('cta.feature_3') }}
            </div>
        </div>
    </div>
</section>