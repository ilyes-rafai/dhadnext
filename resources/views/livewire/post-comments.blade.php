<section class="mt-16 border-t border-neutral-200 pt-12 dark:border-neutral-800"
         dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    <h3 class="text-2xl font-bold text-neutral-900 dark:text-white mb-8">
        {{ __('post_comments.title', ['count' => $comments->count()]) }}
    </h3>

    <div class="bg-neutral-50 dark:bg-neutral-900/50 p-6 rounded-2xl mb-12">
        <h4 class="font-bold text-neutral-900 dark:text-white mb-4">{{ __('post_comments.leave_message') }}</h4>

        @if (session()->has('message'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
                 class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-xl dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800 transition-opacity">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit.prevent="postComment" class="space-y-4">
            <div>
                <input type="text"
                       wire:model="name"
                       placeholder="{{ __('post_comments.placeholder_name') }}"
                       class="p-4 w-full rounded-xl border-neutral-300 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:ring-red-500 focus:border-red-500 @error('name') border-red-500 @enderror">
                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <textarea wire:model="body"
                          rows="4"
                          placeholder="{{ __('post_comments.placeholder_message') }}"
                          class="p-4 w-full rounded-xl border-neutral-300 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:ring-red-500 focus:border-red-500 @error('body') border-red-500 @enderror"></textarea>
                @error('body') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 focus-visible:outline-red-600 transition-all disabled:opacity-50">
                <span wire:loading.remove>{{ __('post_comments.send') }}</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ __('post_comments.sending') }}
                </span>
            </button>
        </form>
    </div>

    <div class="space-y-8 max-h-[500px] overflow-y-auto custom-scrollbar px-8">
        @forelse($comments as $comment)
            <div class="flex gap-4">
                <div class="h-10 w-10 rounded-full bg-red-100 dark:bg-red-900/20 flex items-center justify-center font-bold text-red-600 uppercase">
                            @if ($comment->name == "anonymous")
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8a4 4 0 0 0 0-8m-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4z" clip-rule="evenodd"/></svg>
                            @else
                                {{ substr($comment->name, 0, 1) }}
                            @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-1">
                        <h5 class="font-bold text-neutral-900 dark:text-white">
                            @if ($comment->name == "anonymous")
                                {{ __('post_comments.anonymous') }}
                            @else
                                {{ $comment->name }}
                            @endif
                        </h5>
                        <span class="text-[10px] text-neutral-500 uppercase tracking-tighter">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-neutral-600 dark:text-neutral-400 text-sm leading-relaxed">
                        {{ $comment->body }}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-center text-neutral-500 text-sm italic py-8 border border-dashed border-neutral-300 dark:border-neutral-700 rounded-xl font-bold">
                {{ __('post_comments.no_comments_yet') }}
            </p>
        @endforelse
    </div>
</section>
