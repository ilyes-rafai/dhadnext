<div x-data="themeToggle()" class="flex items-center gap-3">
    <span class="text-neutral-500 text-[10px] font-bold uppercase tracking-widest {{ app()->getLocale() === 'ar' ? 'order-1' : '' }}">
        {{ __('Dark mode') }}
    </span>

    <button
        @click="toggle"
        class="relative cursor-pointer inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-neutral-200 dark:bg-neutral-800 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 {{ app()->getLocale() === 'ar' ? 'order-2' : '' }}"
        type="button"
        :aria-pressed="isDark.toString()"
    >
        <span class="sr-only">{{ __('theme.toggle_dark_mode') }}</span>

        <span
            :class="isDark ? (document.dir === 'rtl' ? '-translate-x-6' : 'translate-x-6') : (document.dir === 'rtl' ? '-translate-x-1' : 'translate-x-1')"
            class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-300"
        ></span>
    </button>
</div>

<script>
function themeToggle() {
    return {
        isDark: false,
        init() {
            this.isDark = localStorage.getItem('theme') === 'dark' ||
                (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            this.updateTheme();
        },
        toggle() {
            this.isDark = !this.isDark;
            this.updateTheme();
        },
        updateTheme() {
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                this.setCookie('theme', 'dark', 365);
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                this.setCookie('theme', 'light', 365);
            }
        },
        setCookie(name, value, days) {
            const expires = new Date();
            expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
            document.cookie = name + '=' + value + ';expires=' + expires.toUTCString() + ';path=/';
        }
    }
}
</script>
