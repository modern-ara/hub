@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold dark:text-white">مدیریت گزارش آگهی‌ها</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">گزارش‌های کاربران را بررسی و وضعیت آن‌ها را مدیریت کنید.</p>
            </div>
            <a href="{{ route('report_settings') }}" class="text-sm text-blue-600 dark:text-blue-400">تنظیمات گزارشات</a>
        </div>

        <div class="flex flex-wrap gap-2 mb-4">
            @foreach(['pending' => 'در انتظار بررسی', 'reviewed' => 'بررسی شده', 'all' => 'همه'] as $key => $label)
                <a href="{{ route('reports', ['status' => $key]) }}"
                   class="rounded-lg px-3 py-2 text-sm {{ $status === $key ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse($reports as $report)
                <article class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold dark:text-white">{{ $report->ad?->title ?? $report->title }}</h3>
                                <span class="rounded-full px-2 py-1 text-xs {{ $report->status === 'reviewed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $report->status === 'reviewed' ? 'بررسی شده' : 'در انتظار بررسی' }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">موضوع: {{ $report->reason ?: 'بدون موضوع (گزارش قدیمی)' }}</p>
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-700 dark:text-slate-200">{{ $report->content }}</p>
                            <p class="mt-3 text-xs text-slate-500">گزارش‌دهنده: {{ $report->user?->name ?? 'کاربر حذف‌شده' }} · {{ Verta($report->created_at)->formatDifference() }}</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            @if($report->ad)
                                <a href="{{ route('ad.view', ['ad' => $report->ad->slug]) }}" target="_blank" aria-label="مشاهده آگهی {{ $report->ad->title }}"
                                   class="rounded-lg bg-blue-500 px-3 py-2 text-sm text-white">مشاهده آگهی</a>
                            @endif
                            <form method="post" action="{{ route('reports.status', $report) }}">
                                @csrf
                                <input type="hidden" name="status" value="{{ $report->status === 'reviewed' ? 'pending' : 'reviewed' }}">
                                <button type="submit" aria-label="تغییر وضعیت گزارش {{ $report->id }}" class="rounded-lg bg-slate-100 px-3 py-2 text-sm dark:bg-slate-800 dark:text-white">
                                    {{ $report->status === 'reviewed' ? 'بازگردانی' : 'علامت بررسی‌شده' }}
                                </button>
                            </form>
                            <form method="post" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('گزارش حذف شود؟')">
                                @csrf @method('DELETE')
                                <button type="submit" aria-label="حذف گزارش {{ $report->id }}" class="rounded-lg bg-rose-100 px-3 py-2 text-sm text-rose-700 dark:bg-rose-900/30 dark:text-rose-300">حذف</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="rounded-lg bg-slate-100 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-300">گزارشی برای نمایش وجود ندارد.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $reports->links() }}</div>
    </div>
@endsection
