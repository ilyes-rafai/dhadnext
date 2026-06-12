@props(['posts', 'title'])

<div>
    <div class="max-w-11/12 mx-auto px-4 py-12 transition-colors duration-300">
        <header class="mb-12 text-center flex flex-col sm:flex-row sm:items-center sm:justify-between gap-12">
            <h2 class="text-4xl text-neutral-900 tracking-tight dark:text-white sm:text-5xl">
                {{ $title }} <br>
                <a href="{{ route('posts.index') }}"
                    class="text-sm font-bold leading-6 mt-4 text-neutral-900 dark:text-neutral-300 hover:text-red-600 dark:hover:text-red-500 transition-colors flex items-center group tracking-normal">
                    {{ __('post_swiper.all_articles') }} <span
                        class="{{ app()->getLocale() === 'ar' ? 'mr-2' : 'ml-2' }} transition-transform {{ app()->getLocale() === 'ar' ? 'group-hover:-translate-x-1' : 'group-hover:translate-x-1' }}"
                        aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
                </a>
            </h2>
            <div class="flex gap-4">
                <div
                    class="swiper-button-prev static! w-8! h-8! text-neutral-800! dark:text-white! dark:bg-neutral-800 transition duration-300 dark:hover:bg-red-600 hover:bg-red-600 bg-neutral-100 rounded-full after:hidden dark:hover:text-white! hover:text-white!">
                    <svg xmlns="http://www.w3.org/2000/svg" class="rotate-180" width="24" height="24"
                        viewBox="0 0 24 24">
                        <path fill="currentColor" d="m10 17l5-5l-5-5z" />
                    </svg>
                </div>
                <div
                    class="swiper-button-next static! w-8! h-8! text-neutral-800! dark:text-white! dark:bg-neutral-800 transition duration-300 dark:hover:bg-red-600 hover:bg-red-600 bg-neutral-100 rounded-full after:hidden dark:hover:text-white! hover:text-white!">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m10 17l5-5l-5-5z" />
                    </svg>
                </div>
            </div>
        </header>

        <div class="swiper latest-posts-swiper pb-16!">
            <div class="swiper-wrapper">
                @foreach($posts as $post)
                    <div class="swiper-slide h-auto">
                        <x-post-card :post="$post" />
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination"></div>
        </div>
    </div>

    <script>
        // Create a function so we can reuse it
        function initSwiper() {
            const swiperEl = document.querySelector('.latest-posts-swiper');

            // Check if the element exists and hasn't been initialized yet
            if (swiperEl) {
                new Swiper('.latest-posts-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: true,
                    simulateTouch: true,
                    touchStartPreventDefault: false,
                    observeParents: true,
                    observer: true,
                    autoplay: {
                        delay: 4000,
                    },
                    preventClicks: false,
                    preventClicksPropagation: false,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        640: { slidesPerView: 2 },
                        1024: { slidesPerView: 4 },
                    },
                });
            }
        }

        // 1. Run on the very first page load
        document.addEventListener('DOMContentLoaded', initSwiper);

        // 2. Run every time Livewire navigates to a new page
        document.addEventListener('livewire:navigated', initSwiper);
    </script>
</div>