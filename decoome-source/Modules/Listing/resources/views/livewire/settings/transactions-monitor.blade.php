<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    @php
        $countryCode = strtoupper((string) (session('country_code')
            ?? session('countryCode')
            ?? \App\Helpers\Configs::get('country_code', \App\Helpers\Configs::get('countryCode', 'IR'))));
        $useJalaliDatePicker = app()->getLocale() === 'fa' && $countryCode === 'IR';
    @endphp

    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">رصد تراکنش‌ها</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                    wire:click="exportFilteredExcel"
                    wire:loading.attr="disabled"
                    wire:target="exportFilteredExcel"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700 disabled:opacity-60 dark:border-emerald-700/60 dark:bg-emerald-500/10 dark:text-emerald-300">
                خروجی اکسل فیلتر فعال
            </button>

            <a href="{{ route('tools.index') }}" wire:navigate
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700 dark:border-slate-700 dark:text-slate-200">
                بازگشت به تنظیمات
            </a>
        </div>
    </div>

    <div x-data="{ activeTab: '{{ $default_tab }}' }" role="tablist"
         class="bg-slate-50 p-1 md:p-2 mx-auto text-center rounded-lg mb-4 text-slate-700 w-full md:w-auto flex flex-row md:items-stretch md:justify-evenly text-sm md:text-base dark:bg-slate-800 dark:text-white border border-slate-200 dark:border-slate-700"
         wire:ignore>
        <a wire:click="show_all"
           :class="{ 'bg-blue-500 text-white': activeTab === 'show_all' }"
           role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full" @click="activeTab = 'show_all'">
            همه
        </a>

        <a wire:click="show_payments"
           :class="{ 'bg-blue-500 text-white': activeTab === 'payments' }"
           role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full" @click="activeTab = 'payments'">
            پرداختی‌ها
        </a>

        <a wire:click="show_receives"
           :class="{ 'bg-blue-500 text-white': activeTab === 'receives' }"
           role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full" @click="activeTab = 'receives'">
            دریافتی‌ها
        </a>
    </div>

    <div class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-5">
        <div class="md:col-span-2">
            <input type="text" wire:model.live.debounce.300ms="search"
                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                   placeholder="جستجو بر اساس عنوان، نوع، نام یا شماره کاربر">
        </div>
        <div>
            <select wire:model.live="status"
                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="all">{{ __('wallet.all_statuses') }}</option>
                <option value="paid">{{ __('wallet.transaction_statuses.paid') }}</option>
                <option value="awaiting">{{ __('wallet.transaction_statuses.awaiting') }}</option>
                <option value="refunded">{{ __('wallet.transaction_statuses.refunded') }}</option>
                <option value="unsuccessful">{{ __('wallet.transaction_statuses.unsuccessful') }}</option>
            </select>
        </div>
        <div>
            @if($useJalaliDatePicker)
                <x-jalali-datepicker
                    wire-model="dateFrom"
                    label=""
                    placeholder="از تاریخ"/>
            @else
                <input type="date" wire:model.live="dateFrom"
                       class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                       placeholder="از تاریخ">
            @endif
        </div>
        <div>
            @if($useJalaliDatePicker)
                <x-jalali-datepicker
                    wire-model="dateTo"
                    label=""
                    placeholder="تا تاریخ"/>
            @else
                <input type="date" wire:model.live="dateTo"
                       class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                       placeholder="تا تاریخ">
            @endif
        </div>
    </div>

    <div class="relative" wire:loading>
        <div
            class="absolute inset-0 z-20 flex items-center justify-center rounded-2xl bg-white/70 py-12 dark:bg-slate-900/70">
            <div class="h-10 w-10 animate-spin rounded-full border-2 border-slate-300 border-t-blue-500"></div>
        </div>
    </div>

    <div class="flex flex-col gap-3" wire:loading.class="blur-sm">
        @forelse($transactions as $transaction)
            <div
                class="rounded-2xl border border-slate-200 bg-white p-3 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div class="min-w-0">
                        @php
                            $userName = trim((string) ($transaction->user?->name ?? ''));
                            $userPhone = trim((string) ($transaction->user?->phone ?? ''));
                            $userLabelName = $userName !== '' ? $userName : 'کاربر نامشخص';
                            $userLabelPhone = $userPhone !== '' ? $userPhone : '---';
                        @endphp
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex rounded-md bg-slate-100 px-2 py-1 text-xs dark:bg-slate-700">#{{ $transaction->id }}</span>
                            <p class="truncate font-medium text-slate-900 dark:text-white">{{ $transaction->title ?? 'بدون عنوان' }}</p>
                        </div>
                        @if($transaction->user_id)
                            <a wire:navigate href="{{ route('users.edit', ['user' => $transaction->user_id]) }}"
                               class="mt-1 inline-block text-xs text-blue-600 hover:underline dark:text-blue-300"
                               dir="rtl">
                                ( {{ $userLabelName }} - {{ $userLabelPhone }} )
                            </a>
                        @else
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400" dir="rtl">
                                ( {{ $userLabelName }} - {{ $userLabelPhone }} )
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-md bg-slate-100 px-2 py-1 text-xs dark:bg-slate-700">{{ $this->getTransactionTypeLabel($transaction->type) }}</span>
                        <span @class([
                            'rounded-md px-2 py-1 text-xs',
                            'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300' => $transaction->status === 'paid',
                            'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300' => $transaction->status === 'awaiting',
                            'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-300' => $transaction->status === 'refunded',
                            'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' => $transaction->status === 'unsuccessful',
                        ])>
                            {{ $this->getTransactionStatusLabel($transaction->status) }}
                        </span>
                        <span
                            class="font-semibold text-slate-900 dark:text-white">{{ number_format($transaction->amount) }} {{ \App\Helpers\Configs::getCurrency() }}</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400"
                              style="direction: ltr">{{ Verta($transaction->created_at)->format('Y/m/d H:i') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div
                class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                تراکنشی برای نمایش پیدا نشد.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>
