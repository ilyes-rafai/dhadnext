<div class="max-w-11/12 mx-auto px-6 py-12">
    <div class="relative isolate">
        <div class="absolute -top-24 -left-12 -z-10 h-64 w-64 rounded-full bg-red-600/5 blur-3xl"></div>

        <div class="max-w-3xl pt-16 sm:pt-24">
            <h1 class="text-4xl tracking-tight text-neutral-900 dark:text-white sm:text-5xl">
                {!! __('about.title') !!}
            </h1>
            <p class="mt-8 text-xl leading-9 text-neutral-600 dark:text-neutral-400 font-medium">
                {{ __('about.subtitle') }}
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-12 sm:grid-cols-2 lg:gap-16">
            <div>
                <h3
                    class="flex items-center gap-x-3 text-lg font-bold leading-7 text-neutral-900 dark:text-white uppercase tracking-widest">
                    <span class="text-red-600">01.</span> {{ __('about.beyond_tutorials') }}
                </h3>
                <p class="mt-4 text-base leading-8 text-neutral-600 dark:text-neutral-400">
                    {!! __('about.p1', ['ecosystem' => '<a href="https://dhadhackers.com" target="_blank" class="text-red-600 font-bold hover:underline">' . __('about.dhadhackers') . '</a>']) !!}
                </p>
            </div>

            <div>
                <h3
                    class="flex items-center gap-x-3 text-lg font-bold leading-7 text-neutral-900 dark:text-white uppercase tracking-widest">
                    <span class="text-red-600">02.</span> {{ __('about.architecting_resilience') }}
                </h3>
                <p class="mt-4 text-base leading-8 text-neutral-600 dark:text-neutral-400">
                    {{ __('about.p2') }}
                </p>
            </div>

            <div>
                <h3
                    class="flex items-center gap-x-3 text-lg font-bold leading-7 text-neutral-900 dark:text-white uppercase tracking-widest">
                    <span class="text-red-600">03.</span> {{ __('about.digital_laboratory') }}
                </h3>
                <p class="mt-4 text-base leading-8 text-neutral-600 dark:text-neutral-400">
                    {{ __('about.p3') }}
                </p>
            </div>

            <div class="rounded-2xl border border-red-600/10 bg-red-600/5 p-8 dark:bg-red-600/2">
                <h3 class="text-lg font-bold leading-7 text-red-600 uppercase tracking-widest">
                    {{ __('about.goal_title') }}
                </h3>
                <p class="mt-4 text-base leading-7 text-neutral-600 dark:text-neutral-400 italic">
                    {{ __('about.goal_quote') }}
                </p>
            </div>
        </div>
    </div>
</div>