<div class="container mx-auto bg-white rounded-2xl dark:bg-slate-900">
    <div class="px-4 py-8 text-center">
        <div
            class="inline-flex items-center justify-center w-20 h-20 mb-6 rounded-full bg-gradient-to-br from-cyan-500/10 to-blue-500/10">
            <svg class="text-cyan-600 size-10 dark:text-cyan-400" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 8h10M7 12h6m-6 4h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
            </svg>
        </div>
        <h2 class="mb-2 text-2xl font-bold text-slate-900 dark:text-white">خرید برچسب آگهی</h2>
        <p class="mb-6 text-sm text-slate-600 dark:text-slate-400">
            <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
        </p>
    </div>

    @if(empty($availableLabels))
        <div class="mx-4 mb-6">
            <div
                class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300">
                هنوز برچسب فعالی توسط ادمین تعریف نشده است.
            </div>
        </div>
    @else
        <div class="mx-4 mb-6">
            <div class="p-4 border rounded-xl bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                <h3 class="mb-3 text-sm font-semibold text-slate-800 dark:text-slate-100">یک برچسب انتخاب کنید</h3>
                <div class="grid gap-3 md:grid-cols-2">
                    @foreach($availableLabels as $item)
                        @php
                            $isSelected = (string) ($label ?? '') === (string) ($item['id'] ?? '');
                        @endphp
                        <a href="{{ route('ad_labels_boost', ['ad' => $ad, 'label' => $item['id']]) }}"
                           wire:navigate
                           class="relative p-4 transition-all duration-200 border-2 rounded-xl {{ $isSelected ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900' }}">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-10 h-10 rounded-lg bg-cyan-50 dark:bg-cyan-900/30 text-cyan-600 dark:text-cyan-400">
                                    {!! $item['svg'] !!}
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $item['title'] }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ number_format((int) ($item['price'] ?? 0)) }} {{ \App\Helpers\Configs::getCurrency() }}
                                    </p>
                                </div>
                                @if($isSelected)
                                    <span
                                        class="px-2 py-1 text-[10px] font-semibold text-white rounded-lg bg-blue-500">انتخاب شده</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if($label)
            <div class="mx-4 mb-6">
                <div
                    class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>@lang('ads.payable_amount')</span>
                    <span class="font-semibold">{{ number_format((int) $amount) }}</span>
                    <span>{{ \App\Helpers\Configs::getCurrency() }}</span>
                </div>
            </div>

            @php
                $defaultPaymentMethod = $bazaarPayOnlyMode ? 'online' : ($canPay ? 'wallet' : ($canUseOnlinePayment ? 'online' : ''));
            @endphp

            <div x-data="{ selectedPaymentMethod: '{{ $defaultPaymentMethod }}' }" class="px-4">
                @if($canPay || $canUseOnlinePayment)
                    <div
                        class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
                        <label class="block mb-4 text-sm font-medium text-gray-700 dark:text-gray-300">نحوه
                            پرداخت</label>

                        <div class="space-y-3">
                            @if(!$bazaarPayOnlyMode && $canPay)
                                <div @click="selectedPaymentMethod = 'wallet'"
                                     class="group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:shadow-lg"
                                     :class="selectedPaymentMethod === 'wallet' ? 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-900' : ''">
                                    <div class="flex items-center gap-4">
                                        <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M3 7a2 2 0 012-2h11a2 2 0 012 2v1h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M18 10h3v4h-3a2 2 0 110-4z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">پرداخت از
                                                کیف پول</h3>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                                                موجودی
                                                شما: {{ number_format((int) $fullBalance) }} {{ \App\Helpers\Configs::getCurrency() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($canUseOnlinePayment)
                                <div @click="selectedPaymentMethod = 'online'"
                                     class="group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:shadow-lg"
                                     :class="selectedPaymentMethod === 'online' ? 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-900' : ''">
                                    <div class="flex items-center gap-4">
                                        <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">{{ $bazaarPayOnlyMode ? 'پرداخت با بازارپی' : __('ads.online_payment') }}</h3>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="space-y-3 pb-6">
                    @if(!$bazaarPayOnlyMode && $canPay)
                        <button
                            x-show="selectedPaymentMethod === 'wallet'"
                            x-cloak
                            wire:click="useWalletBalance"
                            class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden">
                            <div
                                class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                            <span class="relative z-10">@lang('ads.pay_from_wallet')</span>
                        </button>
                    @endif

                    @if($canUseOnlinePayment)
                        <button
                            x-show="selectedPaymentMethod === 'online'"
                            x-cloak
                            wire:click="directCharge"
                            class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden">
                            <div
                                class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                            <span
                                class="relative z-10">{{ $bazaarPayOnlyMode ? 'پرداخت با بازارپی' : __('ads.online_payment') }}</span>
                        </button>
                    @endif

                    @if(!$canPay && !$canUseOnlinePayment)
                        <div
                            class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                            در حال حاضر روش پرداخت فعالی برای این ارتقا وجود ندارد.
                        </div>
                    @endif

                    <a href="{{ route('ad_boost', ['ad' => $ad]) }}" wire:navigate
                       class="w-full inline-flex items-center justify-center px-6 py-3 font-medium rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-100 transition-all duration-200">
                        بازگشت
                    </a>
                </div>
            </div>
        @endif
    @endif
</div>

