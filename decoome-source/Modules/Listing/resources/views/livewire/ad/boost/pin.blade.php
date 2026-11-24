<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto max-w-3xl border border-slate-200/70 shadow-sm dark:border-slate-800">
    <div class="mb-4 rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-4 text-center dark:border-slate-800 dark:bg-slate-950/30">
        <div
            class="inline-flex items-center justify-center w-14 h-14 mb-3 shadow-sm rounded-2xl bg-violet-50 ring-1 ring-violet-100 dark:bg-violet-950/30 dark:ring-violet-900/60">
            <svg class="text-purple-600 size-7 dark:text-purple-400" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M17.1218 1.87023C15.7573 0.505682 13.4779 0.76575 12.4558 2.40261L9.61062 6.95916C9.61033 6.95965 9.60913 6.96167 9.6038 6.96549C9.59728 6.97016 9.58336 6.97822 9.56001 6.9848C9.50899 6.99916 9.44234 6.99805 9.38281 6.97599C8.41173 6.61599 6.74483 6.22052 5.01389 6.87251C4.08132 7.22378 3.61596 8.03222 3.56525 8.85243C3.51687 9.63502 3.83293 10.4395 4.41425 11.0208L7.94975 14.5563L1.26973 21.2363C0.879206 21.6269 0.879206 22.26 1.26973 22.6506C1.66025 23.0411 2.29342 23.0411 2.68394 22.6506L9.36397 15.9705L12.8995 19.5061C13.4808 20.0874 14.2853 20.4035 15.0679 20.3551C15.8881 20.3044 16.6966 19.839 17.0478 18.9065C17.6998 17.1755 17.3043 15.5086 16.9444 14.5375C16.9223 14.478 16.9212 14.4114 16.9355 14.3603C16.9421 14.337 16.9502 14.3231 16.9549 14.3165C16.9587 14.3112 16.9606 14.31 16.9611 14.3098L21.5177 11.4645C23.1546 10.4424 23.4147 8.16307 22.0501 6.79853L17.1218 1.87023ZM14.1523 3.46191C14.493 2.91629 15.2528 2.8296 15.7076 3.28445L20.6359 8.21274C21.0907 8.66759 21.0041 9.42737 20.4584 9.76806L15.9019 12.6133C14.9572 13.2032 14.7469 14.3637 15.0691 15.2327C15.3549 16.0037 15.5829 17.1217 15.1762 18.2015C15.1484 18.2752 15.1175 18.3018 15.0985 18.3149C15.0743 18.3316 15.0266 18.3538 14.9445 18.3589C14.767 18.3699 14.5135 18.2916 14.3137 18.0919L5.82846 9.6066C5.62872 9.40686 5.55046 9.15333 5.56144 8.97583C5.56651 8.8937 5.58877 8.84605 5.60548 8.82181C5.61855 8.80285 5.64516 8.7719 5.71886 8.74414C6.79869 8.33741 7.91661 8.56545 8.68762 8.85128C9.55668 9.17345 10.7171 8.96318 11.3071 8.01845L14.1523 3.46191Z"
                          fill="CurrentColor"></path>
                </g>
            </svg>
        </div>
        <h2 class="mb-1 text-xl font-bold sm:text-2xl text-slate-900 dark:text-white">@lang('ads.pin_ad_title')</h2>
        <p class="text-sm text-slate-600 dark:text-slate-400">
            <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
        </p>
    </div>

    @if(count($this->is_pinned_before))
        <div class="mx-4 mb-6">
            <div
                class="p-4 border border-orange-200 rounded-xl bg-orange-50 dark:bg-orange-900/20 dark:border-orange-800">
                <div class="flex items-start gap-3">
                    <svg class="flex-shrink-0 mt-0.5 size-5 text-orange-600 dark:text-orange-400" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex-1 text-sm text-orange-700 dark:text-orange-300">
                        <p class="mb-1 font-medium">@lang('wallet.previously_pinned_note')</p>
                        <p class="text-xs">
                            @lang('wallet.pin_end_time') :
                            <span style="direction: rtl"
                                  class="font-semibold">{{ Verta($this->is_pinned_before[0]->expire_at)->format('H:i - Y/m/d ') }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div x-data="{ activeTab: '{{ $days ?? 1 }}' }" class="px-4 mb-4">
        <div class="grid grid-cols-3 gap-2">
            <div @click="activeTab = '1'; $wire.days = '1'; $wire.$refresh()"
                 :class="{ 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900': activeTab === '1' || $wire.days == 1 }"
                 class="relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 text-center transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/60 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20">
                <div class="text-center">
                    <h3 class="mb-1 text-sm font-bold text-slate-900 dark:text-white">@lang('ads.one_day')</h3>
                    <div>
                        <span
                            class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">{{ number_format(\App\Helpers\Configs::get('Pin_price', '2000') * 1) }}</span>
                        <span
                            class="block text-[11px] text-slate-500 dark:text-slate-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>
            </div>

            <div @click="activeTab = '3'; $wire.days = '3'; $wire.$refresh()"
                 :class="{ 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900': activeTab === '3' || $wire.days == 3 }"
                 class="relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 text-center transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/60 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20">
                <div class="text-center">
                    <h3 class="mb-1 text-sm font-bold text-slate-900 dark:text-white">@lang('ads.three_days')</h3>
                    <div>
                        <span
                            class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">{{ number_format(\App\Helpers\Configs::get('Pin_price', '2000') * 3) }}</span>
                        <span
                            class="block text-[11px] text-slate-500 dark:text-slate-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>
            </div>

            <div @click="activeTab = '7'; $wire.days = '7'; $wire.$refresh()"
                 :class="{ 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900': activeTab === '7' || $wire.days == 7 }"
                 class="relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 text-center transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/60 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20">
                <div class="text-center">
                    @if(\App\Helpers\Configs::get('popular_text'))
                        <div
                            class="inline-block px-2 py-0.5 mb-1 text-[10px] font-semibold text-blue-700 bg-blue-100 rounded-full dark:text-blue-300 dark:bg-blue-900/30">{{ \App\Helpers\Configs::get('popular_text') }}</div>
                    @endif
                    <h3 class="mb-1 text-sm font-bold text-slate-900 dark:text-white">@lang('ads.one_week')</h3>
                    <div>
                        <span
                            class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">{{ number_format(\App\Helpers\Configs::get('Pin_price', '2000') * 7) }}</span>
                        <span
                            class="block text-[11px] text-slate-500 dark:text-slate-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($quota)
        <div class="mx-4 mb-6">
            <div
                class="flex items-center justify-center gap-2 p-4 border rounded-xl bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300"
                wire:loading.class="blur-sm">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>پرداخت از سهمیه باقی مانده اشتراک</span>
                <span class="font-semibold">({{ number_format((int) $quota) }} روز سهمیه باقی مانده)</span>
            </div>
        </div>
    @else
        <div class="mx-4 mb-6 space-y-4">
            <div class="p-5 border rounded-xl bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-600">
                <div class="flex items-center justify-between">
                    <div>
                        <span
                            class="text-sm font-medium text-slate-700 dark:text-slate-300">@lang('ads.payable_amount')</span>
                    </div>
                    <div class="text-right">
                        <div
                            class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format(\App\Helpers\Configs::get('Pin_price', '2000') * $days) }}</div>
                        <div
                            class="text-xs text-slate-500 dark:text-slate-400">{{ \App\Helpers\Configs::getCurrency() }}</div>
                    </div>
                </div>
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

    <div x-data="{ selectedPaymentMethod: '{{ $defaultPaymentMethod }}' }" class="px-4 pb-6">
        @if(!$quota && ($canPay || $canUseOnlinePayment || $showReceiptOption || $hasReceiptUnderReview))
            <div
                class="p-3 mb-4 border bg-slate-50/70 border-slate-200 rounded-2xl dark:bg-slate-800/70 dark:border-slate-700">
                <label class="block mb-3 text-sm font-bold text-slate-900 dark:text-slate-100">نحوه پرداخت</label>
                <div class="space-y-2">
                    @if(!$bazaarPayOnlyMode && $canPay && $amount)
                        <div @click="selectedPaymentMethod = 'wallet'"
                             class="group relative cursor-pointer rounded-xl border border-slate-200 bg-white p-3 transition-all duration-200 hover:border-blue-300 hover:bg-blue-50/50 dark:border-slate-700 dark:bg-slate-900/70 dark:hover:border-blue-700 dark:hover:bg-blue-950/20"
                             :class="selectedPaymentMethod === 'wallet' ? 'border-blue-500 bg-white ring-2 ring-blue-500/15 dark:border-blue-500 dark:bg-slate-900' : ''">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white dark:bg-blue-600">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 7a2 2 0 012-2h11a2 2 0 012 2v1h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M18 10h3v4h-3a2 2 0 110-4z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">پرداخت از کیف
                                        پول</h3>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">
                                        کسر مستقیم مبلغ از موجودی کیف پول - موجودی
                                        شما: {{ number_format($fullBalance) }} {{ \App\Helpers\Configs::getCurrency() }}
                                    </p>
                                </div>
                                <div
                                    class="order-first h-5 w-5 shrink-0 rounded-full border flex items-center justify-center transition-all duration-200"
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
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">{{ $onlinePaymentTitle }}</h3>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">{{ $onlinePaymentDescription }}</p>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">پرداخت سریع و امن از
                                        طریق درگاه بانکی</p>
                                </div>
                                <div
                                    class="order-first h-5 w-5 shrink-0 rounded-full border flex items-center justify-center transition-all duration-200"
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
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">پرداخت به حساب و
                                        ارسال رسید</h3>
                                    <p class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-400">واریز دستی و ارسال
                                        تصویر رسید</p>
                                </div>
                                <div
                                    class="order-first h-5 w-5 shrink-0 rounded-full border flex items-center justify-center transition-all duration-200"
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
            <div x-show="selectedPaymentMethod === 'receipt'" x-cloak
                 class="p-3 mb-4 border bg-slate-50/70 border-slate-200 rounded-2xl dark:bg-slate-800/70 dark:border-slate-700">
                <h3 class="mb-2 text-lg font-semibold text-slate-900 dark:text-slate-100">ثبت رسید پرداخت ارتقا</h3>
                <p class="mb-4 text-sm text-slate-600 dark:text-slate-300">لطفا مبلغ را واریز کرده و رسید را همینجا
                    بارگذاری کنید.</p>
                <div
                    class="text-xs sm:text-sm text-blue-800 dark:text-blue-200 mb-2">{!! \App\Helpers\Configs::get('top_up_description') !!}</div>

                @if($hasReceiptUnderReview)
                    <div
                        class="p-4 text-sm border rounded-xl bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-700 dark:text-amber-300">
                        رسید این ارتقا ثبت شده و در انتظار تایید مدیر است.
                    </div>
                @else
                    <div class="space-y-4">
                        <div>
                            <label
                                class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">مبلغ</label>
                            <input type="text"
                                   value="{{ number_format($amount) }} {{ \App\Helpers\Configs::getCurrency() }}"
                                   class="w-full px-4 py-3 text-sm border rounded-xl bg-slate-50 border-slate-200 text-slate-700 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-200"
                                   disabled>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">توضیحات
                                پرداخت</label>
                            <textarea wire:model="receiptDescription" rows="3"
                                      class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200"
                                      placeholder="مثال: واریز بابت پله آگهی"></textarea>
                            @error('receiptDescription')
                            <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">رسید
                                پرداخت</label>
                            <input type="file" wire:model="receiptPhoto" accept="image/*,.pdf"
                                   class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200">
                            @error('receiptPhoto')
                            <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                            <div wire:loading wire:target="receiptPhoto" class="mt-2 text-xs text-blue-500">در حال
                                آپلود...
                            </div>
                        </div>

                        @if($this->receipt_photo_preview && strtolower($this->receiptPhoto->getClientOriginalExtension()) !== 'pdf')
                            <div class="p-2 border rounded-xl border-slate-200 dark:border-slate-700">
                                <img src="{{ $this->receipt_photo_preview }}" alt="receipt preview"
                                     class="w-full h-auto max-h-72 object-contain rounded-lg">
                            </div>
                        @endif

                        @if($this->receiptPhoto && strtolower($this->receiptPhoto->getClientOriginalExtension()) === 'pdf')
                            <div
                                class="p-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                                فایل PDF انتخاب شد: {{ $this->receiptPhoto->getClientOriginalName() }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <div class="space-y-2 pb-2">
            @if(!$receiptOnlyMode && $requiredStars)
                <button
                    wire:click="useStars"
                    class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                    <div
                        class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                    <span class="relative z-10">
                        @lang('ads.use_stars_button')
                        <span
                            class="inline-block px-3 py-1 ml-2 text-sm rounded-full bg-white/20">{{ $requiredStars }}</span>
                    </span>
                </button>
            @endif

            @if($receiptOnlyMode && !$hasReceiptUnderReview)
                <div
                    class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                    برای این ارتقا یک رسید ثبت شده و تا زمان بررسی، امکان انتخاب روش پرداخت دیگر وجود ندارد.
                </div>
            @elseif($quota)
                <button
                    class="w-full px-5 py-3.5 font-semibold text-white transition-all duration-200 bg-blue-600 rounded-xl hover:bg-blue-700"
                    wire:click="useQuota">
                    پرداخت از سهمیه باقی مانده اشتراک
                </button>
            @else
                @if(!$bazaarPayOnlyMode && $canPay && $amount)
                    <button
                        x-show="selectedPaymentMethod === 'wallet'"
                        x-cloak
                        wire:click="use_wallet_balance"
                        class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10">@lang('ads.pay_from_wallet_button')</span>
                    </button>
                @endif

                @if($canUseOnlinePayment)
                    <button
                        x-show="selectedPaymentMethod === 'online'"
                        x-cloak
                        wire:click="directCharge"
                        class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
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
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10">ثبت رسید و ارسال برای بررسی</span>
                    </button>
                    @if($hasWalletBalance)
                        <div x-show="selectedPaymentMethod === 'receipt'" x-cloak
                             class="text-xs text-amber-600 dark:text-amber-400">
                            به دلیل داشتن موجودی کیف پول، ارسال رسید برای این ارتقا غیرفعال است.
                        </div>
                    @endif
                @endif

                @if(!$canPay && !$canUseOnlinePayment && !($showReceiptOption || $hasReceiptUnderReview))
                    <div
                        class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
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
