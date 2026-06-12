<section class="relative isolate overflow-hidden px-4 py-12">
    <div class="mx-auto max-w-2xl lg:max-w-xl">
        <figure>
            <blockquote class="text-center leading-8 text-neutral-900 dark:text-white sm:leading-9">
                <q class="text-balance">
                    {{ __('word.quote') }}
                </q>
            </blockquote>

            <figcaption class="mt-10">
                <div class="flex flex-col items-center justify-center gap-y-4">
                    <div class="relative">
                        <div
                            class="absolute -inset-1 rounded-full bg-linear-to-tr from-red-600 to-black opacity-30 blur">
                        </div>
                        <img class="relative h-20 w-20 rounded-full bg-neutral-800 object-cover ring-2 ring-white dark:ring-neutral-900 shadow-xl"
                            src="{{ asset('brand/ilyes-rafai.jpeg') }}" alt="Ilyes Rafai">
                    </div>

                    <div class="text-center">
                        <div class="text-base font-bold text-neutral-900 dark:text-white">Ilyes Rafai</div>
                        <div
                            class="mt-1 flex items-center justify-center gap-x-2 text-sm font-mono text-neutral-500 dark:text-neutral-400">
                            <span>{{ __('word.mentor') }}</span>
                            <span class="h-1 w-1 rounded-full bg-neutral-500"></span>
                            <span class="text-red-600 font-bold tracking-tighter">{{ __('word.co_founder') }}</span>
                        </div>
                    </div>
                </div>
            </figcaption>
        </figure>
    </div>
</section>