<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto max-w-3xl border border-slate-200/70 shadow-sm dark:border-slate-800">
    <div class="mb-4 rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-4 text-center dark:border-slate-800 dark:bg-slate-950/30">
        <div class="inline-flex items-center justify-center w-14 h-14 mb-3 shadow-sm rounded-2xl bg-sky-50 ring-1 ring-sky-100 dark:bg-sky-950/30 dark:ring-sky-900/60">
            <svg class="text-blue-600 size-7 dark:text-blue-400" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 6V12L16 14" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="CurrentColor" stroke-width="1.5"></path>
            </svg>
        </div>
        <h2 class="mb-1 text-xl font-bold sm:text-2xl text-slate-900 dark:text-white">@lang('ads.renew_ad_title')</h2>
        <p class="mb-2 text-sm text-slate-600 dark:text-slate-400">
            <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
        </p>
        @if($ad->expired_at)
            <p class="text-xs text-slate-500 dark:text-slate-400">
                @lang('ads.current_ad_expiry') {{ verta($ad->expired_at)->format('Y/m/d H:i') }}
            </p>
        @endif
    </div>

    @if($quota)
        <div class="mx-4 mb-6">
            <div class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300" wire:loading.class="blur-sm">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>پرداخت از سهمیه باقی مانده اشتراک</span>
                <span class="font-semibold">({{ number_format((int) $quota) }} سهمیه باقی مانده)</span>
            </div>
        </div>
    @else
        <div class="mx-4 mb-6 space-y-4">
            <div class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>@lang('ads.payable_amount')</span>
                <span class="font-semibold">{{ number_format($amount) }}</span>
            </div>
        </div>
    @endif

    @php
        $defaultPaymentMethod = $bazaarPayOnlyMode
            ? 'online'
            : (($canPay && $amount)
            ? 'wallet'
            : ($canUseOnlinePayment ? 'online' : (($showReceiptOption || $hasReceiptUnderReview) ? 'receipt' : '')));
        $onlinePaymentTitle = $bazaarPayOnlyMode ? 'پرداخت با بازارپی' : __('ads.online_payment');
        $onlinePaymentDescription = $bazaarPayOnlyMode ? 'پرداخت از طریق کیف پول بازارپی' : 'پرداخت سریع و امن از طریق درگاه بانکی';
    @endphp

    <div x-data="{ selectedPaymentMethod: '{{ $defaultPaymentMethod }}' }" class="px-4">
        @if(!$quota && ($canPay || $canUseOnlinePayment || $showReceiptOption || $hasReceiptUnderReview))
            <div class="p-3 mb-4 border bg-slate-50/70 border-slate-200 rounded-2xl dark:bg-slate-800/70 dark:border-slate-700">
                <label class="block mb-3 text-sm font-bold text-slate-900 dark:text-slate-100">
                    نحوه پرداخت
                </label>

                <div class="space-y-2">
                    @if(!$bazaarPayOnlyMode && $canPay && $amount)
                        <div @click="selectedPaymentMethod = 'wallet'"
                             class="group relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/50 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20"
                             :class="selectedPaymentMethod === 'wallet' ? 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900' : ''">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white dark:bg-blue-600">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h11a2 2 0 012 2v1h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 10h3v4h-3a2 2 0 110-4z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">پرداخت از کیف پول</h3>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">
                                        کسر مستقیم مبلغ از موجودی کیف پول - موجودی شما: {{ number_format($fullBalance) }} {{ \App\Helpers\Configs::getCurrency() }}
                                    </p>
                                </div>
                                <div class="order-first h-5 w-5 shrink-0 rounded-full border flex items-center justify-center transition-all duration-200"
                                     :class="selectedPaymentMethod === 'wallet' ? 'border-blue-600 bg-blue-600' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                    <div class="w-2 h-2 rounded-full transition-all duration-200"
                                         :class="selectedPaymentMethod === 'wallet' ? 'bg-white' : 'bg-transparent'"></div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($canUseOnlinePayment)
                        <div @click="selectedPaymentMethod = 'online'"
                             class="group relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/50 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20"
                             :class="selectedPaymentMethod === 'online' ? 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900' : ''">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white dark:bg-blue-600">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">{{ $onlinePaymentTitle }}</h3>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">{{ $onlinePaymentDescription }}</p>
                                </div>
                                <div class="order-first h-5 w-5 shrink-0 rounded-full border flex items-center justify-center transition-all duration-200"
                                     :class="selectedPaymentMethod === 'online' ? 'border-blue-600 bg-blue-600' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                    <div class="w-2 h-2 rounded-full transition-all duration-200"
                                         :class="selectedPaymentMethod === 'online' ? 'bg-white' : 'bg-transparent'"></div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(!$bazaarPayOnlyMode && ($showReceiptOption || $hasReceiptUnderReview))
                        <div @click="selectedPaymentMethod = 'receipt'"
                             class="group relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/50 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20"
                             :class="selectedPaymentMethod === 'receipt' ? 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900' : ''">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white dark:bg-blue-600">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">پرداخت به حساب و ارسال رسید</h3>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">واریز دستی و ارسال تصویر رسید</p>
                                </div>
                                <div class="order-first h-5 w-5 shrink-0 rounded-full border flex items-center justify-center transition-all duration-200"
                                     :class="selectedPaymentMethod === 'receipt' ? 'border-blue-600 bg-blue-600' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                    <div class="w-2 h-2 rounded-full transition-all duration-200"
                                         :class="selectedPaymentMethod === 'receipt' ? 'bg-white' : 'bg-transparent'"></div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if(!$bazaarPayOnlyMode && !$quota && ($showReceiptOption || $hasReceiptUnderReview))
            <div x-show="selectedPaymentMethod === 'receipt'" x-cloak class="p-3 mb-4 border bg-slate-50/70 border-slate-200 rounded-2xl dark:bg-slate-800/70 dark:border-slate-700">
                <h3 class="mb-2 text-lg font-semibold text-slate-900 dark:text-slate-100">ثبت رسید پرداخت تمدید</h3>
                <p class="mb-4 text-sm text-slate-600 dark:text-slate-300">لطفا مبلغ را واریز کرده و رسید را همینجا بارگذاری کنید.</p>
                <div class="text-xs sm:text-sm text-blue-800 dark:text-blue-200 mb-2">
                    {!! \App\Helpers\Configs::get('top_up_description') !!}
                </div>

                @if($hasReceiptUnderReview)
                    <div class="p-4 text-sm border rounded-xl bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-700 dark:text-amber-300">
                        رسید این ارتقا ثبت شده و در انتظار تایید مدیر است.
                    </div>
                @else
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">مبلغ</label>
                            <input type="text"
                                   value="{{ number_format($amount) }} {{ \App\Helpers\Configs::getCurrency() }}"
                                   class="w-full px-4 py-3 text-sm border rounded-xl bg-slate-50 border-slate-200 text-slate-700 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-200"
                                   disabled>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">توضیحات پرداخت</label>
                            <textarea wire:model="receiptDescription"
                                      rows="3"
                                      class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200"
                                      placeholder="مثال: واریز بابت تمدید آگهی"></textarea>
                            @error('receiptDescription')
                            <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">رسید پرداخت</label>
                            <input type="file"
                                   wire:model="receiptPhoto"
                                   accept="image/*,.pdf"
                                   class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200">
                            @error('receiptPhoto')
                            <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                            <div wire:loading wire:target="receiptPhoto" class="mt-2 text-xs text-blue-500">در حال آپلود...</div>
                        </div>

                        @if($this->receipt_photo_preview && strtolower($this->receiptPhoto->getClientOriginalExtension()) !== 'pdf')
                            <div class="p-2 border rounded-xl border-slate-200 dark:border-slate-700">
                                <img src="{{ $this->receipt_photo_preview }}" alt="receipt preview"
                                     class="w-full h-auto max-h-72 object-contain rounded-lg">
                            </div>
                        @endif

                        @if($this->receiptPhoto && strtolower($this->receiptPhoto->getClientOriginalExtension()) === 'pdf')
                            <div class="p-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                                فایل PDF انتخاب شد: {{ $this->receiptPhoto->getClientOriginalName() }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <div class="space-y-2 pb-2">
            @if(!$bazaarPayOnlyMode && !$receiptOnlyMode && $requiredStars)
                <button
                    wire:click="useStars"
                    class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                    <div class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                    <span class="relative z-10">
                        @lang('ads.use_stars')
                        <span class="inline-block px-3 py-1 ml-2 text-sm rounded-full bg-white/20">{{ $requiredStars }}</span>
                    </span>
                </button>
            @endif

            @if($receiptOnlyMode && !$hasReceiptUnderReview)
                <div class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                    برای این ارتقا یک رسید ثبت شده و تا زمان بررسی، امکان انتخاب روش پرداخت دیگر وجود ندارد.
                </div>
            @elseif($quota)
                <button class="w-full px-5 py-3.5 font-semibold text-white transition-all duration-200 bg-blue-600 rounded-xl hover:bg-blue-700" wire:click="useQuota">
                    پرداخت از سهمیه باقی مانده اشتراک
                </button>
            @else
                @if(!$bazaarPayOnlyMode && $canPay && $amount)
                    <button
                        x-show="selectedPaymentMethod === 'wallet'"
                        x-cloak
                        wire:click="use_wallet_balance"
                        class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                        <div class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10">@lang('ads.pay_from_wallet')</span>
                    </button>
                @endif

                @if($canUseOnlinePayment)
                    <button
                        x-show="selectedPaymentMethod === 'online'"
                        x-cloak
                        wire:click="directCharge"
                        class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                        <div class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10">{{ $onlinePaymentTitle }}</span>
                    </button>
                @endif

                @if(!$bazaarPayOnlyMode && (($showReceiptOption || $hasReceiptUnderReview) && !$hasReceiptUnderReview))
                    <button
                        x-show="selectedPaymentMethod === 'receipt'"
                        x-cloak
                        wire:click="submitReceipt"
                        wire:loading.attr="disabled"
                        wire:target="submitReceipt,receiptPhoto"
                        @if($hasWalletBalance) disabled @endif
                        class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden disabled:opacity-60 disabled:cursor-not-allowed">
                        <div class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10">ثبت رسید و ارسال برای بررسی</span>
                    </button>
                    @if($hasWalletBalance)
                        <div x-show="selectedPaymentMethod === 'receipt'" x-cloak class="text-xs text-amber-600 dark:text-amber-400">
                            به دلیل داشتن موجودی کیف پول، ارسال رسید برای این ارتقا غیرفعال است.
                        </div>
                    @endif
                @endif

                @if(!$canPay && !$canUseOnlinePayment && !($showReceiptOption || $hasReceiptUnderReview))
                    <div class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                        در حال حاضر روش پرداخت فعالی برای این ارتقا وجود ندارد.
                    </div>
                @endif
            @endif
            <a href="{{ route('ad_boost', ['ad' => $ad]) }}" wire:navigate
               class="w-full inline-flex items-center justify-center px-5 py-3 font-medium rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 ring-1 ring-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-100 dark:ring-slate-700 transition-all duration-200">
                بازگشت
            </a>
        </div>
    </div>
</div>
