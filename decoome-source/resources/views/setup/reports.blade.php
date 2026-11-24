@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-semibold dark:text-white">تنظیمات گزارشات آگهی</h2>
            <a href="{{ route('report_topics') }}" class="text-xs text-blue-600 dark:text-blue-400">مدیریت موضوعات گزارش</a>
        </div>
        <hr class="my-3 border-slate-200 dark:border-slate-700">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            <div class="form-control mb-4">
                <label for="ad_report_threshold" class="label"><span class="dark:text-white label-text">تعداد گزارش لازم برای خارج‌شدن آگهی از دسترس</span></label>
                <input id="ad_report_threshold" name="ad_report_threshold" type="number" min="0" step="1"
                       value="{{ \App\Helpers\Configs::get('ad_report_threshold', 0) }}"
                       class="w-full h-12 rounded-lg bg-slate-100 border-slate-200 dark:border-0 dark:bg-gray-800 dark:text-white">
                <span class="mt-1 text-xs text-slate-500">عدد صفر یعنی غیرفعال بودن این قابلیت.</span>
            </div>
            <button type="submit" aria-label="ذخیره تنظیمات گزارشات"
                    class="h-12 w-full rounded-lg bg-blue-500 px-6 text-white dark:bg-blue-800">ذخیره تنظیمات</button>
        </form>
    </div>
@endsection
