@props([
    'url' => url()->current(),
    'title' => ''
])

<div class="flex flex-wrap items-center gap-3">
    <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400 dark:text-neutral-500">
        {{ __('Share on :') }}
    </span>

    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}"
        target="_blank" rel="noopener noreferrer" title="Share on Facebook"
        class="flex h-9 w-9 items-center justify-center rounded-full border border-neutral-200 text-neutral-500 hover:border-[#FF0000] hover:text-[#FF0000] dark:border-neutral-800 dark:text-neutral-400 dark:hover:border-[#FF0000] dark:hover:text-[#FF0000] transition-colors">
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
        </svg>
    </a>

    <a href="https://twitter.com/intent/tweet?url={{ urlencode($url) }}&text={{ urlencode($title) }}"
        target="_blank" rel="noopener noreferrer" title="Share on X"
        class="flex h-9 w-9 items-center justify-center rounded-full border border-neutral-200 text-neutral-500 hover:border-[#FF0000] hover:text-[#FF0000] dark:border-neutral-800 dark:text-neutral-400 dark:hover:border-[#FF0000] dark:hover:text-[#FF0000] transition-colors">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
        </svg>
    </a>

    <div x-data="{
        copied: false,
        copyUrl() {
            const url = '{{ $url }}';

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url);
            } else {
                const textArea = document.createElement('textarea');
                textArea.value = url;
                textArea.style.position = 'absolute';
                textArea.style.left = '-999999px';
                document.body.prepend(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                } catch (err) {
                    console.error('Fallback copy failed', err);
                } finally {
                    textArea.remove();
                }
            }

            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    }" class="relative">

        <button @click="copyUrl()" type="button" title="Copy link"
            class="flex cursor-pointer h-9 w-9 items-center justify-center rounded-full border border-neutral-200 text-neutral-500 hover:border-red-600 hover:text-red-600 dark:border-neutral-800 dark:text-neutral-400 dark:hover:border-red-500 dark:hover:text-red-500 transition-colors">

            <svg x-show="!copied" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
            </svg>

            <svg x-show="copied" x-cloak class="h-5 w-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </button>

        <div x-show="copied" x-cloak x-transition
            class="absolute bottom-full left-1/2 mb-2 -translate-x-1/2 whitespace-nowrap rounded bg-neutral-900 px-2 py-1 text-xs text-white dark:bg-neutral-100 dark:text-neutral-900">
            {{ __('Link copied!') }}
        </div>
    </div>
</div>
