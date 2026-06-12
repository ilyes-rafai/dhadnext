<div x-data="{ open: false, showBubble: true }" @click.outside="open = false"
    class="fixed bottom-8 z-50 flex flex-col gap-3 {{ app()->getLocale() === 'ar' ? 'left-8 items-start' : 'right-8 items-end' }}">

    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-10"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        class="w-[320px] bg-white dark:bg-neutral-900 rounded-2xl shadow-2xl overflow-hidden border border-neutral-200 dark:border-neutral-800 mb-2">

        <div class="bg-green-600 p-5 text-white">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-full">
                    <svg fill="currentColor" class="w-6 h-6" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.42 9.49c-.19-.09-1.1-.54-1.27-.61s-.29-.09-.42.1-.48.6-.59.73-.21.14-.4 0a5.13 5.13 0 0 1-1.49-.92 5.25 5.25 0 0 1-1-1.29c-.11-.18 0-.28.08-.38s.18-.21.28-.32a1.39 1.39 0 0 0 .18-.31.38.38 0 0 0 0-.33c0-.09-.42-1-.58-1.37s-.3-.32-.41-.32h-.4a.72.72 0 0 0-.5.23 2.1 2.1 0 0 0-.65 1.55A3.59 3.59 0 0 0 5 8.2 8.32 8.32 0 0 0 8.19 11c.44.19.78.3 1.05.39a2.53 2.53 0 0 0 1.17.07 1.93 1.93 0 0 0 1.26-.88 1.67 1.67 0 0 0 .11-.88c-.05-.07-.17-.12-.36-.21z" />
                        <path
                            d="M13.29 2.68A7.36 7.36 0 0 0 8 .5a7.44 7.44 0 0 0-6.41 11.15l-1 3.85 3.94-1a7.4 7.4 0 0 0 3.55.9H8a7.44 7.44 0 0 0 5.29-12.72zM8 14.12a6.12 6.12 0 0 1-3.15-.87l-.22-.13-2.34.61.62-2.28-.14-.23a6.18 6.18 0 0 1 9.6-7.65 6.12 6.12 0 0 1 1.81 4.37A6.19 6.19 0 0 1 8 14.12z" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm">{{ __('whatsapp.start_conversation') }}</h4>
                    <p class="text-[11px] opacity-90 leading-tight">{{ __('whatsapp.description') }}</p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-neutral-50 dark:bg-neutral-950">
            <p class="text-xs text-neutral-400 mb-3 text-center italic">{{ __('whatsapp.response_time') }}</p>

            <a href="https://wa.me/+212722672733" target="_blank"
                class="flex items-center justify-between p-3 bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 hover:border-green-500 transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div
                            class="w-10 h-10 rounded-full bg-neutral-200 dark:bg-neutral-800 flex items-center justify-center font-bold text-neutral-500">
                            IR</div>
                        <span
                            class="absolute bottom-0 {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} w-2.5 h-2.5 bg-green-500 border-2 border-white dark:border-neutral-900 rounded-full"></span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-neutral-800 dark:text-white leading-tight">{{
                            __('whatsapp.support') }}
                        </p>
                        <p class="text-[10px] text-green-500 font-medium">{{ __('whatsapp.online') }}</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-green-500 opacity-0 group-hover:opacity-100 transition-opacity"
                    fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M11.42 9.49c-.19-.09-1.1-.54-1.27-.61s-.29-.09-.42.1-.48.6-.59.73-.21.14-.4 0a5.13 5.13 0 0 1-1.49-.92 5.25 5.25 0 0 1-1-1.29c-.11-.18 0-.28.08-.38s.18-.21.28-.32a1.39 1.39 0 0 0 .18-.31.38.38 0 0 0 0-.33c0-.09-.42-1-.58-1.37s-.3-.32-.41-.32h-.4a.72.72 0 0 0-.5.23 2.1 2.1 0 0 0-.65 1.55A3.59 3.59 0 0 0 5 8.2 8.32 8.32 0 0 0 8.19 11c.44.19.78.3 1.05.39a2.53 2.53 0 0 0 1.17.07 1.93 1.93 0 0 0 1.26-.88 1.67 1.67 0 0 0 .11-.88c-.05-.07-.17-.12-.36-.21z" />
                </svg>
            </a>
        </div>
    </div>

    <button @click.stop="open = !open; showBubble = false"
        class="z-50 w-10 h-10 flex items-center justify-center rounded-full shadow-2xl transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-neutral-900 cursor-pointer"
        :class="open ? 'bg-neutral-800 text-white rotate-90 ring-neutral-400' : 'bg-green-600 text-white ring-green-400'"
        aria-label="{{ __('whatsapp.aria_label') }}">

        <svg x-show="open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>

        <svg x-show="!open" fill="currentColor" class="w-6 h-6" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M11.42 9.49c-.19-.09-1.1-.54-1.27-.61s-.29-.09-.42.1-.48.6-.59.73-.21.14-.4 0a5.13 5.13 0 0 1-1.49-.92 5.25 5.25 0 0 1-1-1.29c-.11-.18 0-.28.08-.38s.18-.21.28-.32a1.39 1.39 0 0 0 .18-.31.38.38 0 0 0 0-.33c0-.09-.42-1-.58-1.37s-.3-.32-.41-.32h-.4a.72.72 0 0 0-.5.23 2.1 2.1 0 0 0-.65 1.55A3.59 3.59 0 0 0 5 8.2 8.32 8.32 0 0 0 8.19 11c.44.19.78.3 1.05.39a2.53 2.53 0 0 0 1.17.07 1.93 1.93 0 0 0 1.26-.88 1.67 1.67 0 0 0 .11-.88c-.05-.07-.17-.12-.36-.21z" />
            <path
                d="M13.29 2.68A7.36 7.36 0 0 0 8 .5a7.44 7.44 0 0 0-6.41 11.15l-1 3.85 3.94-1a7.4 7.4 0 0 0 3.55.9H8a7.44 7.44 0 0 0 5.29-12.72zM8 14.12a6.12 6.12 0 0 1-3.15-.87l-.22-.13-2.34.61.62-2.28-.14-.23a6.18 6.18 0 0 1 9.6-7.65 6.12 6.12 0 0 1 1.81 4.37A6.19 6.19 0 0 1 8 14.12z" />
        </svg>

        <span x-show="showBubble && !open" x-transition:leave="transition ease-in duration-200"
            class="text-[10px] absolute {{ app()->getLocale() === 'ar' ? '-right-32' : '-left-32' }} bg-white dark:bg-neutral-800 text-neutral-800 dark:text-neutral-200 px-3 py-1.5 rounded-lg shadow-xl border border-neutral-100 dark:border-neutral-700 whitespace-nowrap">
            {{ __('whatsapp.chat_bubble') }}
        </span>
    </button>
</div>