<div class="relative py-24 transition-colors duration-300 sm:py-48 bg-neutral-50/30 dark:bg-black/30 backdrop-blur-2xl rounded-3xl mb-32 sm:mb-0 bg-no-repeat bg-contain bg-center"
    style="background-image: url('{{ asset('img/hero-bg.png') }}');">

    {{-- <img class="w-full h-full absolute top-0 left-0" src="{{ asset('img/hero-bg.png') }}" loading="lazy" alt="">
    --}}
    <div class="mx-auto max-w-11/12 px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-y-16 lg:grid-cols-1 lg:items-center lg:gap-x-16">

            <div class="text-center">
                <div
                    class="inline-flex items-center space-x-2 rounded-full bg-[#FF0000]/5 px-3 py-1 text-sm font-medium leading-6 text-[#FF0000] ring-1 ring-inset ring-[#FF0000]/10 dark:bg-[#FF0000]/10 dark:text-red-500">
                    <span
                        class="rounded-full bg-[#FF0000] px-2 py-0.5 text-xs font-semibold text-white">{{ __('hero.live') }}</span>
                    <span class="font-mono tracking-tight">{{ __('hero.version') }}</span>
                </div>

                <h1 class="mt-6 text-4xl tracking-tight text-neutral-900 dark:text-white sm:text-6xl">
                    {{ __('Build with Logic.') }} <br class="hidden sm:block">
                    <span class="text-[#FF0000]">{{ __('hero.tagline_2') }}</span>
                </h1>

                <p class="mt-6 sm:text-lg sm:leading-8 text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
                    {!! __('hero.description') !!}
                </p>

                <div class="mt-10 flex items-center justify-center flex-wrap gap-6">
                    <a href="#posts"
                        class="rounded-md bg-[#FF0000] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-[#FF0000]/50 hover:bg-red-600 hover:scale-105 transition-all focus-visible:outline-2 focus-visible:outline-[#FF0000]">
                        {{ __('hero.cta_primary') }}
                    </a>
                    <a href="{{ route('about') }}"
                        class="text-sm font-bold leading-6 text-neutral-900 dark:text-neutral-300 hover:text-[#FF0000] dark:hover:text-red-500 transition-colors flex items-center group">
                        {{ __('hero.cta_secondary') }} <span
                            class="{{ app()->getLocale() === 'ar' ? 'mr-2' : 'ml-2' }} transition-transform {{ app()->getLocale() === 'ar' ? 'group-hover:-translate-x-1' : 'group-hover:translate-x-1' }}"
                            aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
                    </a>
                </div>
            </div>

            {{-- <div class="relative group">
                <div
                    class="absolute -inset-1 rounded-2xl bg-linear-to-r from-[#FF0000] to-black opacity-20 blur transition duration-1000 group-hover:opacity-40 group-hover:duration-200 dark:opacity-30">
                </div>

                <div class="relative rounded-2xl bg-neutral-900 p-2 shadow-2xl">
                    <div class="flex items-center space-x-2 border-b border-neutral-800 px-4 py-3">
                        <div class="flex space-x-1">
                            <div class="h-3 w-3 rounded-full bg-[#FF0000]/80"></div>
                            <div class="h-3 w-3 rounded-full bg-yellow-600/80"></div>
                            <div class="h-3 w-3 rounded-full bg-green-600/80"></div>
                        </div>
                        <div class="text-sm text-neutral-600 font-mono pl-4 uppercase tracking-widest">{{
                            __('hero.terminal_label') }}</div>
                    </div>

                    <div class="p-6">
                        <pre
                            class="text-sm font-mono text-red-300"><code><span class="text-neutral-600">$</span> php artisan dhad:make Blog</code></pre>

                        <div class="mt-4 space-y-4">
                            <div class="h-2 w-3/4 rounded bg-neutral-800/50"></div>
                            <div class="h-2 w-1/2 rounded bg-neutral-800/50"></div>
                            <div class="h-2 w-5/6 rounded bg-neutral-800/50"></div>
                        </div>

                        <div class="mt-8 flex items-center space-x-4">
                            <div
                                class="h-10 w-10 rounded-full bg-[#FF0000]/10 flex items-center justify-center ring-1 ring-[#FF0000]/20">
                                <svg class="h-5 w-5 text-[#FF0000]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-[10px] font-bold text-red-400 uppercase tracking-widest">{{
                                    __('hero.trending') }}</div>
                                <div class="text-sm text-neutral-300 font-medium">{{ __('hero.brand_name') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>

    <x-hero-ide />
</div>

<div id="posts" class="max-w-11/12 mx-auto px-6 mb-12">
</div>
