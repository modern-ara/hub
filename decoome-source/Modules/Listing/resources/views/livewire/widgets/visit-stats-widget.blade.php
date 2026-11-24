<div class="container mx-auto mt-6 border-t pt-4 dark:border-slate-700 border-slate-300">
    <h3 class="text-sm font-semibold text-neutral-700 dark:text-neutral-100 mb-3">
        آمار بازدید و ثبت آگهی
    </h3>

    <div class="flex flex-row flex-wrap gap-3">
        <div
            class="min-w-[180px] flex-1 rounded-xl border border-slate-200 dark:border-slate-700  dark:bg-slate-800 px-4 py-3">
            <p class="text-[11px] text-neutral-500 dark:text-neutral-400">تعداد آگهی ثبت شده تا امروز</p>
            <p class="mt-1 text-base font-medium text-neutral-800 dark:text-white">{{ number_format($totalAdsRegistered) }}</p>
        </div>

        <div
            class="min-w-[180px] flex-1 rounded-xl border border-slate-200 dark:border-slate-700  dark:bg-slate-800 px-4 py-3">
            <p class="text-[11px] text-neutral-500 dark:text-neutral-400">24 ساعت اخیر</p>
            <p class="mt-1 text-base font-medium text-neutral-800 dark:text-white">{{ number_format($todayViews) }} بازدید</p>
        </div>

        <div
            class="min-w-[180px] flex-1 rounded-xl border border-slate-200 dark:border-slate-700  dark:bg-slate-800 px-4 py-3">
            <p class="text-[11px] text-neutral-500 dark:text-neutral-400">هفتگی</p>
            <p class="mt-1 text-base font-medium text-neutral-800 dark:text-white">{{ number_format($weeklyViews) }} بازدید</p>
        </div>

        <div
            class="min-w-[180px] flex-1 rounded-xl border border-slate-200 dark:border-slate-700  dark:bg-slate-800 px-4 py-3">
            <p class="text-[11px] text-neutral-500 dark:text-neutral-400">ماهانه</p>
            <p class="mt-1 text-base font-medium text-neutral-800 dark:text-white">{{ number_format($monthlyViews) }} بازدید</p>
        </div>
    </div>
</div>
