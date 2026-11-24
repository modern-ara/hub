@php
    $base_url = \App\Helpers\Configs::get('use_ftp', 0)
        ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
        : null;
@endphp

<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto max-w-3xl border border-slate-200/70 shadow-sm dark:border-slate-800">
    <div class="mb-4 rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-4 text-center dark:border-slate-800 dark:bg-slate-950/30">
        <div
            class="inline-flex items-center justify-center w-14 h-14 mb-3 shadow-sm rounded-2xl bg-pink-50 ring-1 ring-pink-100 dark:bg-pink-950/30 dark:ring-pink-900/60">
            <svg class="text-pink-600 size-7 dark:text-pink-400" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                <path
                    d="M11.2308 13.92C12.8281 14.5342 13.7901 15.5068 15.0001 17.0001M11.2308 13.92C9.28683 13.1726 7.82495 12.9777 6.50006 13.0001M11.2308 13.92C12.7453 12.2543 13.7409 11.053 17.5001 10.5001"
                    stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                <path d="M10 10H10.001" stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2"></path>
                <circle cx="12" cy="12" r="6" stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"></circle>
                <path
                    d="M22 12C22 13.4222 21.7031 14.7751 21.1679 16M12 22C13.4222 22 14.7751 21.7031 16 21.1679C17.1534 20.664 18.1934 19.9487 19.0711 19.0711M2 12C2 10.5778 2.2969 9.22492 2.83209 8C3.33605 6.84656 4.0513 5.80656 4.92893 4.92893M12 2C10.5778 2 9.22492 2.2969 8 2.83209M8 21.1679C6.84656 20.664 5.80656 19.9487 4.92893 19.0711C4.0513 18.1934 3.33605 17.1534 2.83209 16M15.8321 3C16.9855 3.50396 18.0255 4.21922 18.9032 5.09685C19.7808 5.97447 20.496 7.01447 21 8.16792"
                    stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
        </div>
        <h2 class="mb-1 text-xl font-bold sm:text-2xl text-slate-900 dark:text-white">ثبت استوری آگهی</h2>
        <p class="text-sm text-slate-600 dark:text-slate-400">
            <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
        </p>
    </div>

    <div class="mx-4 mb-6">
        <div
            class="relative p-4 border rounded-xl bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700">
            <div wire:loading.flex wire:target="selectImage"
                 class="absolute inset-0 z-20 items-center justify-center rounded-xl bg-white/70 dark:bg-slate-900/70 backdrop-blur-sm">
                <div
                    class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-blue-700 bg-white border border-blue-200 rounded-lg dark:bg-slate-800 dark:border-slate-700 dark:text-blue-300">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"
                                class="opacity-25"></circle>
                        <path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3"
                              stroke-linecap="round"></path>
                    </svg>
                    در حال بارگذاری...
                </div>
            </div>
            <h3 class="mb-3 text-sm font-semibold text-slate-800 dark:text-slate-100">تصویر استوری را انتخاب کنید</h3>
            @php
                $selectedImage = collect($adImages)->firstWhere('id', (int) $selectedImageId);
                $selectedImageUrl = $selectedImage
                    ? ($selectedImage['url'] ?? ($base_url ? ($base_url . '/' . ltrim((string)($selectedImage['path'] ?? ''), '/')) : null))
                    : null;
            @endphp

            @if($selectedImage && $selectedImageUrl)
                <div class="mb-4">
                    <div
                        class="relative mx-auto overflow-hidden border-2 border-blue-500 rounded-xl ring-2 ring-blue-300 dark:ring-blue-800 aspect-[9/16] w-28 sm:w-32 md:w-36">
                        <img src="{{ $selectedImageUrl }}" alt="selected story image"
                             class="object-cover w-full h-full">
                        <span
                            class="absolute px-2 py-1 text-xs font-semibold text-white rounded-lg top-2 right-2 bg-blue-500">انتخاب شده</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-5 gap-2 sm:grid-cols-6 md:grid-cols-8">
                @foreach($adImages as $image)
                    @php
                        $imageUrl = $image['url'] ?? ($base_url ? ($base_url . '/' . ltrim((string)($image['path'] ?? ''), '/')) : null);
                    @endphp
                    <button type="button"
                            wire:click="selectImage({{ $image['id'] }})"
                            class="relative overflow-hidden border-2 rounded-lg aspect-[9/16] bg-slate-100 dark:bg-slate-700 transition-all duration-200 {{ (int)$selectedImageId === (int)$image['id'] ? 'border-blue-500 ring-2 ring-blue-300 dark:ring-blue-800' : 'border-slate-200 dark:border-slate-600' }}">
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" alt="ad image {{ $loop->iteration }}"
                                 class="object-cover w-full h-full">
                        @endif
                        @if((int)$selectedImageId === (int)$image['id'])
                            <span
                                class="absolute px-1.5 py-0.5 text-[10px] font-semibold text-white rounded-md top-1 right-1 bg-blue-500">✓</span>
                        @endif
                    </button>
                @endforeach
            </div>
            <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                همین تصویر بعد از پرداخت در استوری‌های صفحه اصلی نمایش داده می‌شود.
            </p>
        </div>
    </div>

    <div class="mx-4 mb-6">
        <div class="p-4 border rounded-xl bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700">
            <h3 class="mb-3 text-sm font-semibold text-slate-800 dark:text-slate-100">مدت نمایش استوری</h3>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                @foreach($durationOptions as $value => $label)
                    @php
                        $discountPercent = (int) ($durationDiscounts[$value] ?? 0);
                    @endphp
                    <button type="button"
                            wire:click="selectDuration({{ $value }})"
                            class="px-3 py-2 text-sm font-medium border rounded-lg transition-all duration-200 {{ (int)$days === (int)$value ? 'border-blue-500 bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-600' : 'border-slate-200 bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:border-slate-600' }}">
                        <span>{{ $label }}</span>
                        @if($discountPercent > 0)
                            <span
                                class="inline-block px-1.5 py-0.5 mr-1 text-[10px] font-semibold text-green-700 bg-green-100 rounded dark:bg-green-900/30 dark:text-green-300">
                                {{ $discountPercent }}٪ تخفیف
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                قیمت نهایی بر اساس تعداد روز انتخابی محاسبه می‌شود.
            </p>
        </div>
    </div>

    @if($quota)
        <div class="mx-4 mb-6">
            <div
                class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300"
                wire:loading.class="blur-sm">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>پرداخت از سهمیه استوری اشتراک</span>
                <span class="font-semibold">({{ number_format((int) $quota) }} روز سهمیه باقی مانده)</span>
            </div>
        </div>
    @else
        <div class="mx-4 mb-6 space-y-4">
            <div
                class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300">
                @php
                    $baseStoryPrice = (int) \App\Helpers\Configs::get('story_price', 20000);
                    $grossAmount = $baseStoryPrice * max(1, (int) $days);
                    $discountPercent = (int) ($durationDiscounts[(int) $days] ?? 0);
                @endphp
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>@lang('ads.payable_amount')</span>
                @if($discountPercent > 0)
                    <span class="text-xs line-through opacity-70">{{ number_format($grossAmount) }}</span>
                @endif
                <span class="font-semibold">{{ number_format($amount) }}</span>
                @if($discountPercent > 0)
                    <span
                        class="px-1.5 py-0.5 text-[10px] font-semibold text-green-700 bg-green-100 rounded dark:bg-green-900/30 dark:text-green-300">
                        {{ $discountPercent }}٪ تخفیف
                    </span>
                @endif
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
            <div
                class="p-3 mb-4 border bg-slate-50/70 border-slate-200 rounded-2xl dark:bg-slate-800/70 dark:border-slate-700">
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
                <div class="text-xs sm:text-sm text-blue-800 dark:text-blue-200 mb-2">
                    {!! \App\Helpers\Configs::get('top_up_description') !!}
                </div>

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
                            <textarea wire:model="receiptDescription"
                                      rows="3"
                                      class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200"
                                      placeholder="مثال: واریز بابت استوری آگهی"></textarea>
                            @error('receiptDescription')
                            <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">رسید
                                پرداخت</label>
                            <input type="file"
                                   wire:model="receiptPhoto"
                                   accept="image/*,.pdf"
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
                    aria-label="پرداخت با {{ $requiredStars }} امتیاز"
                    class="group relative w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl transition-all duration-200 overflow-hidden">
                    <div
                        class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                    <span class="relative z-10">
                        @lang('ads.use_stars')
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
                    پرداخت از سهمیه استوری اشتراک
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
                        <span class="relative z-10">@lang('ads.pay_from_wallet')</span>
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
