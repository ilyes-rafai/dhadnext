@props(['post'])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col overflow-hidden rounded-xl transition shadow-2xl']) }}>
    <div class="aspect-video w-full overflow-hidden select-none">
        @if($post->thumbnail)
            <img src="{{ asset('img/' . $post->thumbnail) }}" alt="{{ $post->title }}" loading="lazy"
                class="h-full w-full object-contain">
        @else
            <div class="flex h-full items-center justify-center text-neutral-400">
                <svg class="h-8 w-8 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6 bg-white dark:bg-neutral-900/50">
        <div class="flex items-center gap-2 mb-3">
            <span
                class="rounded-full px-2.5 py-0.5 text-xs font-medium bg-[#ff0000]/10 dark:bg-[#ff0000]/20 text-[#FF0000]">
                {{ $post->category->name }}
            </span>
            <span class="text-xs text-neutral-500 dark:text-neutral-400">
                {{ $post->published_at->format('M d, Y') }}
            </span>
        </div>

        <h3
            class="text-xl text-balance text-neutral-900 mb-2 line-clamp-2 transition-colors dark:text-white dark:hover:text-red-600 hover:text-red-600 duration-500">
            <a wire:navigate href="{{ route('posts.show', $post) }}">
                {{ $post->title }}
            </a>
        </h3>

        <div class="flex flex-wrap gap-2 mb-4">
            @foreach($post->tags as $tag)
                <a wire:navigate href="{{ route('posts.index', ['tag' => $tag->slug]) }}"
                    class="text-xs font-mono text-neutral-500 hover:text-red-600 dark:text-neutral-400 dark:hover:text-red-600 transition-colors">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>

        {{-- <p class="text-neutral-600 text-sm line-clamp-3 mb-4 dark:text-neutral-400">
            {{ $post->getExcerpt(120) }}
        </p> --}}

        <div class="mt-auto flex justify-between items-center">
            <a href="{{ route('posts.show', $post) }}"
                class="group inline-flex items-center text-sm font-semibold text-red-600 hover:text-red-700 dark:text-red-600 dark:hover:text-red-700"
                wire:navigate>
                {{ __('post_card.read_more') }}
                <svg class="ml-1 w-4 h-4 transition-transform group-hover:translate-x-1" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>

            <div class="text-neutral-500 dark:text-neutral-400 text-xs flex items-center">
                <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink">
                    <g id="页面-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="Contact" transform="translate(-96.000000, -48.000000)" fill-rule="nonzero">
                            <g id="comment_fill" transform="translate(96.000000, 48.000000)">
                                <path
                                    d="M24,0 L24,24 L0,24 L0,0 L24,0 Z M12.5934901,23.257841 L12.5819402,23.2595131 L12.5108777,23.2950439 L12.4918791,23.2987469 L12.4918791,23.2987469 L12.4767152,23.2950439 L12.4056548,23.2595131 C12.3958229,23.2563662 12.3870493,23.2590235 12.3821421,23.2649074 L12.3780323,23.275831 L12.360941,23.7031097 L12.3658947,23.7234994 L12.3769048,23.7357139 L12.4804777,23.8096931 L12.4953491,23.8136134 L12.4953491,23.8136134 L12.5071152,23.8096931 L12.6106902,23.7357139 L12.6232938,23.7196733 L12.6232938,23.7196733 L12.6266527,23.7031097 L12.609561,23.275831 C12.6075724,23.2657013 12.6010112,23.2592993 12.5934901,23.257841 L12.5934901,23.257841 Z M12.8583906,23.1452862 L12.8445485,23.1473072 L12.6598443,23.2396597 L12.6498822,23.2499052 L12.6498822,23.2499052 L12.6471943,23.2611114 L12.6650943,23.6906389 L12.6699349,23.7034178 L12.6699349,23.7034178 L12.678386,23.7104931 L12.8793402,23.8032389 C12.8914285,23.8068999 12.9022333,23.8029875 12.9078286,23.7952264 L12.9118235,23.7811639 L12.8776777,23.1665331 C12.8752882,23.1545897 12.8674102,23.1470016 12.8583906,23.1452862 L12.8583906,23.1452862 Z M12.1430473,23.1473072 C12.1332178,23.1423925 12.1221763,23.1452606 12.1156365,23.1525954 L12.1099173,23.1665331 L12.0757714,23.7811639 C12.0751323,23.7926639 12.0828099,23.8018602 12.0926481,23.8045676 L12.108256,23.8032389 L12.3092106,23.7104931 L12.3186497,23.7024347 L12.3186497,23.7024347 L12.3225043,23.6906389 L12.340401,23.2611114 L12.337245,23.2485176 L12.337245,23.2485176 L12.3277531,23.2396597 L12.1430473,23.1473072 Z"
                                    id="MingCute" fill-rule="nonzero">

                                </path>
                                <path
                                    d="M19,10 C20.6569,10 22,11.3431 22,13 L22,16 C22,17.6569 20.6569,19 19,19 L19,19.9662 C19,21.026 17.7639,21.605 16.9498,20.9265 L14.6379,19 L12,19 C10.3431,19 9,17.6569 9,16 L9,13 C9,11.3431 10.3431,10 12,10 L19,10 Z M16,4 C17.6569,4 19,5.34315 19,7 L19,8 L11,8 C8.79086,8 7,9.79086 7,12 L7,16 C7,17.0445 7.40037,17.9956 8.05602,18.708 L7,19.5 C6.17596,20.118 5,19.5301 5,18.5 L5,17 C3.34315,17 2,15.6569 2,14 L2,7 C2,5.34315 3.34315,4 5,4 L16,4 Z"
                                    id="形状" fill="CurrentColor">

                                </path>
                            </g>
                        </g>
                    </g>
                </svg>
                <span>({{ $post->comments_count  }})</span>
            </div>
        </div>
    </div>
</article>