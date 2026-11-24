<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold dark:text-white">مدیریت گزارش‌ها</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">گزارش‌های کاربران را بررسی و وضعیت آن‌ها را مدیریت کنید.</p>
        </div>
        <a href="{{ route('report_settings') }}" wire:navigate class="text-sm text-blue-600 dark:text-blue-400">تنظیمات گزارشات</a>
    </div>

    @if($conversationOnly)
        <div class="mb-4 rounded-lg bg-sky-50 px-3 py-2 text-sm text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">
            فقط گزارش‌های گفت‌وگو نمایش داده می‌شوند.
        </div>
    @endif

    <div class="flex flex-wrap gap-2 mb-4">
        <button type="button" wire:click="$set('status', 'pending')" aria-label="نمایش گزارش‌های در انتظار بررسی"
                class="rounded-lg px-3 py-2 text-sm {{ $status === 'pending' ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">در انتظار بررسی</button>
        <button type="button" wire:click="$set('status', 'reviewed')" aria-label="نمایش گزارش‌های بررسی شده"
                class="rounded-lg px-3 py-2 text-sm {{ $status === 'reviewed' ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">بررسی شده</button>
        <button type="button" wire:click="$set('status', 'all')" aria-label="نمایش همه گزارش‌ها"
                class="rounded-lg px-3 py-2 text-sm {{ $status === 'all' ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">همه</button>
    </div>

    <div class="space-y-3">
        @forelse($reports as $report)
            <article wire:key="report-{{ $report->id }}" class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold dark:text-white">{{ $report->conversation_id ? 'گزارش چت' : ($report->ad?->title ?? $report->title) }}</h3>
                            <span class="rounded-full px-2 py-1 text-xs {{ $report->status === 'reviewed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $report->status === 'reviewed' ? 'بررسی شده' : 'در انتظار بررسی' }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">موضوع: {{ $report->reason ?: 'بدون موضوع (گزارش قدیمی)' }}</p>
                        <p class="mt-2 whitespace-pre-line text-sm text-slate-700 dark:text-slate-200">{{ $report->content }}</p>
                        <p class="mt-3 text-xs text-slate-500">گزارش‌دهنده: {{ $report->user?->name ?? 'کاربر حذف‌شده' }} @if($report->reportedUser) · کاربر متخلف: {{ $report->reportedUser->name }} @endif · {{ Verta($report->created_at)->formatDifference() }}</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        @if($report->ad)
                            <a href="{{ route('ad.view', ['ad' => $report->ad->slug]) }}" target="_blank" aria-label="مشاهده آگهی {{ $report->ad->title }}"
                               class="rounded-lg bg-blue-500 px-3 py-2 text-sm text-white">مشاهده آگهی</a>
                        @endif
                        @if($report->conversation)
                            <a href="{{ route('monitor_conversation', ['Conversation' => $report->conversation->slug]) }}" target="_blank" aria-label="مشاهده چت گزارش‌شده"
                               class="rounded-lg bg-blue-500 px-3 py-2 text-sm text-white">مشاهده چت</a>
                        @endif
                        @if($report->reportedUser)
                            <a href="{{ route('users.edit', ['user' => $report->reportedUser]) }}" target="_blank" aria-label="ویرایش کاربر متخلف {{ $report->reportedUser->name }}"
                               class="rounded-lg bg-rose-500 px-3 py-2 text-sm text-white">محدودیت کاربر</a>
                        @endif
                        <button type="button" wire:click="markAs('{{ $report->status === 'reviewed' ? 'pending' : 'reviewed' }}', {{ $report->id }})"
                                wire:loading.attr="disabled" aria-label="تغییر وضعیت گزارش {{ $report->id }}"
                                class="rounded-lg bg-slate-100 px-3 py-2 text-sm dark:bg-slate-800 dark:text-white">
                            {{ $report->status === 'reviewed' ? 'بازگردانی' : 'علامت بررسی‌شده' }}
                        </button>
                        <button type="button" wire:click="deleteReport({{ $report->id }})" wire:confirm="گزارش حذف شود؟"
                                aria-label="حذف گزارش {{ $report->id }}" class="rounded-lg bg-rose-100 px-3 py-2 text-sm text-rose-700 dark:bg-rose-900/30 dark:text-rose-300">حذف</button>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-lg bg-slate-100 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-300">گزارشی برای نمایش وجود ندارد.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $reports->links() }}</div>
</div>
