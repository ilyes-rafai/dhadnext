<div class="flex items-center gap-2 px-3 py-1 rounded-full border border-neutral-200 dark:border-neutral-800 bg-white/50 dark:bg-neutral-900/50 backdrop-blur-md">
    <a href="{{ route('locale.switch', 'en') }}"
       wire:navigate
       class="flex items-center gap-1 text-[10px] font-bold tracking-widest transition-all {{ app()->getLocale() === 'en' ? 'text-red-600' : 'text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200' }}">
        EN
    </a>

    <span class="h-3 w-px bg-neutral-300 dark:bg-neutral-700"></span>

    <a href="{{ route('locale.switch', 'fr') }}"
       wire:navigate
       class="flex items-center gap-1 text-[10px] font-bold tracking-widest transition-all {{ app()->getLocale() === 'fr' ? 'text-red-600' : 'text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200' }}">
        fr
    </a>

    <span class="h-3 w-px bg-neutral-300 dark:bg-neutral-700"></span>

    <a href="{{ route('locale.switch', 'ar') }}"
       wire:navigate
       class="flex items-center gap-1 text-[10px] font-bold tracking-widest font-arabic transition-all {{ app()->getLocale() === 'ar' ? 'text-red-600' : 'text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200' }}">
        AR
    </a>
</div>
