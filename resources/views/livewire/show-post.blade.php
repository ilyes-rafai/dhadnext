<div>
    <div class="py-12 sm:py-24">
        <article class="mx-auto max-w-6xl px-6 lg:px-8">

            <header class="text-center mb-12">
                <div class="flex items-center justify-center gap-4 mb-6">
                    <span
                        class="rounded-full bg-[#ff0000]/10 dark:bg-[#ff0000]/20 text-[#FF0000] px-3 py-1 text-sm font-semibold">
                        {{ $post->category->name }}
                    </span>
                    <time class="text-sm text-neutral-500">{{ $post->published_at->format('M d, Y') }}</time>
                </div>

                <h1 class="text-4xl tracking-tight text-neutral-900 dark:text-white sm:text-6xl text-balance">
                    {{ $post->title }}
                </h1>

                <div class="flex flex-wrap justify-center gap-2 mt-8">
                    @foreach($post->tags as $tag)
                        <a wire:navigate href="{{ route('posts.index', ['tag' => $tag->slug]) }}"
                            class="text-md font-mono text-neutral-500 hover:text-red-600 dark:text-neutral-400 dark:hover:text-red-400 transition-colors">
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            </header>

            @if($post->thumbnail)
                <div class="mb-16 overflow-hidden rounded-3xl shadow-2xl w-full sm:w-xl block mx-auto">
                    <img src="{{ asset('img/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                        class="aspect-video w-full object-cover">
                </div>
            @endif

            {{-- <div
                class="fi-prose dark:prose-invert prose-red mx-auto lg:prose-lg text-neutral-800 dark:text-neutral-300">
                {!! $post->content['html'] ?? $post->content !!}
            </div> --}}

            <div
                class="fi-prose dark:prose-invert prose-red mx-auto lg:prose-lg text-neutral-800 dark:text-neutral-300">
                {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($post->content)->toHtml() !!}
            </div>

            <livewire:post-comments :post="$post" />

            <footer class="mt-16 border-t border-neutral-200 pt-10 dark:border-neutral-800">
                <div class="flex items-center justify-between">
                    <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-red-600 hover:text-red-500">
                        {{ __('Retour aux articles') }} <span
                            class="{{ app()->getLocale() === 'ar' ? 'mr-2' : 'ml-2' }} transition-transform {{ app()->getLocale() === 'ar' ? 'group-hover:-translate-x-1' : 'group-hover:translate-x-1' }}"
                            aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
                    </a>
                    <div class="flex gap-4">
                        {{-- Social Icons here --}}
                    </div>
                </div>
            </footer>
        </article>
    </div>

    <livewire:similar-posts :post="$post" />
</div>