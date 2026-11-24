<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="text-lg font-semibold dark:text-white">موضوعات گزارش آگهی</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">موضوعاتی که کاربران هنگام گزارش آگهی انتخاب می‌کنند.</p>
        </div>
        <a href="{{ route('report_settings') }}" class="text-xs text-blue-600 dark:text-blue-400">بازگشت به تنظیمات گزارشات</a>
    </div>

    <form wire:submit="new" class="flex flex-col sm:flex-row gap-2 mb-5">
        <label for="new-report-topic" class="sr-only">موضوع جدید</label>
        <input id="new-report-topic" wire:model="text" type="text" maxlength="250" required
               placeholder="مثلاً کلاهبرداری"
               class="flex-1 h-12 rounded-lg bg-slate-100 border-slate-200 dark:border-0 dark:bg-gray-800 dark:text-white">
        <button type="submit" aria-label="افزودن موضوع گزارش"
                class="h-12 px-5 rounded-lg bg-blue-500 text-white dark:bg-blue-800">افزودن موضوع</button>
    </form>
    @error('text') <p class="mb-3 text-sm text-rose-500">{{ $message }}</p> @enderror

    <div class="space-y-2">
        @forelse($topics as $topic)
            <div wire:key="report-topic-{{ $topic->id }}" class="flex items-center gap-2 rounded-lg bg-slate-100 dark:bg-slate-800 p-2">
                <label for="topic-{{ $topic->id }}" class="sr-only">موضوع گزارش</label>
                <input id="topic-{{ $topic->id }}" value="{{ $topic->text }}"
                       wire:change="update({{ $topic->id }}, $event.target.value)"
                       class="flex-1 h-10 rounded-lg border-0 bg-white dark:bg-slate-700 dark:text-white">
                <button type="button" wire:click="delete({{ $topic->id }})" wire:confirm="@lang('ui.are_you_sure')"
                        aria-label="حذف موضوع گزارش {{ $topic->text }}"
                        class="h-10 px-3 rounded-lg text-rose-600 hover:bg-rose-100 dark:hover:bg-rose-900/30">حذف</button>
            </div>
        @empty
            <p class="rounded-lg bg-slate-100 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-300">هنوز موضوعی ثبت نشده است.</p>
        @endforelse
    </div>
</div>
