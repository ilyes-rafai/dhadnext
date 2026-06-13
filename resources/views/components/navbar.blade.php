<navv x-data="{ open: false }"
    class="fixed z-50 w-full bg-white/10 backdrop-blur-lg dark:bg-neutral-900/10 transition-colors duration-300 shadow-2xl">
    <div class="mx-auto max-w-11/12 px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- logo --}}
            <div class="flex shrink-0 items-center">
                <a wire:navigate href="/" class="group flex items-center gap-2">
                    {{-- <img src="{{ asset('brand/sync-full-logo.svg') }}" alt="DHAD Sync logo"
                        class="h-12 w-auto inline-block"> --}}




                    <svg class="h-5 sm:h-8" viewBox="0 0 1040 124" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M135.491 65.6927C135.491 73.6853 134.232 81.1852 131.714 88.1925C129.196 95.0902 125.583 101.167 120.875 106.422C116.276 111.678 110.692 115.783 104.123 118.74C97.6631 121.696 90.4917 123.174 82.6086 123.174H24.6348V106.751H82.6086C90.1632 106.751 96.6778 104.889 102.152 101.167C107.627 97.4442 111.787 92.5172 114.634 86.3859C117.59 80.1451 119.068 73.2474 119.068 65.6927C119.068 58.138 117.59 51.2403 114.634 44.9995C111.787 38.7587 107.627 33.8317 102.152 30.2186C96.6778 26.4961 90.1632 24.6348 82.6086 24.6348H16.4232V123.174H0V8.21159H82.6086C90.4917 8.21159 97.6631 9.68968 104.123 12.6458C110.692 15.602 116.276 19.7626 120.875 25.1275C125.583 30.3829 129.196 36.5142 131.714 43.5214C134.232 50.4191 135.491 57.8096 135.491 65.6927Z"
                            fill="#FF0000" />
                        <path
                            d="M261.477 123.174H245.054V73.9043H164.745V57.4811H245.054V8.21159H261.477V123.174ZM156.533 123.174H140.11V8.21159H156.533V123.174Z"
                            fill="#FF0000" />
                        <path
                            d="M403.411 123.174H386.988V90.3275H295.182V73.9043H386.988V24.6348H328.029C320.583 24.6348 313.74 26.4961 307.5 30.2186C301.259 33.8317 296.277 38.7587 292.554 44.9995C288.941 51.2403 287.135 58.138 287.135 65.6927V123.174H270.712V65.6927C270.712 57.8096 272.19 50.4191 275.146 43.5214C278.102 36.5142 282.208 30.3829 287.463 25.1275C292.719 19.7626 298.795 15.602 305.693 12.6458C312.7 9.68968 320.145 8.21159 328.029 8.21159H403.411V123.174Z"
                            fill="#FF0000" />
                        <path
                            d="M550.048 65.6927C550.048 73.6853 548.789 81.1852 546.271 88.1925C543.752 95.0902 540.139 101.167 535.431 106.422C530.833 111.678 525.249 115.783 518.68 118.74C512.22 121.696 505.049 123.174 497.165 123.174H439.192V106.751H497.165C504.72 106.751 511.235 104.889 516.709 101.167C522.183 97.4442 526.344 92.5172 529.191 86.3859C532.147 80.1451 533.625 73.2474 533.625 65.6927C533.625 58.138 532.147 51.2403 529.191 44.9995C526.344 38.7587 522.183 33.8317 516.709 30.2186C511.235 26.4961 504.72 24.6348 497.165 24.6348H430.98V123.174H414.557V8.21159H497.165C505.049 8.21159 512.22 9.68968 518.68 12.6458C525.249 15.602 530.833 19.7626 535.431 25.1275C540.139 30.3829 543.752 36.5142 546.271 43.5214C548.789 50.4191 550.048 57.8096 550.048 65.6927Z"
                            fill="#FF0000" />
                        <path
                            d="M600.254 123.174H583.831V8.21159H592.042C600.035 8.21159 608.685 9.74442 617.991 12.8101C627.407 15.8757 636.823 20.2005 646.239 25.7844C655.655 31.3683 664.523 38.047 672.844 45.8207C681.275 53.4848 688.501 62.0249 694.523 71.4408V8.21159H710.946V123.174H694.523C694.523 113.101 692.443 103.466 688.282 94.269C684.231 84.9626 678.811 76.4225 672.023 68.6489C665.235 60.7657 657.68 53.8133 649.359 47.7914C641.148 41.6601 632.772 36.6784 624.232 32.8464C615.692 28.9048 607.699 26.3866 600.254 25.2917V123.174Z"
                            fill="#FF0000" />
                        <path
                            d="M830.512 61.5869C830.512 66.8423 829.199 71.6598 826.571 76.0393C824.053 80.4188 820.604 83.9224 816.224 86.5501C811.954 89.0684 807.137 90.3275 801.772 90.3275H738.871C741.17 95.1449 744.564 99.0865 749.053 102.152C753.652 105.218 758.798 106.751 764.491 106.751H818.195V123.174H764.491C758.25 123.174 752.393 122.024 746.918 119.725C741.553 117.316 736.791 114.032 732.63 109.871C728.579 105.711 725.404 100.948 723.105 95.5829C720.806 90.1085 719.656 84.2509 719.656 78.0101C719.656 71.7693 720.806 65.9664 723.105 60.6015C725.404 55.1271 728.579 50.3097 732.63 46.1491C736.791 41.9886 741.553 38.7587 746.918 36.4595C752.393 34.0507 758.25 32.8464 764.491 32.8464H801.772C807.137 32.8464 811.954 34.1602 816.224 36.7879C820.604 39.3061 824.053 42.755 826.571 47.1345C829.199 51.4045 830.512 56.222 830.512 61.5869ZM801.772 73.9043C805.166 73.9043 808.067 72.6999 810.476 70.2912C812.885 67.8825 814.089 64.981 814.089 61.5869C814.089 58.1928 812.885 55.2914 810.476 52.8826C808.067 50.4739 805.166 49.2695 801.772 49.2695H764.491C759.674 49.2695 755.239 50.3644 751.188 52.5542C747.247 54.7439 743.962 57.7001 741.335 61.4227C738.707 65.1453 737.065 69.3058 736.408 73.9043H801.772Z"
                            fill="#FF0000" />
                        <path
                            d="M954.235 123.174H930.75L895.604 89.1778L861.116 123.174H837.63L884.272 78.1743L837.63 32.8464H861.116L954.235 123.174ZM954.235 32.8464L915.148 70.9481L903.323 60.4373L930.75 32.8464H954.235Z"
                            fill="#FF0000" />
                        <path
                            d="M982.423 123.174H965.999V49.2695H941.365V32.8464H965.999V0H982.423V32.8464H1039.9V49.2695H982.423V123.174Z"
                            fill="#FF0000" />
                        <rect x="937.203" y="45.2739" width="5" height="4" fill="#FF0000" />
                    </svg>



                </a>
            </div>

            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-8">
                    <a wire:navigate href="/"
                        class="text-sm font-semibold text-neutral-600 hover:text-red-600 dark:text-neutral-400 dark:hover:text-white transition data-current:text-red-600 hover:data-current:text-red-600 data-current:font-bold">{{ __('Home') }}</a>
                    <a wire:navigate href="{{ route('posts.index') }}"
                        class="text-sm font-semibold text-neutral-600 hover:text-red-600 dark:text-neutral-400 dark:hover:text-white transition data-current:text-red-600 hover:data-current:text-red-600 data-current:font-bold">{{ __('Articles') }}</a>
                    <a wire:navigate href="{{ route('about') }}"
                        class="text-sm font-semibold text-neutral-600 hover:text-red-600 dark:text-neutral-400 dark:hover:text-white transition data-current:text-red-600 hover:data-current:text-red-600 data-current:font-bold">{{ __('About') }}</a>
                    <x-theme />
                    {{-- <x-language-switcher /> --}}
                    <a target="_blank" href="/admin"
                        class="hidden sm:flex items-center gap-2 rounded-full bg-neutral-900 px-4 py-2 text-xs font-bold text-white hover:bg-neutral-800 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200 transition">
                        <span>{{ __('Admin') }}</span>
                    </a>

                </div>
            </div>

            {{-- burger icon --}}
            <div class="md:hidden">
                <button @click="open = !open" class="text-neutral-500 dark:text-neutral-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- mobile menu --}}
            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4"
                @click.away="open = false"
                class="md:hidden bg-white/95 dark:bg-neutral-900/95 backdrop-blur-2xl shadow-xl absolute w-11/12 top-18 left-1/2 -translate-x-1/2 z-10 rounded-2xl">
                <div class="space-y-1 px-4 pb-3 pt-2">
                    <a wire:navigate href="/" @click="open = false"
                        class="block rounded-md px-3 py-2 text-base font-medium text-neutral-600 dark:text-neutral-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-neutral-800">{{ __('Home') }}</a>
                    <a wire:navigate href="{{ route('posts.index') }}" @click="open = false"
                        class="block rounded-md px-3 py-2 text-base font-medium text-neutral-600 dark:text-neutral-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-neutral-800">{{ __('Articles') }}</a>
                    <a wire:navigate href="{{ route('about') }}" @click="open = false"
                        class="block rounded-md px-3 py-2 text-base font-medium text-neutral-600 dark:text-neutral-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-neutral-800">{{ __('About') }}</a>

                    <div
                        class="border-t dark:border-neutral-800 border-neutral-300 my-4 pt-4 flex justify-between items-center">
                        <x-theme />
                        {{-- <x-language-switcher /> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</navv>
