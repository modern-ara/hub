<div class="space-y-4">
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4">
        <h1 class="text-lg text-slate-800 dark:text-slate-100">مدیریت پرداخت های امن</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">لیست تمامی تراکنش های پرداخت امن</p>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($secureTransactions as $transaction)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md dark:border-slate-700 dark:bg-slate-800">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">شناسه تراکنش</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-100">#{{ $transaction->id }}</p>
                    </div>
                    <span class="rounded-full border border-slate-300 px-2.5 py-1 text-xs text-slate-700 dark:border-slate-600 dark:text-slate-200">
                        {{ $transaction->status }}
                    </span>
                </div>

                <div class="mt-4 space-y-3 text-sm">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">آگهی</p>
                        <p class="mt-1 line-clamp-2 font-medium text-slate-800 dark:text-slate-100">
                            {{ $transaction->ad->title ?? (json_decode($transaction->ad_details, true)['ad_title'] ?? '---') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">خریدار</p>
                            <p class="mt-1 text-slate-700 dark:text-slate-200">{{ $transaction->buyer->name ?? '---' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">فروشنده</p>
                            <p class="mt-1 text-slate-700 dark:text-slate-200">{{ $transaction->seller->name ?? '---' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-end justify-between border-t border-slate-200 pt-3 dark:border-slate-700">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">مبلغ</p>
                        <p class="mt-1 text-base font-bold text-slate-900 dark:text-slate-100">{{ number_format((float) $transaction->amount) }}</p>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ verta($transaction->created_at)->format('Y/m/d H:i') }}</p>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-400 md:col-span-2 xl:col-span-3">
                موردی یافت نشد
            </div>
        @endforelse
    </div>
</div>
