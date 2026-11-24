<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">چیدمان صفحه اصلی</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                ترتیب نمایش بخش‌های صفحه اصلی را با دکمه‌های بالا و پایین تغییر دهید.
            </p>
        </div>

        <button type="button" wire:click="resetOrder" wire:loading.attr="disabled"
                class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 disabled:opacity-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
            بازنشانی ترتیب
        </button>
    </div>

    <div class="mt-6 space-y-3">
        @foreach($items as $index => $item)
            <div wire:key="homepage-item-{{ $item['key'] }}"
                 class="flex items-center gap-3 rounded-2xl border border-slate-200 p-3 dark:border-slate-700">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    {{ $index + 1 }}
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="font-medium text-slate-900 dark:text-white">{{ $item['title'] }}</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $item['description'] }}</p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <button type="button" wire:click="moveUp('{{ $item['key'] }}')" wire:loading.attr="disabled"
                            @disabled($loop->first) aria-label="انتقال {{ $item['title'] }} به بالا"
                            class="flex size-9 items-center justify-center rounded-xl border border-slate-300 text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-30 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m6 15 6-6 6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <button type="button" wire:click="moveDown('{{ $item['key'] }}')" wire:loading.attr="disabled"
                            @disabled($loop->last) aria-label="انتقال {{ $item['title'] }} به پایین"
                            class="flex size-9 items-center justify-center rounded-xl border border-slate-300 text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-30 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m6 9 6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
