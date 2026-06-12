<div class="max-w-11/12 mx-auto px-6 py-12">
    <div class="py-16 sm:py-24 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl tracking-tight text-neutral-900 dark:text-white sm:text-5xl">
                {!! __('all_posts.title') !!}
            </h1>
            <p class="mt-8 text-xl leading-9 text-neutral-600 dark:text-neutral-400 font-medium">
                {{ __('all_posts.subtitle') }}
            </p>
        </div>
    </div>

    <div class="flex flex-col gap-12">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
            {{-- categories filter --}}
            <menu>
                <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-4 text-center">
                    {{ __('all_posts.filter_category') }}
                </h3>
                <ul class="flex justify-center flex-wrap text-sm gap-3">
                    <li>
                        <button wire:click="$set('selectedCategory', null)"
                            class="cursor-pointer px-4 py-2 rounded-lg transition {{ is_null($selectedCategory) ? 'bg-[#FF0000] text-white' : 'text-neutral-600 dark:text-neutral-400 bg-neutral-100 dark:bg-neutral-800 hover:bg-neutral-200 dark:hover:bg-neutral-700' }}">
                            {{ __('all_posts.all_categories') }}
                        </button>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <button wire:click="$set('selectedCategory', {{ $category->id }})"
                                class="cursor-pointer px-4 py-2 rounded-lg transition {{ $selectedCategory == $category->id ? 'bg-[#FF0000] text-white' : 'text-neutral-600 dark:text-neutral-400 bg-neutral-100 dark:bg-neutral-800 hover:bg-neutral-200 dark:hover:bg-neutral-700' }}">
                                {{ $category->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </menu>

            {{-- tags filter --}}
            <menu>
                <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-4 text-center">
                    {{ __('all_posts.filter_tag') }}
                </h3>
                <ul class="flex justify-center flex-wrap text-xs gap-2">
                    <li>
                        <button wire:click="$set('selectedTag', null)"
                            class="cursor-pointer px-3 py-1.5 rounded-full border transition {{ is_null($selectedTag) ? 'border-[#FF0000] bg-[#FF0000] text-white' : 'border-neutral-200 dark:border-neutral-800 text-neutral-500 hover:border-[#FF0000]' }}">
                            #all
                        </button>
                    </li>
                    @foreach($tags as $tag)
                        <li>
                            <button wire:click="$set('selectedTag', {{ $tag->id }})"
                                class="cursor-pointer px-3 py-1.5 rounded-full border transition {{ $selectedTag == $tag->id ? 'border-[#FF0000] bg-[#FF0000] text-white' : 'border-neutral-200 dark:border-neutral-800 text-neutral-500 hover:border-[#FF0000]' }}">
                                #{{ $tag->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </menu>

            {{-- search form with spinner --}}
            <div class="flex flex-col items-center justify-center">
                <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-4">
                    {{ __('all_posts.search_title') }}
                </h3>
                <div class="relative w-full max-w-md group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        {{-- Search Icon (Hidden when loading) --}}
                        <svg wire:loading.remove wire:target="search" class="h-5 w-5 text-neutral-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        {{-- Spinner (Shown only when loading) --}}
                        <svg wire:loading wire:target="search" class="animate-spin h-5 w-5 text-[#FF0000]"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="{{ __('all_posts.search_placeholder') }}"
                        class="block w-full pl-10 pr-10 py-3 border-none bg-neutral-100 dark:bg-neutral-800 rounded-2xl text-neutral-900 dark:text-white placeholder-neutral-500 focus:ring-2 focus:ring-[#FF0000] transition-all shadow-inner">
                    @if($search)
                        <button wire:click="$set('search', '')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-neutral-400 hover:text-[#FF0000] transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Grid with Opacity Polish --}}
        <div class="flex-1 transition-opacity duration-300" wire:loading.class="opacity-50 pointer-events-none">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($posts as $post)
                    <x-post-card :post="$post" />
                @empty
                    <div class="col-span-full py-24 text-center">
                        <p class="text-neutral-500 font-mono italic">{{ __('all_posts.no_results') }}</p>
                        <button wire:click="clearFilters"
                            class="mt-4 text-[#FF0000] underline cursor-pointer hover:text-red-500 transition-colors">
                            {{ __('all_posts.clear_filters') }}
                        </button>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>