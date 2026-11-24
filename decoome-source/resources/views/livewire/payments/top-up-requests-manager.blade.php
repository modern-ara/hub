<div class="w-full max-w-full overflow-x-hidden" x-data="{ showDeleteOldModal: false }">
    @php
        $currentPendingCount = collect($requests->items())->where('status', 'pending')->count();
    @endphp
    <div
        class="w-full p-5 bg-white border shadow-sm rounded-2xl dark:bg-slate-900 border-slate-200 dark:border-slate-800 md:p-6">
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex items-start gap-4">
                    <div
                        class="flex items-center justify-center text-blue-600 rounded-2xl bg-blue-500/10 size-12 dark:text-blue-400">
                        <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                        </svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div>
                            <h1 class="text-xl font-semibold text-slate-800 dark:text-slate-100">
                                @lang('wallet.manage_top_up_requests')
                            </h1>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                @lang('wallet.manage_top_up_requests_intro')
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $requests->total() }} @lang('ui.requests')
                            </span>
                            <span
                                class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold rounded-full text-amber-600 bg-amber-500/10 dark:text-amber-300 dark:bg-amber-500/20">
                                <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $currentPendingCount }} @lang('wallet.pending')
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 ms-auto">
                    <button type="button"
                            @click="showDeleteOldModal = true"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium transition border rounded-xl border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/40">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h8"/>
                        </svg>
                        <span class="text-xs font-semibold tracking-wide uppercase">
                            حذف رسیدهای بالای یک سال
                        </span>
                    </button>
                    <div
                        class="flex items-center gap-2 px-3 py-2 border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60">
                        <span class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                            @lang('ui.show')
                        </span>
                        <select wire:model="perPage"
                                class="text-sm bg-transparent border-none rounded-md text-slate-700 dark:text-slate-200 focus:ring-0">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <button type="button"
                            wire:click="resetFilters"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                        <svg class="size-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span class="text-xs font-semibold tracking-wide uppercase">
                            @lang('wallet.reset_filters')
                        </span>
                    </button>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-6">
                <label for="amount-min"
                       class="flex flex-col gap-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                    <span>{{ __('ui.minimum') }} {{ __('wallet.amount') }}</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2 transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 dark:focus-within:ring-blue-500">
                        <svg class="size-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 10h2l1 10h12l1-10h2m-9-4h.01M9 10v4m6-4v4"/>
                        </svg>
                        <input id="amount-min"
                               type="number"
                               min="0"
                               wire:model.defer="filterAmountMin"
                               placeholder="{{ __('wallet.enter_amount_in_toman') }}"
                               class="flex-1 text-sm bg-transparent border-none focus:ring-0 focus:outline-none text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500"/>
                    </div>
                </label>

                <label for="amount-max"
                       class="flex flex-col gap-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                    <span>{{ __('ui.maximum') }} {{ __('wallet.amount') }}</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2 transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 dark:focus-within:ring-blue-500">
                        <svg class="size-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 10h2l1 10h12l1-10h2m-9-4h.01M9 10v4m6-4v4"/>
                        </svg>
                        <input id="amount-max"
                               type="number"
                               min="0"
                               wire:model.defer="filterAmountMax"
                               placeholder="{{ __('wallet.enter_amount_in_toman') }}"
                               class="flex-1 text-sm bg-transparent border-none focus:ring-0 focus:outline-none text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500"/>
                    </div>
                </label>

                <label for="contact"
                       class="flex flex-col gap-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                    <span>{{ __('ui.contact_information') }}</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2 transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 dark:focus-within:ring-blue-500">
                        <svg class="size-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 12a4 4 0 01-8 0m8 0V8a4 4 0 10-8 0v4m12 4H4a2 2 0 01-2-2V9a6 6 0 016-6h8a6 6 0 016 6v5a2 2 0 01-2 2z"/>
                        </svg>
                        <input id="contact"
                               type="text"
                               wire:model.defer="filterContact"
                               placeholder="{{ __('ui.search') }}"
                               class="flex-1 text-sm bg-transparent border-none focus:ring-0 focus:outline-none text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500"/>
                    </div>
                </label>

                <label for="status"
                       class="flex flex-col gap-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                    <span>@lang('tickets.status')</span>
                    <div
                        class="flex items-center gap-2 px-3 py-2 transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 dark:focus-within:ring-blue-500">
                        <svg class="size-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <select id="status"
                                wire:model.defer="filterStatus"
                                class="flex-1 text-sm bg-transparent border-none focus:ring-0 focus:outline-none text-slate-700 dark:text-slate-200">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="pending">@lang('wallet.pending')</option>
                            <option value="accepted">@lang('ui.confirmed')</option>
                            <option value="rejected">@lang('wallet.rejected')</option>
                        </select>
                    </div>
                </label>

                <div class="flex flex-col gap-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                    <span>{{ __('ui.minimum') }} {{ __('ui.date') }}</span>
                    @if(app()->getLocale() === 'fa')
                        <x-jalali-datepicker
                            wire-model="filterDateFrom"
                            label=""
                            placeholder="{{ __('ui.minimum') }} {{ __('ui.date') }}"/>
                    @else
                        <div
                            class="flex items-center gap-2 px-3 py-2 transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 dark:focus-within:ring-blue-500">
                            <svg class="size-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <input id="date-from"
                                   type="date"
                                   wire:model.defer="filterDateFrom"
                                   class="flex-1 text-sm bg-transparent border-none focus:ring-0 focus:outline-none text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500"/>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col gap-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                    <span>{{ __('ui.maximum') }} {{ __('ui.date') }}</span>
                    @if(app()->getLocale() === 'fa')
                        <x-jalali-datepicker
                            wire-model="filterDateTo"
                            label=""
                            placeholder="{{ __('ui.maximum') }} {{ __('ui.date') }}"/>
                    @else
                        <div
                            class="flex items-center gap-2 px-3 py-2 transition border rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 dark:focus-within:ring-blue-500">
                            <svg class="size-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <input id="date-to"
                                   type="date"
                                   wire:model.defer="filterDateTo"
                                   class="flex-1 text-sm bg-transparent border-none focus:ring-0 focus:outline-none text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500"/>
                        </div>
                    @endif
                </div>
            </div>

            <div
                class="flex flex-wrap items-center justify-between gap-4 px-4 py-3 border border-dashed rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40">
                <div class="flex flex-wrap items-center gap-2">
                     <span class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">
                         @lang('wallet.active_filters')
                     </span>
                    <div class="flex flex-wrap gap-2">
                        @if($amountMin)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-blue-600 rounded-full bg-blue-500/10 dark:text-blue-300">
                                 {{ __('ui.minimum') }} {{ number_format($amountMin) }}
                             </span>
                        @endif
                        @if($amountMax)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-blue-600 rounded-full bg-blue-500/10 dark:text-blue-300">
                                 {{ __('ui.maximum') }} {{ number_format($amountMax) }}
                             </span>
                        @endif
                        @if($contact)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-blue-600 rounded-full bg-blue-500/10 dark:text-blue-300">
                                 {{ $contact }}
                             </span>
                        @endif
                        @if($dateFrom)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-blue-600 rounded-full bg-blue-500/10 dark:text-blue-300">
                                 {{ __('ui.minimum') }} {{ $dateFrom }}
                             </span>
                        @endif
                        @if($dateTo)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-blue-600 rounded-full bg-blue-500/10 dark:text-blue-300">
                                 {{ __('ui.maximum') }} {{ $dateTo }}
                             </span>
                        @endif
                        @if($status)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-blue-600 rounded-full bg-blue-500/10 dark:text-blue-300">
                                 @switch($status)
                                    @case('pending')
                                        @lang('wallet.pending')
                                        @break
                                    @case('accepted')
                                        @lang('ui.confirmed')
                                        @break
                                    @case('rejected')
                                        @lang('wallet.rejected')
                                        @break
                                    @default
                                        {{ $status }}
                                @endswitch
                             </span>
                        @endif
                        @if(!$amountMin && !$amountMax && !$contact && !$dateFrom && !$dateTo && !$status)
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium rounded-full bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-300">
                                 @lang('wallet.no_filters_applied')
                             </span>
                        @endif
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        wire:click="applyFilters"
                        wire:loading.attr="disabled"
                        wire:target="applyFilters"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white transition bg-blue-500 rounded-xl hover:bg-blue-700 disabled:opacity-60 dark:bg-blue-500 dark:hover:bg-blue-600">
                        <svg wire:loading wire:target="applyFilters" class="size-4 animate-spin" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span wire:loading.remove wire:target="applyFilters">
                             @lang('ui.apply')
                         </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full mt-6 space-y-4" wire:loading.class="opacity-50">
        @forelse($requests as $request)
            <div
                class="p-4 bg-white border shadow-sm rounded-2xl dark:bg-slate-900 border-slate-200 dark:border-slate-800 md:p-6">
                @php
                    $resolvedPurpose = $request->resolvedPurpose();
                    $isAdSubmitReceipt = $request->isAdSubmitPurpose();
                    $isBoostReceipt = $request->isBoostPurpose();
                    $purposeLabel = match ($resolvedPurpose) {
                        \App\Models\Payments\TopUpRequest::PURPOSE_AD_BOOST_PIN => 'ارتقا: پله ('.max(1, (int) ($request->boost_days ?? 1)).' روز)',
                        \App\Models\Payments\TopUpRequest::PURPOSE_AD_BOOST_REPUBLISH => 'ارتقا: نردبان/انتشار مجدد',
                        \App\Models\Payments\TopUpRequest::PURPOSE_AD_BOOST_SPECIAL => 'ارتقا: ویژه',
                        \App\Models\Payments\TopUpRequest::PURPOSE_AD_BOOST_STORY => 'ارتقا: استوری ('.max(1, (int) ($request->boost_days ?? 1)).' روز)',
                        \App\Models\Payments\TopUpRequest::PURPOSE_AD_BOOST_SOCIAL_SHARE => 'ارتقا: انتشار در شبکه‌های اجتماعی',
                        \App\Models\Payments\TopUpRequest::PURPOSE_AD_SUBMIT => 'پرداخت ثبت آگهی',
                        default => 'شارژ کیف پول',
                    };
                @endphp
                <div class="flex flex-col gap-4">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex flex-col gap-1 min-w-[200px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                @lang('wallet.amount')
                            </span>
                            <span class="text-base font-semibold text-slate-700 dark:text-slate-200">
                                {{ number_format($request->amount) }} {{ \App\Helpers\Configs::getCurrency() }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1 min-w-[200px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                @lang('ui.user')
                            </span>
                            @if($request->user)
                                <a href="{{ route('users.edit', $request->user->id) }}"
                                   wire:navigate
                                   class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">
                                    {{ $request->user->name }}
                                </a>
                            @else
                                <span class="text-sm text-slate-400">@lang('ui.no_result')</span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1 min-w-[200px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                @lang('ui.contact_information')
                            </span>
                            @if($request->user)
                                <div class="text-sm text-slate-600 dark:text-slate-300">
                                    <span
                                        class="block">{{ $request->user->mobile ?? $request->user->phone ?? '—' }}</span>
                                    <span class="block text-xs text-slate-400 dark:text-slate-500">
                                        {{ $request->user->email ?? '—' }}
                                    </span>
                                </div>
                            @else
                                <span class="text-sm text-slate-400">—</span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1 min-w-[200px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                @lang('ui.requested_at')
                            </span>
                            <span class="text-sm text-slate-600 dark:text-slate-300">
                                @formatDate($request->created_at)
                            </span>
                        </div>

                        <div class="flex flex-col gap-1 min-w-[200px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                آگهی مرتبط
                            </span>
                            @if($request->ad)
                                <a href="{{ route('ad.edit', ['ad' => $request->ad->slug]) }}"
                                   wire:navigate
                                   class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">
                                    {{ $request->ad->title }}
                                </a>
                            @elseif($request->ad_id)
                                <span class="text-sm text-slate-500 dark:text-slate-400">آگهی حذف شده (ID: {{ $request->ad_id }})</span>
                            @else
                                <span class="text-sm text-slate-400">—</span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1 min-w-[200px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                نوع درخواست
                            </span>
                            <span class="text-sm text-slate-600 dark:text-slate-300">
                                {{ $purposeLabel }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1 min-w-[160px]">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                @lang('tickets.status')
                            </span>
                            @switch($request->status)
                                @case('accepted')
                                    <span
                                        class="inline-flex items-center gap-2 px-2 py-1 text-xs font-medium text-green-600 rounded-full bg-green-500/10 dark:text-green-400">
                                        @lang('ui.confirmed')
                                    </span>
                                    @break
                                @case('rejected')
                                    <span
                                        class="inline-flex items-center gap-2 px-2 py-1 text-xs font-medium rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400">
                                        @lang('wallet.rejected')
                                    </span>
                                    @break
                                @default
                                    <span
                                        class="inline-flex items-center gap-2 px-2 py-1 text-xs font-medium rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400">
                                        @lang('wallet.pending')
                                    </span>
                            @endswitch
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-semibold uppercase text-slate-400 dark:text-slate-500">
                                @lang('wallet.payment_receipt')
                            </span>
                            @if($request->receipt_path)
                                @php
                                    $receiptPath = \Illuminate\Support\Facades\Storage::url($request->receipt_path);
                                    $receiptUrl = $receiptPath;
                                    $receiptUrl = url($receiptUrl);
                                    $isPdfReceipt = strtolower(pathinfo($request->receipt_path, PATHINFO_EXTENSION)) === 'pdf';
                                @endphp
                                <div x-data="{ open: false }" class="flex items-center gap-3">
                                    @if($isPdfReceipt)
                                        <a href="{{ $receiptUrl }}"
                                           target="_blank"
                                           class="inline-flex items-center px-3 py-2 text-xs font-medium text-blue-600 transition rounded-md bg-blue-500/10 dark:text-blue-400 hover:bg-blue-500/20">
                                            مشاهده PDF
                                        </a>
                                    @else
                                        <img src="{{ $receiptUrl }}"
                                             alt="{{ __('wallet.payment_receipt') }}"
                                             class="object-cover w-16 h-16 border rounded-md cursor-pointer border-slate-200 dark:border-slate-700"
                                             @click="open = true">
                                        <button type="button"
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 transition rounded-md bg-blue-500/10 dark:text-blue-400 hover:bg-blue-500/20"
                                                @click="open = true">
                                            @lang('forms.view_media')
                                        </button>
                                    @endif

                                    @if(!$isPdfReceipt)
                                        <div x-show="open"
                                             x-transition
                                             class="fixed inset-0 z-50 flex items-center justify-center px-4 bg-black/60 backdrop-blur-sm"
                                             @click.self="open = false">
                                            <div
                                                class="w-full max-w-4xl p-4 bg-white rounded-lg shadow-xl dark:bg-slate-900">
                                                <div class="flex items-center justify-between mb-4">
                                                    <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                                        @lang('wallet.payment_receipt')
                                                    </h2>
                                                    <button type="button"
                                                            class="px-3 py-1 text-xs font-medium rounded-md text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800"
                                                            @click="open = false">
                                                        @lang('ui.close')
                                                    </button>
                                                </div>
                                                <img src="{{ $receiptUrl }}"
                                                     alt="{{ __('wallet.payment_receipt') }}"
                                                     class="max-h-[70vh] w-full object-contain rounded-md border border-slate-200 dark:border-slate-700">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <span class="text-sm text-slate-400">@lang('ui.no_result')</span>
                            @endif
                        </div>

                        @if($isAdSubmitReceipt)
                            <div class="text-xs text-amber-600 dark:text-amber-400">
                                این رسید مربوط به آگهی است و تایید/رد آن فقط از مدیریت آگهی انجام می‌شود.
                            </div>
                        @endif

                        @if($request->status === 'pending' && !$isAdSubmitReceipt)
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <button wire:click="confirm({{ $request->id }})"
                                        wire:confirm="{{ __('ui.are_you_sure') }}"
                                        class="inline-flex justify-center px-3 py-2 text-xs font-medium text-white transition bg-green-500 rounded-md dark:bg-green-600 hover:bg-green-600 dark:hover:bg-green-500">
                                    @if($isBoostReceipt)
                                        تایید رسید و اعمال ارتقا
                                    @else
                                        @lang('wallet.approve_and_deposit_to_wallet')
                                    @endif
                                </button>
                                <button wire:click="reject({{ $request->id }})"
                                        wire:confirm="{{ __('ui.are_you_sure') }}"
                                        class="inline-flex justify-center px-3 py-2 text-xs font-medium text-white transition rounded-md bg-rose-500 dark:bg-rose-600 hover:bg-rose-600 dark:hover:bg-rose-500">
                                    @lang('wallet.reject_request')
                                </button>
                                <button wire:click="reject_and_remove({{ $request->id }})"
                                        wire:confirm="{{ __('ui.are_you_sure') }}"
                                        class="inline-flex justify-center px-3 py-2 text-xs font-medium transition rounded-md bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-300 dark:hover:bg-slate-600">
                                    @lang('wallet.spam_delete_documents_reject')
                                </button>
                            </div>
                        @elseif($request->status === 'accepted' && !$isAdSubmitReceipt)
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <button wire:click="deleteAccepted({{ $request->id }})"
                                        wire:confirm="{{ __('ui.are_you_sure') }}"
                                        class="inline-flex justify-center px-3 py-2 text-xs font-medium transition rounded-md bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-300 dark:hover:bg-slate-600">
                                    حذف رسید تایید شده
                                </button>
                            </div>
                        @elseif($request->status === 'pending' && $isAdSubmitReceipt)
                            <div class="inline-flex px-3 py-2 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                اقدام از طریق مدیریت آگهی
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div
                class="p-8 text-sm text-center bg-white border border-dashed rounded-lg dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400">
                @lang('ui.no_requests')
            </div>
        @endforelse
    </div>

    <div class="px-4 py-3 mt-6 border-t border-slate-200 dark:border-slate-700">
        {{ $requests->links() }}
    </div>

    <div wire:loading.flex class="fixed inset-0 z-50 bg-black/20 backdrop-blur-sm">
        <div
            class="px-6 py-4 m-auto text-sm font-medium bg-white rounded-lg shadow-lg dark:bg-slate-900 text-slate-600 dark:text-slate-200">
            @lang('ui.processing')
        </div>
    </div>

    <div x-cloak
         x-show="showDeleteOldModal"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center px-4 bg-black/60 backdrop-blur-sm"
         @click.self="showDeleteOldModal = false">
        <div class="w-full max-w-md p-6 bg-white shadow-xl rounded-2xl dark:bg-slate-900">
            <div class="flex items-start gap-3">
                <div class="flex items-center justify-center rounded-full size-11 bg-rose-500/10 text-rose-600 dark:text-rose-300">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">
                        حذف رسیدهای قدیمی
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                        همه رسیدهایی که بیش از یک سال از تاریخ ثبت آن‌ها گذشته باشد حذف می‌شوند. این عملیات غیرقابل بازگشت است.
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button type="button"
                        @click="showDeleteOldModal = false"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700">
                    انصراف
                </button>
                <button type="button"
                        wire:click="deleteOlderThanOneYear"
                        wire:loading.attr="disabled"
                        wire:target="deleteOlderThanOneYear"
                        @click="showDeleteOldModal = false"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteOlderThanOneYear">حذف همه رسیدهای قدیمی</span>
                    <span wire:loading wire:target="deleteOlderThanOneYear">@lang('ui.processing')</span>
                </button>
            </div>
        </div>
    </div>
</div>
