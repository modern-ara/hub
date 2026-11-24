<div class="container mx-auto">
    <div wire:init="get_details()" class="">

        @php
            $sample_notes = \Illuminate\Support\Facades\DB::table('sample_notes')->where('type' , 'note')->get();
            $discountPercent = 0;
            $hasActiveDiscount = false;
            $discountedPrice = null;
            $discountTimePercent = null;
            $discountTimeColorClass = 'bg-rose-500';
            $discountEndAtIso = null;
            $inventoryRemainingLabel = null;
            $inventoryBarPercent = null;
            $inventoryBarColorClass = 'bg-gradient-to-r from-amber-300 via-orange-400 to-orange-500';
        @endphp

        @push('scripts')
            @if($ad->thumb)
                <script
                    src="/assets/js/venobox.min.js"></script>
            @endif

            @if($ad->location)
                <script
                    src="/assets/js/leaflet.js"></script>
                <script
                    src="/assets/js/z.leaflet-gesture-handling.min.js"></script>
            @endif

            <script>
                (function () {
                    if (window.__discountCountdownDataReady) return;
                    window.__discountCountdownDataReady = true;

                    window.discountCountdownData = function (endAtIso) {
                        return {
                            endAtIso: endAtIso,
                            days: '00',
                            hours: '00',
                            minutes: '00',
                            seconds: '00',
                            expired: false,
                            timer: null,
                            init() {
                                this.tick();
                                this.timer = setInterval(() => this.tick(), 1000);
                            },
                            setZero() {
                                this.days = '00';
                                this.hours = '00';
                                this.minutes = '00';
                                this.seconds = '00';
                                this.expired = true;
                            },
                            tick() {
                                if (!this.endAtIso) {
                                    this.setZero();
                                    return;
                                }

                                const endTs = new Date(this.endAtIso).getTime();
                                const diff = endTs - Date.now();

                                if (diff <= 0) {
                                    this.setZero();
                                    if (this.timer) clearInterval(this.timer);
                                    this.timer = null;
                                    return;
                                }

                                this.expired = false;
                                const totalSeconds = Math.floor(diff / 1000);
                                const days = Math.floor(totalSeconds / 86400);
                                const hours = Math.floor((totalSeconds % 86400) / 3600);
                                const minutes = Math.floor((totalSeconds % 3600) / 60);
                                const seconds = totalSeconds % 60;

                                this.days = String(days).padStart(2, '0');
                                this.hours = String(hours).padStart(2, '0');
                                this.minutes = String(minutes).padStart(2, '0');
                                this.seconds = String(seconds).padStart(2, '0');
                            }
                        };
                    };
                })();
            </script>
        @endpush
        @if($init)
            @php

                $ad->price = intval($ad->price);
                $globalSecurePayment = \App\Helpers\Configs::get('global_secure_payment', 0);
                $pricingModule = \App\Helpers\Configs::get('Pricing_module', 0);
                $maxAmount = \App\Helpers\Configs::get('secure_payment_maximum_amount', 20000000);
                $minAmount = \App\Helpers\Configs::get('secure_payment_minimum_amount', 0);
                $adBadges = $ad->badges ? json_decode($ad->badges, true) : null;
                $hasSecurePaymentBadge = is_array($adBadges) && in_array('SecurePayment', $adBadges, true);

                $condition1 = $globalSecurePayment
                    && ($ad->price || ($pricingModule && $ad->pricing))
                    && $ad->price
                    && $ad->price <= $maxAmount
                    && $ad->price >= $minAmount;

                $condition2 = ($pricingModule && $ad->pricing)
                    && (($ad->badges && $hasSecurePaymentBadge) || $globalSecurePayment);

                $condition3 = $ad->price
                    && $ad->badges
                    && $hasSecurePaymentBadge
                    && $ad->price <= $maxAmount
                    && $ad->price >= $minAmount;

                $allow_secure_payment = $condition1 || $condition2 || $condition3;
                $isOutOfStock = $ad->status === 'out_of_stock';

                    $discountPercent = 0;
                    $hasActiveDiscount = false;
                    $discountedPrice = null;
                    $discountTimePercent = null;
                    $discountTimeColorClass = 'bg-rose-500';
                    $discountEndAtIso = null;
                    $inventoryRemainingLabel = null;
                    $inventoryBarPercent = null;
                    $inventoryBarColorClass = 'bg-gradient-to-r from-amber-300 via-orange-400 to-orange-500';

                    if (
                        $hasActiveDiscount
                        && is_numeric($ad->discount_inventory)
                        && (int) $ad->discount_inventory > 0
                    ) {
                        $discountInventoryTotal = max(0, (int) $ad->discount_inventory);
                        $soldCount = max(0, (int) ($ad->purchased_count ?? 0));
                        $discountInventoryRemaining = max(0, $discountInventoryTotal - $soldCount);
                        $stockCount = max(0, (int) ($ad->inventory ?? 0));
                        $inventoryRemainingLabel = 'موجودی انبار: '.number_format($stockCount).' | باقی‌مانده تخفیف: '.number_format($discountInventoryRemaining);
                        $inventoryBarPercent = $discountInventoryTotal > 0
                            ? (int) round(min(100, max(0, ($discountInventoryRemaining / $discountInventoryTotal) * 100)))
                            : 0;

                        if ($inventoryBarPercent <= 20) {
                            $inventoryBarColorClass = 'bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500';
                        } elseif ($inventoryBarPercent <= 50) {
                            $inventoryBarColorClass = 'bg-gradient-to-r from-amber-300 via-orange-400 to-orange-600';
                        }
                    }

                    if (is_numeric($ad->discount) && (float) $ad->discount > 0 && is_numeric($ad->price) && (float) $ad->price > 0) {
                        $discountPercent = min(100, max(0, (float) $ad->discount));
                        $discountStartAt = null;
                        $discountEndAt = null;
                        $now = now();

                        try {
                            if (! empty($ad->discount_start_at)) {
                                $discountStartAt = \Carbon\Carbon::parse($ad->discount_start_at);
                            }
                        } catch (\Throwable $e) {
                            $discountStartAt = null;
                        }

                        try {
                            if (! empty($ad->discount_end_at)) {
                                $discountEndAt = \Carbon\Carbon::parse($ad->discount_end_at);
                            }
                        } catch (\Throwable $e) {
                            $discountEndAt = null;
                        }

                        $isDiscountExpired = $discountEndAt && $discountEndAt->lessThanOrEqualTo($now);
                        $isDiscountNotStarted = $discountStartAt && $discountStartAt->greaterThan($now);
                        $hasActiveDiscount = ! $isDiscountExpired && ! $isDiscountNotStarted;

                        if ($hasActiveDiscount) {
                            $discountedPrice = max(0, ((float) $ad->price) - ((((float) $ad->price) * $discountPercent) / 100));
                        }

                        if ($hasActiveDiscount && $discountEndAt) {
                            $discountEndAtIso = $discountEndAt->copy()->timezone('UTC')->toIso8601String();
                            try {
                                $timeStart = $discountStartAt;
                                if (! $timeStart) {
                                    $startSource = $ad->published_at ?: $ad->created_at;
                                    $timeStart = $startSource ? \Carbon\Carbon::parse($startSource) : null;
                                }

                                if ($timeStart && $discountEndAt->greaterThan($timeStart)) {
                                    $totalSeconds = max(1, $timeStart->diffInSeconds($discountEndAt));
                                    $remainingSeconds = max(0, $now->diffInSeconds($discountEndAt, false));
                                    $discountTimePercent = (int) round(min(100, max(0, ($remainingSeconds / $totalSeconds) * 100)));
                                } else {
                                    $discountTimePercent = 100;
                                }

                            } catch (\Throwable $e) {
                                $discountTimePercent = null;
                            }
                        }
                    }
            @endphp

        @endif

        <div class="hidden">
            @persist('bookmarks_bar')
            <div x-data="{ activeTab: 'bookmarks' }" role="tablist"
                 class="container flex flex-row w-full p-1 mx-auto mb-4 text-sm text-center text-blue-800 align-middle bg-white rounded-lg md:p-2 md:w-auto md:items-stretch md:justify-evenly md:text-base dark:bg-slate-900 dark:text-white"
                 wire:ignore>
                <a wire:click="show_bookmarks"
                   :class="{ 'bg-blue-500 dark:text-white': activeTab == 'bookmarks' }"
                   id="bookmarks_tab"
                   role="tab" class="w-full p-1 py-2 rounded-lg cursor-pointer md:p-2"
                   @click="activeTab = 'bookmarks' ; saveactiveTab('bookmarks')">@lang('messages.bookmarks')
                    <svg class="inline size-4 ms-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier"></g>
                        <path
                            d="M12.89 5.87988H5.10999C3.39999 5.87988 2 7.27987 2 8.98987V20.3499C2 21.7999 3.04 22.4199 4.31 21.7099L8.23999 19.5199C8.65999 19.2899 9.34 19.2899 9.75 19.5199L13.68 21.7099C14.95 22.4199 15.99 21.7999 15.99 20.3499V8.98987C16 7.27987 14.6 5.87988 12.89 5.87988Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path
                            d="M16 8.98987V20.3499C16 21.7999 14.96 22.4099 13.69 21.7099L9.76001 19.5199C9.34001 19.2899 8.65999 19.2899 8.23999 19.5199L4.31 21.7099C3.04 22.4099 2 21.7999 2 20.3499V8.98987C2 7.27987 3.39999 5.87988 5.10999 5.87988H12.89C14.6 5.87988 16 7.27987 16 8.98987Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path opacity="0.4"
                              d="M22 5.10999V16.47C22 17.92 20.96 18.53 19.69 17.83L16 15.77V8.98999C16 7.27999 14.6 5.88 12.89 5.88H8V5.10999C8 3.39999 9.39999 2 11.11 2H18.89C20.6 2 22 3.39999 22 5.10999Z"
                              stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                        </g>
                    </svg>
                </a>
                <a wire:click="show_notes"
                   :class="{ 'bg-yellow-200 dark:bg-blue-800 dark:text-white text-yellow-800': activeTab == 'notes' }"
                   role="tab" class="w-full p-1 py-2 rounded-lg cursor-pointer dark:text-white md:p-2"
                   @click="activeTab = 'notes' ; saveactiveTab('notes')">@lang('ads.notes_tab')
                    <svg class="inline size-4 ms-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M21.6602 10.44L20.6802 14.62C19.8402 18.23 18.1802 19.69 15.0602 19.39C14.5602 19.35 14.0202 19.26 13.4402 19.12L11.7602 18.72C7.59018 17.73 6.30018 15.67 7.28018 11.49L8.26018 7.30001C8.46018 6.45001 8.70018 5.71001 9.00018 5.10001C10.1702 2.68001 12.1602 2.03001 15.5002 2.82001L17.1702 3.21001C21.3602 4.19001 22.6402 6.26001 21.6602 10.44Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path opacity="0.4"
                                  d="M15.0603 19.3901C14.4403 19.8101 13.6603 20.1601 12.7103 20.4701L11.1303 20.9901C7.16034 22.2701 5.07034 21.2001 3.78034 17.2301L2.50034 13.2801C1.22034 9.3101 2.28034 7.2101 6.25034 5.9301L7.83034 5.4101C8.24034 5.2801 8.63034 5.1701 9.00034 5.1001C8.70034 5.7101 8.46034 6.4501 8.26034 7.3001L7.28034 11.4901C6.30034 15.6701 7.59034 17.7301 11.7603 18.7201L13.4403 19.1201C14.0203 19.2601 14.5603 19.3501 15.0603 19.3901Z"
                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                            <path opacity="0.4" d="M12.6406 8.52979L17.4906 9.75979" stroke="CurrentColor"
                                  stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path opacity="0.4" d="M11.6602 12.3999L14.5602 13.1399" stroke="CurrentColor"
                                  stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                </a>
            </div>
            @endpersist
        </div>

        <script>
            window.addEventListener('load_image_box', event => {
                setTimeout(function () {
                    new VenoBox({
                        selector: '.ad-image',
                        numeration: true,
                        infinigall: true,
                        fitView: true,
                        navTouch: true,
                        maxWidth: '600px',
                        share: true,
                        spinner: 'swing',
                        shareStyle: 'transparent',
                    })
                }, 100);
            });
        </script>

        <style>
            [x-cloak] {
                display: none !important;
            }

            .leaflet-popup-content {
                font-family: iranyekan, serif;
            }

            .leaflet-control {
                display: none
            }
        </style>

        <script>
            document.querySelector('#side_home').classList.add('bg-slate-200', 'dark:bg-gray-800');
            document.querySelector('#side_home').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
            document.querySelector('#side_home svg').classList.remove('text-[#6574b3]');
        </script>

        @if ($init)
            @auth
                @php
                    $securePaymentService = null;
                    $showSecurePaymentCard = false;
                    if (auth()->id() === $ad->user_id) {
                        $securePaymentService = new \Modules\Listing\App\Services\AD\Boost\SecurePaymentBoostService($ad);
                        $showSecurePaymentCard = $securePaymentService->isAllowed();
                    }
                @endphp
            @endauth


            @if(auth()->check() && $showSecurePaymentCard && (!$securePaymentService || !$securePaymentService->isActive()))
                <div
                    class="mb-4 overflow-hidden rounded-2xl border border-emerald-200 bg-emerald-50/70 text-slate-900 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-slate-100">
                    <div class="flex flex-col gap-4 p-4 sm:p-5 md:flex-row md:items-center md:justify-between">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <span
                                class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm dark:bg-emerald-500"
                                aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                     fill="currentColor">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <path fill-rule="nonzero"
                                          d="M11 2l7.298 2.28a1 1 0 0 1 .702.955V7h2a1 1 0 0 1 1 1v2H9V8a1 1 0 0 1 1-1h7V5.97l-6-1.876L5 5.97v7.404a4 4 0 0 0 1.558 3.169l.189.136L11 19.58 14.782 17H10a1 1 0 0 1-1-1v-4h13v4a1 1 0 0 1-1 1l-3.22.001c-.387.51-.857.96-1.4 1.33L11 22l-5.38-3.668A6 6 0 0 1 3 13.374V5.235a1 1 0 0 1 .702-.954L11 2z"></path>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-bold text-balance">با پرداخت امن، آگهی‌تان قابل‌اعتمادتر
                                        می‌شود</h2>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                        آماده فعال‌سازی
                                    </span>
                                </div>
                                <p class="mt-1 text-sm leading-6 text-slate-600 text-pretty dark:text-slate-300">پرداخت
                                    تا زمان تأیید معامله نزد پلتفرم می‌ماند؛ بنابراین خریدار با اطمینان بیشتری خرید
                                    می‌کند.</p>
                                <div
                                    class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs font-medium text-emerald-800 dark:text-emerald-200">
                                    <span class="inline-flex items-center gap-1.5"><svg class="size-4"
                                                                                        viewBox="0 0 24 24" fill="none"
                                                                                        stroke="currentColor"
                                                                                        stroke-width="2.2"
                                                                                        aria-hidden="true"><path
                                                d="m5 12 4 4L19 6"/></svg>افزایش اعتماد خریدار</span>
                                    <span class="inline-flex items-center gap-1.5"><svg class="size-4"
                                                                                        viewBox="0 0 24 24" fill="none"
                                                                                        stroke="currentColor"
                                                                                        stroke-width="2.2"
                                                                                        aria-hidden="true"><path
                                                d="m5 12 4 4L19 6"/></svg>تسویه پس از تأیید معامله</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('boost_SecurePayment', $ad) }}" wire:navigate
                           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 dark:focus:ring-emerald-400 dark:focus:ring-offset-slate-900"
                           aria-label="فعال‌سازی پرداخت امن برای این آگهی">
                            فعال‌سازی پرداخت امن
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif
        @endif

        <div class="flex flex-col gap-4 lg:flex-row" wire:scroll>
            @if($details)
                <div class="flex flex-col w-full gap-4">
                    @endif

                    @if(file_exists(base_path('resources/views/custom/ad_content.blade.php')))
                        @include('custom.ad_content')
                    @else
                        <div
                            class="relative w-full p-4 overflow-visible bg-white border border-gray-200 shadow-sm rounded-2xl dark:border-gray-700 dark:bg-slate-900">

                            <h1 class="p-2 font-medium text-center rounded-lg bg-slate-500/5 dark:bg-gray-800 text-base/8 md:text-base">{{ $default_ads_h1_prefix . $ad->title . $default_ads_h1_extension }}</h1>
                            <div
                                class="flex flex-row flex-wrap p-1 my-2 text-xs align-middle align-center text-neutral-500 dark:text-neutral-200">
                                @if($init)
                                    <a href="{{ route('home') }}" wire:navigate>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M2 12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274C22 8.77128 22 9.91549 22 12.2039V13.725C22 17.6258 22 19.5763 20.8284 20.7881C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.7881C2 19.5763 2 17.6258 2 13.725V12.2039Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path
                                                    d="M9 16C9.85038 16.6303 10.8846 17 12 17C13.1154 17 14.1496 16.6303 15 16"
                                                    stroke="CurrentColor" stroke-width="1.5"
                                                    stroke-linecap="round"></path>
                                            </g>
                                        </svg>
                                    </a>
                                    @if($ad->city_id)
                                        @if($ad->mainCategory)
                                            <span> <svg class="inline mx-1 size-2" viewBox="0 0 1024 1024"
                                                        xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"><g
                                                        id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                        id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path
                                                            fill="CurrentColor"
                                                            d="M685.248 104.704a64 64 0 0 1 0 90.496L368.448 512l316.8 316.8a64 64 0 0 1-90.496 90.496L232.704 557.248a64 64 0 0 1 0-90.496l362.048-362.048a64 64 0 0 1 90.496 0z"></path></g></svg><a
                                                    href="{{ route('showMainCategoryCity' , ['city' => $ad->city->slug, 'MainCategory' => $ad->mainCategory->slug]) }}"
                                                    wire:navigate>{{ $ad->mainCategory->name }}</a></span>
                                            @if($ad->category)
                                                <span> <svg class="inline mx-1 size-2" viewBox="0 0 1024 1024"
                                                            xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"><g
                                                            id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path
                                                                fill="CurrentColor"
                                                                d="M685.248 104.704a64 64 0 0 1 0 90.496L368.448 512l316.8 316.8a64 64 0 0 1-90.496 90.496L232.704 557.248a64 64 0 0 1 0-90.496l362.048-362.048a64 64 0 0 1 90.496 0z"></path></g></svg><a
                                                        href="{{ route('showMainCategoryCity' , ['city' => $ad->city->slug, 'MainCategory' => $ad->mainCategory->slug , 'Category' => $ad->category->slug]) }}"
                                                        wire:navigate>{{ $ad->category->name }}</a></span>
                                            @endif
                                            @if($ad->category_id && $ad->sub_category_id)
                                                <span> <svg class="inline mx-1 size-2" viewBox="0 0 1024 1024"
                                                            xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"><g
                                                            id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path
                                                                fill="CurrentColor"
                                                                d="M685.248 104.704a64 64 0 0 1 0 90.496L368.448 512l316.8 316.8a64 64 0 0 1-90.496 90.496L232.704 557.248a64 64 0 0 1 0-90.496l362.048-362.048a64 64 0 0 1 90.496 0z"></path></g></svg><a
                                                        href="{{ route('showMainCategoryCity' , ['city' => $ad->city->slug, 'MainCategory' => $ad->mainCategory->slug , 'Category' => $ad->category->slug , 'SubCategory' => $ad->subCategory->slug]) }}"
                                                        wire:navigate>{{ $ad->subCategory->name }}</a></span>
                                            @endif
                                        @endif
                                    @else
                                        @if($ad->mainCategory)
                                            <span> <svg class="inline mx-1 size-2" viewBox="0 0 1024 1024"
                                                        xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"><g
                                                        id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                        id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path
                                                            fill="CurrentColor"
                                                            d="M685.248 104.704a64 64 0 0 1 0 90.496L368.448 512l316.8 316.8a64 64 0 0 1-90.496 90.496L232.704 557.248a64 64 0 0 1 0-90.496l362.048-362.048a64 64 0 0 1 90.496 0z"></path></g></svg><a
                                                    href="{{ route('showMainCategoryCountry' , ['MainCategory' => $ad->mainCategory->slug]) }}"
                                                    wire:navigate>{{ $ad->mainCategory->name }}</a></span>
                                            @if($ad->category)
                                                <span> <svg class="inline mx-1 size-2" viewBox="0 0 1024 1024"
                                                            xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"><g
                                                            id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path
                                                                fill="CurrentColor"
                                                                d="M685.248 104.704a64 64 0 0 1 0 90.496L368.448 512l316.8 316.8a64 64 0 0 1-90.496 90.496L232.704 557.248a64 64 0 0 1 0-90.496l362.048-362.048a64 64 0 0 1 90.496 0z"></path></g></svg><a
                                                        href="{{ route('showMainCategoryCountry' , ['MainCategory' => $ad->mainCategory->slug , 'Category' => $ad->category->slug]) }}"
                                                        wire:navigate>{{ $ad->category->name }}</a></span>
                                            @endif
                                            @if($ad->category_id && $ad->sub_category_id)
                                                <span> <svg class="inline mx-1 size-2" viewBox="0 0 1024 1024"
                                                            xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"><g
                                                            id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path
                                                                fill="CurrentColor"
                                                                d="M685.248 104.704a64 64 0 0 1 0 90.496L368.448 512l316.8 316.8a64 64 0 0 1-90.496 90.496L232.704 557.248a64 64 0 0 1 0-90.496l362.048-362.048a64 64 0 0 1 90.496 0z"></path></g></svg><a
                                                        href="{{ route('showMainCategoryCountry' , ['MainCategory' => $ad->mainCategory->slug , 'Category' => $ad->category->slug , 'SubCategory' => $ad->subCategory->slug]) }}"
                                                        wire:navigate>{{ $ad->subCategory->name }}</a></span>
                                            @endif
                                        @endif
                                    @endif
                                @endif
                            </div>

                            @include('listing::ad.gallery')

                            <div

                                style="word-break: break-word" class="font-light text-sm ad_content px-2 py-2 my-4">

                                @php
                                    $locale = app()->getLocale();
                                    $translations = is_string($ad->translations) ? json_decode($ad->translations, true) : $ad->translations;
                                    $translations = is_array($translations) ? $translations : [];
                                @endphp

                                <div id="post_body" style="padding: 1px">
                                    @if(\App\Helpers\Configs::get('Multilingual_module',0))
                                        {!!  \Str::remove(['```html' , '```'] , ($translations[$locale] ?? $content)) !!}
                                    @else
                                        {!! $content !!}
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if($init && \App\Helpers\Configs::get('Pricing_module',0) && $ad->pricing)
                                    @livewire('pricing::ad.price-list', ['ad' => $ad, 'allowSecurePayment' => $allow_secure_payment], key('price-list-' . $ad->id))
                                @endif
                            </div>

                        </div>
                    @endif

                    @if($details)
                        <div

                            class="w-full p-2 text-sm bg-white border border-gray-200 shadow-sm rounded-2xl dark:border-gray-700 dark:bg-slate-900 text-base">
                            <div class="flex flex-col gap-2">
                                @if($init)
                                    @foreach($details as $field)
                                        @if(in_array($field['type'], ['select' , 'text' , 'textarea' , 'twoSteps', 'timeRange']))
                                            <div
                                                class="flex flex-row items-start w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <span
                                                    class="inline-block text-left ms-auto">{!! nl2br($field['value']) !!} {{ $field['suffix'] ?? null }}</span>
                                            </div>
                                        @endif

                                        @if($field['type'] == 'multipleSelect')
                                            <div
                                                class="flex flex-row flex-wrap items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <span
                                                    class="flex flex-row flex-wrap inline-block gap-1 text-left ms-auto">
                                                    @foreach(explode('|' , $field['value']) as $value)
                                                        <span class="inline text-sm rounded-md ms-2">
                                                            <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                                                                 xmlns="http://www.w3.org/2000/svg" stroke="#25a268"><g
                                                                    id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                                    id="SVGRepo_tracerCarrier"
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"></g><g
                                                                    id="SVGRepo_iconCarrier"> <path
                                                                        d="M4.89163 13.2687L9.16582 17.5427L18.7085 8"
                                                                        stroke="#21b05f" stroke-width="2.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"></path> </g></svg>
                                                            {{ $value }}
                                                        </span>
                                                    @endforeach
                                                </span>
                                            </div>
                                        @elseif($field['type'] == 'checkBox')
                                            <div
                                                class="flex flex-row items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <span class="inline-block text-left ms-auto">

                                                    @if($field['value'] == "true")
                                                        <svg class="size-6" viewBox="0 0 24 24" fill="none"
                                                             xmlns="http://www.w3.org/2000/svg"><g
                                                                id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                                id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                stroke-linejoin="round"></g><g
                                                                id="SVGRepo_iconCarrier"> <path
                                                                    d="M12 2C6.49 2 2 6.49 2 12C2 17.51 6.49 22 12 22C17.51 22 22 17.51 22 12C22 6.49 17.51 2 12 2ZM16.78 9.7L11.11 15.37C10.97 15.51 10.78 15.59 10.58 15.59C10.38 15.59 10.19 15.51 10.05 15.37L7.22 12.54C6.93 12.25 6.93 11.77 7.22 11.48C7.51 11.19 7.99 11.19 8.28 11.48L10.58 13.78L15.72 8.64C16.01 8.35 16.49 8.35 16.78 8.64C17.07 8.93 17.07 9.4 16.78 9.7Z"
                                                                    fill="#25b182"></path> </g></svg>
                                                    @else
                                                        <svg class="size-6" viewBox="0 0 24 24" fill="none"
                                                             xmlns="http://www.w3.org/2000/svg"><g
                                                                id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                                id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                stroke-linejoin="round"></g><g
                                                                id="SVGRepo_iconCarrier"> <path
                                                                    d="M12 2C6.49 2 2 6.49 2 12C2 17.51 6.49 22 12 22C17.51 22 22 17.51 22 12C22 6.49 17.51 2 12 2ZM15.36 14.3C15.65 14.59 15.65 15.07 15.36 15.36C15.21 15.51 15.02 15.58 14.83 15.58C14.64 15.58 14.45 15.51 14.3 15.36L12 13.06L9.7 15.36C9.55 15.51 9.36 15.58 9.17 15.58C8.98 15.58 8.79 15.51 8.64 15.36C8.35 15.07 8.35 14.59 8.64 14.3L10.94 12L8.64 9.7C8.35 9.41 8.35 8.93 8.64 8.64C8.93 8.35 9.41 8.35 9.7 8.64L12 10.94L14.3 8.64C14.59 8.35 15.07 8.35 15.36 8.64C15.65 8.93 15.65 9.41 15.36 9.7L13.06 12L15.36 14.3Z"
                                                                    fill="#F05252"></path> </g></svg>
                                                    @endif
                                                </span>
                                            </div>
                                        @elseif($field['type'] == 'iranMobile' || $field['type'] == 'iranLandline')
                                            <div
                                                class="flex flex-row items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $field['value']) }}"
                                                   class="inline-block text-left text-blue-600 ms-auto md:text-right">{{ $field['value'] }}</a>
                                            </div>
                                        @elseif($field['type'] == 'price' || $field['type'] == 'number')
                                            <div
                                                class="flex flex-row items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <div
                                                    class="inline-block text-left ms-auto">{{ (is_numeric($field['value']) && $field['value'] > 9999) ? number_format(intval($field['value'])) : $field['value'] }} {{ $field['suffix'] ?? null }}</div>
                                            </div>
                                        @elseif($field['type'] == 'email')
                                            <div
                                                class="flex flex-row items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <a href="mailto:{{ $field['value'] }}"
                                                   class="inline-block text-left text-blue-600 ms-auto md:text-right">{{ $field['value'] }}</a>
                                            </div>
                                        @elseif($field['type'] == 'url')
                                            <div
                                                class="flex flex-row items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <a target="_blank" rel="nofollow" href="{{ $field['value'] }}"
                                                   class="inline-block text-left text-blue-600 ms-auto">
                                                    <svg class="inline size-4 me-2" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                           stroke-linejoin="round"></g>
                                                        <g id="SVGRepo_iconCarrier">
                                                            <path
                                                                d="M12 3C4.5885 3 3 4.5885 3 12C3 19.4115 4.5885 21 12 21C19.4115 21 21 19.4115 21 12"
                                                                stroke="CurrentColor" stroke-width="2"
                                                                stroke-linecap="round"></path>
                                                            <path d="M20.5 3.5L15 9" stroke="CurrentColor"
                                                                  stroke-width="2"
                                                                  stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M16 3H20.6717C20.853 3 21 3.14703 21 3.32837V8"
                                                                  stroke="CurrentColor" stroke-width="2"
                                                                  stroke-linecap="round"
                                                                  stroke-linejoin="round"></path>
                                                        </g>
                                                    </svg>
                                                    {{ strlen(\App\Helpers\Configs::get('custom_visit_link_label')) < 2  ? __('ui.visit_link') : \App\Helpers\Configs::get('custom_visit_link_label') }}
                                                </a>
                                            </div>
                                        @elseif($field['type'] == 'pDateUNow' || $field['type'] == 'persianDate')
                                            <div
                                                class="flex flex-row items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                                                <span class="inline font-medium text-right">{{ $field['key'] }} </span>
                                                <span
                                                    class="inline-block text-left ms-auto">{{ Verta($field['value'])->format('Y-m-d') }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                            </div>
                            @if($hasFeatures)
                                <hr class="w-full mx-auto my-4 border-solid dark:border-slate-700 border-slate-200">
                                <div
                                    class="w-full text-sm rounded-2xl text-base">
                                    <h3 class="pr-2 mb-2 rounded-2xl">
                                        {{ \App\Helpers\Configs::get('features_title' , __('ui.features')) }}
                                    </h3>
                                    <div id="features"
                                         class="grid grid-cols-2 gap-2 font-medium md:grid-cols-3 2xl:grid-cols-4 dark:text-white text-neutral-800">
                                        @foreach($details as $field)
                                            @if($field['type'] == 'feature')
                                                <div @class([
                                                        'px-3 py-3 bg-slate-100 dark:bg-gray-800  rounded-lg w-full flex flex-row border-solid bordered border-2 relative',
                                                        'text-green-500 dark:text-green-500 border-green-100 dark:border-green-800 font-medium' => $field['value'] == 'true',
                                                        'text-orange-500 dark:text-orange-500 border-orange-100 dark:border-orange-800 opacity-80' => $field['value'] != 'true',
                                                    ])>
                                                    @if($field['icon'])
                                                        <div class="inline-block me-2">{!! $field['icon'] !!}</div>
                                                    @else
                                                        <div class="inline-block me-2">
                                                            <svg
                                                                class="block mx-auto my-2 opacity-50 size-8"
                                                                viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                stroke="CurrentColor">
                                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                   stroke-linejoin="round"></g>
                                                                <g id="SVGRepo_iconCarrier">
                                                                    <path
                                                                        d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z"
                                                                        stroke="CurrentColor" stroke-width="1.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"></path>
                                                                    <path d="M7.75 12L10.58 14.83L16.25 9.17004"
                                                                          stroke="CurrentColor"
                                                                          stroke-width="1.5" stroke-linecap="round"
                                                                          stroke-linejoin="round"></path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                    <span>
                                            {{ $field['key'] }}
                                        </span>

                                                    @if($field['value'] == 'true')
                                                        <svg class="inline-block size-6"
                                                             viewBox="0 0 24 24" fill="none"
                                                             xmlns="http://www.w3.org/2000/svg">
                                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                               stroke-linejoin="round"></g>
                                                            <g id="SVGRepo_iconCarrier">
                                                                <path opacity="0.4"
                                                                      d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                                                      fill="CurrentColor"></path>
                                                                <path
                                                                    d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                                                                    fill="CurrentColor"></path>
                                                            </g>
                                                        </svg>
                                                    @else
                                                        <svg class="inline-block text-orange-500 size-6"
                                                             viewBox="0 0 24 24" fill="none"
                                                             xmlns="http://www.w3.org/2000/svg">
                                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                               stroke-linejoin="round"></g>
                                                            <g id="SVGRepo_iconCarrier">
                                                                <path opacity="0.4"
                                                                      d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                                                      fill="CurrentColor"></path>
                                                                <path
                                                                    d="M13.0594 12.0001L15.3594 9.70011C15.6494 9.41011 15.6494 8.93011 15.3594 8.64011C15.0694 8.35011 14.5894 8.35011 14.2994 8.64011L11.9994 10.9401L9.69937 8.64011C9.40937 8.35011 8.92937 8.35011 8.63938 8.64011C8.34938 8.93011 8.34938 9.41011 8.63938 9.70011L10.9394 12.0001L8.63938 14.3001C8.34938 14.5901 8.34938 15.0701 8.63938 15.3601C8.78938 15.5101 8.97937 15.5801 9.16937 15.5801C9.35937 15.5801 9.54937 15.5101 9.69937 15.3601L11.9994 13.0601L14.2994 15.3601C14.4494 15.5101 14.6394 15.5801 14.8294 15.5801C15.0194 15.5801 15.2094 15.5101 15.3594 15.3601C15.6494 15.0701 15.6494 14.5901 15.3594 14.3001L13.0594 12.0001Z"
                                                                    fill="CurrentColor"></path>
                                                            </g>
                                                        </svg>
                                                    @endif

                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <style>
                                #features svg {
                                    height: 1.4rem;
                                    width: 1.4rem;
                                    margin: 0 auto 0 2px !important;
                                    opacity: 100;
                                }
                            </style>
                            @endif
                            @endif
                            @if($details)
                        </div>
                </div>

            @endif

            @if(\App\Helpers\Configs::get('ad_page_sidebar' , 1))
                <div class="w-full mx-auto lg:w-[30rem] flex flex-col gap-4">
                    <div

                        id="ad_ControlBox"
                        class="rounded-2xl border border-slate-200/80 bg-white/95 p-3 shadow-sm ring-1 ring-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:ring-slate-800 md:p-4 font-light">

                        <div class="space-y-2.5 text-sm">
                            @if(\App\Helpers\Configs::get('VIPADS_module', 0) && (int) $ad->tier > 0)
                                <div
                                    class="rounded-xl border border-yellow-200 bg-yellow-50/80 p-3 font-medium text-yellow-500 shadow-sm dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @for($i = 0; $i < (int) $ad->tier; $i++)
                                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="CurrentColor"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M18.4834 16.7674C17.8471 16.9195 17.1829 17 16.5 17C11.8056 17 8 13.1944 8 8.50001C8 8.01653 8.04036 7.54249 8.11791 7.08105C8.08172 7.11586 8.04432 7.14792 8.00494 7.17781C7.72433 7.39083 7.37485 7.46991 6.67589 7.62806L6.03954 7.77204C3.57986 8.32856 2.35002 8.60682 2.05742 9.54774C1.76482 10.4887 2.60325 11.4691 4.2801 13.4299L4.71392 13.9372C5.19042 14.4944 5.42868 14.773 5.53586 15.1177C5.64305 15.4624 5.60703 15.8341 5.53498 16.5776L5.4694 17.2544C5.21588 19.8706 5.08912 21.1787 5.85515 21.7602C6.62117 22.3417 7.77267 21.8116 10.0757 20.7512L10.6715 20.4768C11.3259 20.1755 11.6531 20.0249 12 20.0249C12.3469 20.0249 12.6741 20.1755 13.3285 20.4768L13.9243 20.7512C16.2273 21.8116 17.3788 22.3417 18.1449 21.7602C18.9109 21.1787 18.7841 19.8706 18.5306 17.2544L18.4834 16.7674Z"></path>
                                                <path opacity="0.5"
                                                      d="M9.15302 5.40838L8.82532 5.99623C8.46538 6.64194 8.28541 6.96479 8.0048 7.17781C8.04418 7.14791 8.08158 7.11586 8.11777 7.08105C8.04022 7.54249 7.99986 8.01653 7.99986 8.50001C7.99986 13.1944 11.8054 17 16.4999 17C17.1828 17 17.8469 16.9195 18.4833 16.7674L18.4649 16.5776C18.3928 15.8341 18.3568 15.4624 18.464 15.1177C18.5712 14.773 18.8094 14.4944 19.2859 13.9372L19.7198 13.4299C21.3966 11.4691 22.235 10.4886 21.9424 9.54773C21.6498 8.60682 20.42 8.32856 17.9603 7.77203L17.324 7.62805C16.625 7.4699 16.2755 7.39083 15.9949 7.17781C15.7143 6.96479 15.5343 6.64194 15.1744 5.99624L14.8467 5.40837C13.58 3.13612 12.9467 2 11.9999 2C11.053 2 10.4197 3.13613 9.15302 5.40838Z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            @endif
                            @if((is_array($badges = json_decode($ad->badges ?? '[]', true)) && in_array('verified', $badges, true)) || ($ad->user && in_array($ad->user->verify_level, ['fullyVerified', 'basicVerified'], true) && \App\Helpers\Configs::get('show_verified_badge_in_ads', 1)))
                                <div
                                    class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3 font-medium text-emerald-700 shadow-sm dark:border-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-300">
                                    <div class="flex items-center gap-2.5">
                                        <svg class="size-7 shrink-0" fill="CurrentColor" viewBox="0 0 512 512"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier"><title>ionicons-v5-i</title>
                                                <path
                                                    d="M390.42,75.28a10.45,10.45,0,0,1-5.32-1.44C340.72,50.08,302.35,40,256.35,40c-45.77,0-89.23,11.28-128.76,33.84C122,77,115.11,74.8,111.87,69a12.4,12.4,0,0,1,4.63-16.32A281.81,281.81,0,0,1,256.35,16c49.23,0,92.23,11.28,139.39,36.48a12,12,0,0,1,4.85,16.08A11.3,11.3,0,0,1,390.42,75.28Zm-330.79,126a11.73,11.73,0,0,1-6.7-2.16,12.26,12.26,0,0,1-2.78-16.8c22.89-33.6,52-60,86.69-78.48C209.42,65,302.35,64.72,375.16,103.6c34.68,18.48,63.8,44.64,86.69,78a12.29,12.29,0,0,1-2.78,16.8,11.26,11.26,0,0,1-16.18-2.88c-20.8-30.24-47.15-54-78.36-70.56-66.34-35.28-151.18-35.28-217.29.24-31.44,16.8-57.79,40.8-78.59,71A10,10,0,0,1,59.63,201.28ZM204.1,491a10.66,10.66,0,0,1-8.09-3.6C175.9,466.48,165,453,149.55,424c-16-29.52-24.27-65.52-24.27-104.16,0-71.28,58.71-129.36,130.84-129.36S387,248.56,387,319.84a11.56,11.56,0,1,1-23.11,0c0-58.08-48.32-105.36-107.72-105.36S148.4,261.76,148.4,319.84c0,34.56,7.39,66.48,21.49,92.4,14.8,27.6,25,39.36,42.77,58.08a12.67,12.67,0,0,1,0,17A12.44,12.44,0,0,1,204.1,491Zm165.75-44.4c-27.51,0-51.78-7.2-71.66-21.36a129.1,129.1,0,0,1-55-105.36,11.57,11.57,0,1,1,23.12,0,104.28,104.28,0,0,0,44.84,85.44c16.41,11.52,35.6,17,58.72,17a147.41,147.41,0,0,0,24-2.4c6.24-1.2,12.25,3.12,13.4,9.84a11.92,11.92,0,0,1-9.47,13.92A152.28,152.28,0,0,1,369.85,446.56ZM323.38,496a13,13,0,0,1-3-.48c-36.76-10.56-60.8-24.72-86-50.4-32.37-33.36-50.16-77.76-50.16-125.28,0-38.88,31.9-70.56,71.19-70.56s71.2,31.68,71.2,70.56c0,25.68,21.5,46.56,48.08,46.56s48.08-20.88,48.08-46.56c0-90.48-75.13-163.92-167.59-163.92-65.65,0-125.75,37.92-152.79,96.72-9,19.44-13.64,42.24-13.64,67.2,0,18.72,1.61,48.24,15.48,86.64,2.32,6.24-.69,13.2-6.7,15.36a11.34,11.34,0,0,1-14.79-7,276.39,276.39,0,0,1-16.88-95c0-28.8,5.32-55,15.72-77.76,30.75-67,98.94-110.4,173.6-110.4,105.18,0,190.71,84.24,190.71,187.92,0,38.88-31.9,70.56-71.2,70.56s-71.2-31.68-71.2-70.56C303.5,293.92,282,273,255.42,273s-48.08,20.88-48.08,46.56c0,41,15.26,79.44,43.23,108.24,22,22.56,43,35,75.59,44.4,6.24,1.68,9.71,8.4,8.09,14.64A11.39,11.39,0,0,1,323.38,496Z"></path>
                                            </g>
                                        </svg>
                                        <span class="w-full text-center text-sm font-semibold leading-6">
                                    @if(App\Helpers\Configs::get('verified_badge_label' , __('user.verified_user')) != '')
                                                {{ App\Helpers\Configs::get('verified_badge_label' , __('user.verified_user')) }}
                                            @else
                                                @lang('user.verified_user')
                                            @endif
                                </span>
                                    </div>
                                </div>
                            @endif
                            @if($ad->badges && in_array('exchangeable' , json_decode($ad->badges, true)))
                                <div
                                    class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3 font-medium text-emerald-700 shadow-sm dark:border-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-300">
                                    <div class="flex items-center gap-2.5">
                                        <svg class="size-7" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor">
                                            <path d="M7 7h10M17 7l-3-3m3 3l-3 3M17 17H7M7 17l3-3M7 17l3 3"
                                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span
                                            class="w-full text-center text-sm font-semibold leading-6">@text('ui.exchangeable')</span>
                                    </div>
                                </div>
                            @endif
                            @if($ad->price)
                                @if(\App\Helpers\Configs::get('CustomModuleJonobGardi_module' , 0))
                                    <div
                                        class="archive_ad_price mt-1 flex w-full flex-row items-center justify-start rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm dark:border-slate-700 dark:bg-slate-800/80 dark:text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor" class="inline size-6 shrink-0">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                        </svg>
                                        <div class="ms-2 flex w-full flex-col justify-center gap-1">
                                            <div

                                                class="flex min-h-6 w-full items-center justify-between rounded-md text-sm tabular-nums sm:text-base">
                                            <span @class(['line-through text-slate-500' => $hasActiveDiscount])>
                                                {{ number_format($ad->price) }}
                                            </span>
                                                <span
                                                    class="text-xs font-medium tracking-wide uppercase ms-2 text-neutral-500 dark:text-neutral-400">
                                                {{ $ad->currency ?? \App\Helpers\Configs::getCurrency() }}
                                            </span>
                                            </div>
                                            @if($hasActiveDiscount)
                                                <div @class([
                                                    'text-rose-500 font-semibold animate-pulse' => $hasActiveDiscount,
                                                    'flex min-h-6 w-full items-center justify-between rounded-md text-sm tabular-nums sm:text-base'
                                                ])
                                                     class="">
                                                    <div class="flex items-center gap-2">
                                                        <span>{{ number_format($discountedPrice) }}</span>
                                                        <span
                                                            class="inline-flex items-center rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] text-white animate-pulse">
                                                        {{ (int) $discountPercent }}% تخفیف
                                                    </span>
                                                    </div>
                                                    <span class="text-xs font-medium tracking-wide uppercase ms-2">
                                                    {{ $ad->currency ?? \App\Helpers\Configs::getCurrency() }}
                                                </span>
                                                </div>
                                            @endif
                                            @if($hasActiveDiscount && $discountTimePercent !== null)
                                                <div class="px-1 pb-1">
                                                    <div
                                                        class="relative h-1.5 w-full overflow-hidden rounded-full bg-slate-300/90 dark:bg-slate-700/90">
                                                        <div
                                                            class="absolute inset-y-0 left-0 transition-all duration-500 {{ $discountTimeColorClass }}"
                                                            style="width: {{ $discountTimePercent }}%"></div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($inventoryBarPercent !== null)
                                                <div class="px-1 pb-1">
                                                    <div class="mb-1 text-[11px] text-rose-500 dark:text-rose-400">
                                                        {{ $inventoryRemainingLabel }}
                                                    </div>
                                                    <div
                                                        class="relative h-1.5 w-full overflow-hidden rounded-full bg-slate-300/90 dark:bg-slate-700/90">
                                                        <div
                                                            class="absolute inset-y-0 left-0 transition-all duration-500 {{ $inventoryBarColorClass }}"
                                                            style="width: {{ $inventoryBarPercent }}%"></div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($hasActiveDiscount && $discountEndAtIso)
                                                <div class="hidden md:block px-1 pb-1"
                                                     x-data="discountCountdownData(@js($discountEndAtIso))"
                                                     x-init="init()">
                                                    <div
                                                        class="w-full rounded-xl border border-rose-200/80 bg-gradient-to-r from-rose-50 to-rose-50 px-2.5 py-2 dark:border-rose-900/60 dark:from-rose-900/20 dark:to-rose-900/10">
                                                        <div class="grid w-full grid-cols-4 gap-1.5" dir="ltr">
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="days"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    روز
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="hours"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    ساعت
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="minutes"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    دقیقه
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="seconds"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    ثانیه
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="archive_ad_price mt-1 flex w-full flex-row items-center justify-start rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm dark:border-slate-700 dark:bg-slate-800/80 dark:text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor" class="inline size-6 shrink-0">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                        </svg>
                                        <div class="ms-2 flex w-full flex-col justify-center gap-1">
                                            <div class="flex min-h-6 w-full items-center justify-between gap-2">
                                                <span @class([
                                                    'font-medium tabular-nums leading-none',
                                                    'line-through text-slate-500 dark:text-slate-400' => $hasActiveDiscount
                                                ])>
                                                    {{ number_format($ad->price) }}
                                                </span>
                                                <span class="inline-block font-medium leading-none">
                                                    @if($ad->currency)
                                                        @include('custom.currencies')
                                                    @else
                                                        {{ \App\Helpers\Configs::getCurrency() }}
                                                    @endif
                                                </span>
                                            </div>
                                            @if($hasActiveDiscount)
                                                <div
                                                    class="flex min-h-6 w-full items-center justify-between gap-2 text-rose-500 dark:text-rose-500">
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            class="font-semibold tabular-nums leading-none">{{ number_format($discountedPrice) }}</span>
                                                        <span
                                                            class="inline-flex items-center rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] text-white">
                                                            {{ (int) $discountPercent }}% @lang('wallet.discount')
                                                        </span>
                                                    </div>
                                                    <span class="inline-block leading-none">
                                                        @if($ad->currency)
                                                            @include('custom.currencies')
                                                        @else
                                                            {{ \App\Helpers\Configs::getCurrency() }}
                                                        @endif
                                                    </span>
                                                </div>
                                            @endif
                                            @if($hasActiveDiscount && $discountTimePercent !== null)
                                                <div class="pt-1">
                                                    <div
                                                        class="relative h-1.5 w-full overflow-hidden rounded-full bg-slate-300/90 dark:bg-slate-700/90">
                                                        <div
                                                            class="absolute inset-y-0 left-0 transition-all duration-500 {{ $discountTimeColorClass }}"
                                                            style="width: {{ $discountTimePercent }}%"></div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($inventoryBarPercent !== null)
                                                <div class="pt-1">
                                                    <div class="mb-1 text-[11px] text-rose-500 dark:text-rose-400">
                                                        {{ $inventoryRemainingLabel }}
                                                    </div>
                                                    <div
                                                        class="relative h-1.5 w-full overflow-hidden rounded-full bg-slate-300/90 dark:bg-slate-700/90">
                                                        <div
                                                            class="absolute inset-y-0 left-0 transition-all duration-500 {{ $inventoryBarColorClass }}"
                                                            style="width: {{ $inventoryBarPercent }}%"></div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($hasActiveDiscount && $discountEndAtIso)
                                                <div class="hidden md:block pt-1"
                                                     x-data="discountCountdownData(@js($discountEndAtIso))"
                                                     x-init="init()">
                                                    <div
                                                        class="w-full rounded-xl border border-rose-200/80 bg-gradient-to-r from-rose-50 to-rose-50 px-2.5 py-2 dark:border-rose-900/60 dark:from-rose-900/20 dark:to-rose-900/10">
                                                        <div class="grid w-full grid-cols-4 gap-1.5" dir="ltr">
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="days"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    روز
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="hours"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    ساعت
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="minutes"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    دقیقه
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="w-full rounded-md bg-white/90 px-2 py-1 text-center shadow-sm ring-1 ring-rose-100 dark:bg-slate-800 dark:ring-rose-900/40">
                                                                <div
                                                                    class="text-[11px] font-bold tabular-nums text-rose-600 dark:text-rose-300"
                                                                    x-text="seconds"></div>
                                                                <div
                                                                    class="text-[9px] text-slate-500 dark:text-slate-400">
                                                                    ثانیه
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (!$ad->type == 'permanent')
                                <div
                                    class="mt-2 flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm dark:border-slate-700 dark:bg-slate-800/80 dark:text-white">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <svg class="inline-block size-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M12 7V12L10.5 14.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                                    stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                        <span class="inline truncate font-medium">@lang('ui.updated_at')</span>
                                    </div>
                                    <span class="text-xs tabular-nums text-slate-600 dark:text-slate-300 sm:text-sm">

                                @if(app()->getLocale() == 'fa')
                                            {{str_replace('قبل' , 'پیش' , Verta($ad->updated_at)->formatDifference()) }}
                                        @else
                                            {{ \Carbon\Carbon::parse($ad->published_at)->diffForHumans() }}
                                        @endif
                            </span>
                                </div>
                            @endif

                            @if(\App\Helpers\Configs::get('Brands_module' , 0) && $ad->brand)
                                <a wire:navigate href="{{ route('brandList' , ['Brand' => $ad->brand]) }}"
                                   class="mt-2 flex flex-row items-stretch w-full gap-2 rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800/80 dark:text-white dark:hover:border-slate-600 dark:hover:bg-slate-700/70">
                                    <svg class="inline size-5 shrink-0" viewBox="-0.5 0 25 25" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"
                                         stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M19 3.32001H16C14.8954 3.32001 14 4.21544 14 5.32001V8.32001C14 9.42458 14.8954 10.32 16 10.32H19C20.1046 10.32 21 9.42458 21 8.32001V5.32001C21 4.21544 20.1046 3.32001 19 3.32001Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M8 3.32001H5C3.89543 3.32001 3 4.21544 3 5.32001V8.32001C3 9.42458 3.89543 10.32 5 10.32H8C9.10457 10.32 10 9.42458 10 8.32001V5.32001C10 4.21544 9.10457 3.32001 8 3.32001Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M19 14.32H16C14.8954 14.32 14 15.2154 14 16.32V19.32C14 20.4246 14.8954 21.32 16 21.32H19C20.1046 21.32 21 20.4246 21 19.32V16.32C21 15.2154 20.1046 14.32 19 14.32Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M8 14.32H5C3.89543 14.32 3 15.2154 3 16.32V19.32C3 20.4246 3.89543 21.32 5 21.32H8C9.10457 21.32 10 20.4246 10 19.32V16.32C10 15.2154 9.10457 14.32 8 14.32Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                    <span
                                        class="truncate">{{ \App\Helpers\Configs::get('brand_title' , __('ui.brand')) }}</span>
                                    <span
                                        class="truncate ms-auto">{{ $ad->brand->name }}</span>
                                </a>
                            @endif

                            @if($init && (($ad->user->created_at)->diffInMonths(now()) > \App\Helpers\Configs::get('minimum_user_history', 6)))
                                <div
                                    class="mt-2 flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm dark:border-slate-700 dark:bg-slate-800/80 dark:text-white">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <svg class="inline-block size-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path opacity="0.34"
                                                      d="M8.38086 12.0001L10.7909 14.4201L15.6209 9.58008"
                                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round"></path>
                                                <path
                                                    d="M10.7509 2.44982C11.4409 1.85982 12.5709 1.85982 13.2709 2.44982L14.8509 3.80982C15.1509 4.06982 15.7109 4.27982 16.1109 4.27982H17.8109C18.8709 4.27982 19.7409 5.14982 19.7409 6.20982V7.90982C19.7409 8.29982 19.9509 8.86982 20.2109 9.16982L21.5709 10.7498C22.1609 11.4398 22.1609 12.5698 21.5709 13.2698L20.2109 14.8498C19.9509 15.1498 19.7409 15.7098 19.7409 16.1098V17.8098C19.7409 18.8698 18.8709 19.7398 17.8109 19.7398H16.1109C15.7209 19.7398 15.1509 19.9498 14.8509 20.2098L13.2709 21.5698C12.5809 22.1598 11.4509 22.1598 10.7509 21.5698L9.17086 20.2098C8.87086 19.9498 8.31086 19.7398 7.91086 19.7398H6.18086C5.12086 19.7398 4.25086 18.8698 4.25086 17.8098V16.0998C4.25086 15.7098 4.04086 15.1498 3.79086 14.8498L2.44086 13.2598C1.86086 12.5698 1.86086 11.4498 2.44086 10.7598L3.79086 9.16982C4.04086 8.86982 4.25086 8.30982 4.25086 7.91982V6.19982C4.25086 5.13982 5.12086 4.26982 6.18086 4.26982H7.91086C8.30086 4.26982 8.87086 4.05982 9.17086 3.79982L10.7509 2.44982Z"
                                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                        <span class="font-medium">@lang('ui.register')</span>
                                    </div>
                                    <span
                                        class="inline-block text-xs tabular-nums text-slate-600 dark:text-slate-300 sm:text-sm">
                                    {{str_replace('قبل' , 'پیش' , Verta($ad->user->created_at)->formatDifference()) }}
                                </span>
                                </div>
                            @endif

                            @if(\App\Helpers\Configs::get('City_feature', 1) && $ad->city_id)
                                <a href="{{ $city_link }}" wire:navigate
                                   class="mt-2 flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800/80 dark:text-white dark:hover:border-slate-600 dark:hover:bg-slate-700/70">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <svg class="inline-block size-5 shrink-0" viewBox="0 0 24 24"
                                             fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M3 9C3 8.01858 3 7.52786 3.21115 7.10557C3.42229 6.68328 3.81486 6.38885 4.6 5.8L7 4V4C7.69964 3.47527 8.04946 3.2129 8.43022 3.11365C8.79466 3.01866 9.17851 3.02849 9.53761 3.14203C9.91278 3.26065 10.2487 3.54059 10.9206 4.10046L12.5699 5.47491C13.736 6.44667 14.3191 6.93255 15.0141 6.95036C15.7091 6.96817 16.3163 6.51279 17.5306 5.60203L18 5.25V5.25C19.2361 4.32295 21 5.20492 21 6.75V14V15C21 15.9814 21 16.4721 20.7889 16.8944C20.5777 17.3167 20.1851 17.6111 19.4 18.2L17 20V20C16.3004 20.5247 15.9505 20.7871 15.5698 20.8863C15.2053 20.9813 14.8215 20.9715 14.4624 20.858C14.0872 20.7394 13.7513 20.4594 13.0794 19.8995L10.9206 18.1005C10.2487 17.5406 9.91278 17.2606 9.53761 17.142C9.17851 17.0285 8.79466 17.0187 8.43022 17.1137C8.04946 17.2129 7.69964 17.4753 7 18V18V18C6.3181 18.5114 5.97715 18.7671 5.7171 18.867C4.61978 19.2885 3.39734 18.6773 3.07612 17.5465C3 17.2786 3 16.8524 3 16V10V9Z"
                                                    stroke="CurrentColor" stroke-width="2"
                                                    stroke-linejoin="round"></path>
                                                <path d="M15 7.22924V20.5" stroke="CurrentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M9 3.5V16.7083" stroke="CurrentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                        <span class="truncate font-medium">@lang('ui.city')</span>
                                    </div>
                                    <span class="text-xs text-slate-600 dark:text-slate-300 sm:text-sm">
                                        {{ $ad->city_name }}
                                    </span>
                                </a>

                                @if($ad->neighborhood)
                                    <div
                                        class="mt-2 flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50 px-3 py-2 text-neutral-700 shadow-sm dark:border-slate-700 dark:bg-slate-800/80 dark:text-white">
                                        <div class="flex min-w-0 items-center gap-2">
                                            <svg class="inline-block size-5 shrink-0" viewBox="0 0 1024 1024"
                                                 xmlns="http://www.w3.org/2000/svg" fill="CurrentColor"
                                                 stroke="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path fill="CurrentColor"
                                                          d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512z"></path>
                                                    <path fill="CurrentColor"
                                                          d="M512 512a32 32 0 0 1 32 32v256a32 32 0 1 1-64 0V544a32 32 0 0 1 32-32z"></path>
                                                    <path fill="CurrentColor"
                                                          d="M384 649.088v64.96C269.76 732.352 192 771.904 192 800c0 37.696 139.904 96 320 96s320-58.304 320-96c0-28.16-77.76-67.648-192-85.952v-64.96C789.12 671.04 896 730.368 896 800c0 88.32-171.904 160-384 160s-384-71.68-384-160c0-69.696 106.88-128.96 256-150.912z"></path>
                                                </g>
                                            </svg>
                                            <span class="truncate font-medium">@lang('categories.neighborhood')</span>
                                        </div>
                                        <span class="text-xs text-slate-600 dark:text-slate-300 sm:text-sm">
                                    {{ $ad->neighborhood->name ?? null }}
                                </span>
                                    </div>
                                @endif

                            @endif
                        </div>

                        <hr class="my-4 max-w-[80%] mx-auto border-slate-500/50 hidden md:block">

                        @php
                            $hasAuctionBadgeForContact = false;
                            if ($ad->badges) {
                                $badges = json_decode($ad->badges, true);
                                if (is_array($badges) && in_array('Auction', $badges)) {
                                    $hasAuctionBadgeForContact = true;
                                }
                            }
                        @endphp

                        @if(\App\Helpers\Configs::get('agency_call_methods' , 0) && !$hasAuctionBadgeForContact)
                            @php
                                $contactMethods = json_decode(\App\Helpers\Configs::get('agency_call_methods', 0 ), true);
                            @endphp
                            @if(is_array($contactMethods) && count($contactMethods) > 0)
                                @foreach($contactMethods as $method)
                                    @if($method['type'] === 'telegram')
                                        <a href="https://t.me/{{ ltrim($method['value'], '@') }}" target="_blank"
                                           rel="nofollow" class="text-sm">
                                            <div
                                                class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#0088cc] to-[#229ED9] text-white p-1 inline-block rounded-lg w-full">
                                                <svg class="inline-block size-6 me-1 ms-auto" fill="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path
                                                        d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                                </svg>
                                                <span>{{ $method['name'] }}</span>
                                            </div>
                                        </a>
                                    @elseif($method['type'] === 'whatsapp')
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $method['value']) }}"
                                           target="_blank" rel="nofollow" class="text-sm">
                                            <div
                                                class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#25D366] to-[#128C7E] text-white p-1 inline-block rounded-lg w-full">
                                                <svg class="inline-block size-6 me-1 ms-auto" fill="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path
                                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                                </svg>
                                                <span>{{ $method['name'] }}</span>
                                            </div>
                                        </a>
                                    @elseif($method['type'] === 'phone')
                                        <a href="{{ str_starts_with((string) $method['value'], 'tel:') ? $method['value'] : 'tel:' . preg_replace('/[^0-9+]/', '', (string) $method['value']) }}"
                                           class="text-sm">
                                            <div
                                                class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#4CAF50] to-[#2E7D32] text-white p-1 inline-block rounded-lg w-full">
                                                <svg class="inline-block size-6 me-1 ms-auto" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                                <span>{{ $method['name'] }}</span>
                                            </div>
                                        </a>
                                    @elseif($method['type'] === 'email')
                                        <a href="mailto:{{ $method['value'] }}" class="text-sm">
                                            <div
                                                class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#F44336] to-[#D32F2F] text-white p-1 inline-block rounded-lg w-full">
                                                <svg class="inline-block size-6 me-1 ms-auto" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                <span>{{ $method['name'] }}</span>
                                            </div>
                                        </a>
                                    @elseif($method['type'] === 'website')
                                        <a href="{{ $method['value'] }}" target="_blank" rel="nofollow" class="text-sm">
                                            <div
                                                class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#2196F3] to-[#1976D2] text-white p-1 inline-block rounded-lg w-full">
                                                <svg class="inline-block size-6 me-1 ms-auto" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                                </svg>
                                                <span>{{ $method['name'] }}</span>
                                            </div>
                                        </a>
                                    @endif
                                @endforeach
                            @endif
                        @else
                            @if($ad->link)
                                @php
                                    // Convert Rubika HTTPS links to rubika:// deep links
                                    $processedLink = str_replace(
                                        ['https://l.rubika.ir/', 'https://r.rubika.ir/'],
                                        ['rubika://l.rubika.ir/', 'rubika://r.rubika.ir/'],
                                        $ad->link
                                    );
                                @endphp
                                <a href="{{ $processedLink }}" target="_blank" rel="nofollow" class="text-sm">
                                    @if(str_contains($ad->link , 'instagram.com'))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#833ab4] via-[#fd1d1d] to-[#fcb045] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block size-6 me-1 ms-auto" viewBox="0 0 24 24"
                                                 fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18ZM12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16Z"
                                                          fill="CurrentColor"></path>
                                                    <path
                                                        d="M18 5C17.4477 5 17 5.44772 17 6C17 6.55228 17.4477 7 18 7C18.5523 7 19 6.55228 19 6C19 5.44772 18.5523 5 18 5Z"
                                                        fill="CurrentColor"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M1.65396 4.27606C1 5.55953 1 7.23969 1 10.6V13.4C1 16.7603 1 18.4405 1.65396 19.7239C2.2292 20.8529 3.14708 21.7708 4.27606 22.346C5.55953 23 7.23969 23 10.6 23H13.4C16.7603 23 18.4405 23 19.7239 22.346C20.8529 21.7708 21.7708 20.8529 22.346 19.7239C23 18.4405 23 16.7603 23 13.4V10.6C23 7.23969 23 5.55953 22.346 4.27606C21.7708 3.14708 20.8529 2.2292 19.7239 1.65396C18.4405 1 16.7603 1 13.4 1H10.6C7.23969 1 5.55953 1 4.27606 1.65396C3.14708 2.2292 2.2292 3.14708 1.65396 4.27606ZM13.4 3H10.6C8.88684 3 7.72225 3.00156 6.82208 3.0751C5.94524 3.14674 5.49684 3.27659 5.18404 3.43597C4.43139 3.81947 3.81947 4.43139 3.43597 5.18404C3.27659 5.49684 3.14674 5.94524 3.0751 6.82208C3.00156 7.72225 3 8.88684 3 10.6V13.4C3 15.1132 3.00156 16.2777 3.0751 17.1779C3.14674 18.0548 3.27659 18.5032 3.43597 18.816C3.81947 19.5686 4.43139 20.1805 5.18404 20.564C5.49684 20.7234 5.94524 20.8533 6.82208 20.9249C7.72225 20.9984 8.88684 21 10.6 21H13.4C15.1132 21 16.2777 20.9984 17.1779 20.9249C18.0548 20.8533 18.5032 20.7234 18.816 20.564C19.5686 20.1805 20.1805 19.5686 20.564 18.816C20.7234 18.5032 20.8533 18.0548 20.9249 17.1779C20.9984 16.2777 21 15.1132 21 13.4V10.6C21 8.88684 20.9984 7.72225 20.9249 6.82208C20.8533 5.94524 20.7234 5.49684 20.564 5.18404C20.1805 4.43139 19.5686 3.81947 18.816 3.43597C18.5032 3.27659 18.0548 3.14674 17.1779 3.0751C16.2777 3.00156 15.1132 3 13.4 3Z"
                                                          fill="CurrentColor"></path>
                                                </g>
                                            </svg>
                                            <span>
                                            @lang('ads.view_instagram_page')
                                        </span>
                                        </div>
                                    @elseif(\Illuminate\Support\Str::contains($ad->link, ['t.me', 'telegram.org' , 'tg:']))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-gradient-to-r from-[#1c92d2] to-[#4a73e9] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block size-6 me-1 ms-auto" viewBox="0 0 24 24"
                                                 version="1.1"
                                                 xmlns="http://www.w3.org/2000/svg"
                                                 fill="CurrentColor" stroke="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier"><title>telegram_fill</title>
                                                    <g id="页面-1" stroke="none" stroke-width="1" fill="none"
                                                       fill-rule="evenodd">
                                                        <g id="Brand" transform="translate(-672.000000, -48.000000)">
                                                            <g id="telegram_fill"
                                                               transform="translate(672.000000, 48.000000)">
                                                                <path
                                                                    d="M24,0 L24,24 L0,24 L0,0 L24,0 Z M12.5934901,23.257841 L12.5819402,23.2595131 L12.5108777,23.2950439 L12.4918791,23.2987469 L12.4918791,23.2987469 L12.4767152,23.2950439 L12.4056548,23.2595131 C12.3958229,23.2563662 12.3870493,23.2590235 12.3821421,23.2649074 L12.3780323,23.275831 L12.360941,23.7031097 L12.3658947,23.7234994 L12.3769048,23.7357139 L12.4804777,23.8096931 L12.4953491,23.8136134 L12.4953491,23.8136134 L12.5071152,23.8096931 L12.6106902,23.7357139 L12.6232938,23.7196733 L12.6232938,23.7196733 L12.6266527,23.7031097 L12.609561,23.275831 C12.6075724,23.2657013 12.6010112,23.2592993 12.5934901,23.257841 L12.5934901,23.257841 Z M12.8583906,23.1452862 L12.8445485,23.1473072 L12.6598443,23.2396597 L12.6498822,23.2499052 L12.6498822,23.2499052 L12.6471943,23.2611114 L12.6650943,23.6906389 L12.6699349,23.7034178 L12.6699349,23.7034178 L12.678386,23.7104931 L12.8793402,23.8032389 C12.8914285,23.8068999 12.9022333,23.8029875 12.9078286,23.7952264 L12.9118235,23.7811639 L12.8776777,23.1665331 C12.8752882,23.1545897 12.8674102,23.1470016 12.8583906,23.1452862 L12.8583906,23.1452862 Z M12.1430473,23.1473072 C12.1332178,23.1423925 12.1221763,23.1452606 12.1156365,23.1525954 L12.1099173,23.1665331 L12.0757714,23.7811639 C12.0751323,23.7926639 12.0828099,23.8018602 12.0926481,23.8045676 L12.108256,23.8032389 L12.3092106,23.7104931 L12.3186497,23.7024347 L12.3186497,23.7024347 L12.3225043,23.6906389 L12.340401,23.2611114 L12.337245,23.2485176 L12.337245,23.2485176 L12.3277531,23.2396597 L12.1430473,23.1473072 Z"
                                                                    id="MingCute" fill-rule="nonzero"></path>
                                                                <path
                                                                    d="M19.7773,4.42984 C20.8652,3.97177 22.0315,4.8917 21.8394,6.05639 L19.5705,19.8131 C19.3517,21.1395 17.8949,21.9006 16.678,21.2396 C15.6597,20.6865 14.1489,19.8352 12.7873,18.9455 C12.1074,18.5012 10.0255,17.0766 10.2814,16.0625 C10.5002,15.1954 14.0001,11.9375 16.0001,10 C16.7857,9.23893 16.4279,8.79926 15.5001,9.5 C13.1985,11.2383 9.50332,13.8812 8.28136,14.625 C7.20323,15.2812 6.64031,15.3932 5.96886,15.2812 C4.74273,15.0769 3.60596,14.7605 2.67788,14.3758 C1.42351,13.8558 1.48461,12.132 2.67703,11.63 L19.7773,4.42984 Z"
                                                                    id="路径" fill="CurrentColor"></path>
                                                            </g>
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                            <span>
                                            @lang('ads.view_telegram')
                                        </span>
                                        </div>
                                    @elseif(str_contains($ad->link, 'eitaa.com'))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-[#ef7f19] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block fill-current size-6 me-1 ms-auto"
                                                 viewBox="0 0 24 24"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="m5.968 23.942a6.624 6.624 0 0 1 -2.332-.83c-1.62-.929-2.829-2.593-3.217-4.426-.151-.717-.17-1.623-.15-7.207.019-6.009.005-5.699.291-6.689.142-.493.537-1.34.823-1.767 1.055-1.57 2.607-2.578 4.53-2.943.384-.073.94-.08 6.056-.08 6.251 0 6.045-.009 7.066.314a6.807 6.807 0 0 1 4.314 4.184c.33.937.346 1.087.369 3.555l.02 2.23-.391.268c-.558.381-1.29 1.06-2.316 2.15-1.182 1.256-2.376 2.42-2.982 2.907-1.309 1.051-2.508 1.651-3.726 1.864-.634.11-1.682.067-2.302-.095-.553-.144-.517-.168-.726.464a6.355 6.355 0 0 0 -.318 1.546l-.031.407-.146-.03c-1.215-.241-2.419-1.285-2.884-2.5a3.583 3.583 0 0 1 -.26-1.219l-.016-.34-.309-.284c-.644-.59-1.063-1.312-1.195-2.061-.212-1.193.34-2.542 1.538-3.756 1.264-1.283 3.127-2.29 4.953-2.68.658-.14 1.818-.177 2.403-.075 1.138.198 2.067.773 2.645 1.639.182.271.195.31.177.555a.812.812 0 0 1 -.183.493c-.465.651-1.848 1.348-3.336 1.68-2.625.585-4.294-.142-4.033-1.759.026-.163.04-.304.031-.313-.032-.032-.293.104-.575.3-.479.334-.903.984-1.05 1.607-.036.156-.05.406-.034.65.02.331.053.454.192.736.092.186.275.45.408.589l.24.251-.096.122a4.845 4.845 0 0 0 -.677 1.217 3.635 3.635 0 0 0 -.105 1.815c.103.461.421 1.095.739 1.468.242.285.797.764.886.764.024 0 .044-.048.044-.106.001-.23.184-.973.326-1.327.423-1.058 1.351-1.96 2.82-2.74.245-.13.952-.47 1.572-.757 1.36-.63 2.103-1.015 2.511-1.305 1.176-.833 1.903-2.065 2.14-3.625.086-.57.086-1.634 0-2.207-.368-2.438-2.195-4.096-4.818-4.37-2.925-.307-6.648 1.953-8.942 5.427-1.116 1.69-1.87 3.565-2.187 5.443-.123.728-.169 2.08-.093 2.75.193 1.704.822 3.078 1.903 4.156a6.531 6.531 0 0 0 1.87 1.313c2.368 1.13 4.99 1.155 7.295.071.996-.469 1.974-1.196 3.023-2.25 1.02-1.025 1.71-1.88 3.592-4.458 1.04-1.423 1.864-2.368 2.272-2.605l.15-.086-.019 3.091c-.018 2.993-.022 3.107-.123 3.561-.6 2.678-2.54 4.636-5.195 5.242l-.468.107-5.775.01c-4.734.008-5.85-.002-6.19-.056z"/>
                                            </svg>
                                            <span>
                                            @lang('ui.view_in_eitaa')
                                        </span>
                                        </div>
                                    @elseif(\Illuminate\Support\Str::contains($ad->link, ['ble.ir' , 'bale.ir']))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-[#00b791] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block fill-current size-6 me-1 ms-auto"
                                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 999.63">
                                                <g id="File">
                                                    <path fill="CurrentColor"
                                                          d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44ZM826.51,400.86c-6.1,16.2-16.8,30.09-29.5,41.69-11.09,11-22.09,22.09-33.19,33.19-11.79,11.79-23.59,23.49-35.28,35.39-11.3,11.19-22.6,22.39-33.89,33.79-12.3,12.29-24.7,24.59-36.89,36.89-14,14.09-28.09,28-42.09,42.08-13.2,13.3-26.49,26.49-39.79,39.79s-26.79,26.69-40.09,40.09c-12.29,11.79-23.49,24.89-37.38,35a105.49,105.49,0,0,1-57.89,16c-23.59-1.5-46.68-10.79-63.68-27.39q-78.42-78.42-156.95-157c-12.79-12.7-21.39-29.09-26-46.39-4.8-23.89-2-49.48,10.3-70.77,9.39-16.5,23.79-29.6,40.18-39a107.88,107.88,0,0,1,57.89-9.7c21.39,3.2,41.88,13,56.88,28.79,28.39,28.39,56.68,56.88,85.27,85.18,8.6-8.2,16.9-16.8,25.1-25.3,12-11.49,23.79-23.29,35.28-35.39,11.4-10.59,22.3-21.79,33.09-33.09,7.7-6.89,14.7-14.49,22.1-21.79,12-11.7,23.69-23.59,35.39-35.49,11.29-10.79,22.19-22,33.09-33,11.79-11.49,23.29-23.29,35-34.89a106.64,106.64,0,0,1,42.18-26.39A107.77,107.77,0,0,1,768,274.5c25.7,9.8,46.29,30,57.59,54.88C833.9,352.28,834.9,377.87,826.51,400.86Z"
                                                          transform="translate(-12 -12.19)"/>
                                                </g>
                                            </svg>
                                            <span>
                                            @lang('ui.view_in_bale')
                                        </span>
                                        </div>
                                    @elseif(str_contains($ad->link, 'rubika.ir'))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-[#794384] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block fill-current size-6 me-1 ms-auto" id="Layer_1"
                                                 data-name="Layer 1" xmlns="http://www.w3.org/2000/svg"
                                                 viewBox="0 0 495.37 543.04">
                                                <path
                                                    d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z"
                                                    opacity="0.5"
                                                    fill="CurrentColor"/>
                                                <path
                                                    d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z"
                                                    opacity="0.7"
                                                    fill="CurrentColor"/>
                                                <path d="M602.83,233.66" fill="CurrentColor"/>
                                            </svg>
                                            <span>
                                            @lang('ui.view_in_rubika')
                                        </span>
                                        </div>
                                    @elseif(str_contains($ad->link, 'splus.ir'))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-[#154d96] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block fill-current size-6 me-1 ms-auto"
                                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 977.48 1000">
                                                <g id="File">
                                                    <g>
                                                        <path stroke="currentColor" stroke-width="3"
                                                              d="M781.85,1000H768.5l-5.16-2.68c-19.45-10.12-38.68-20.64-57.91-31.17-13.83-7.58-27.68-15.15-41.59-22.57-84.85,32.86-180.36,41.17-270.3,23.33A487.32,487.32,0,0,1,5.3,564C-.25,529.33-1.86,491.78.51,452.43c2.51-27.77,5.6-48.52,10.09-68a445.54,445.54,0,0,1,24.82-80.1,441.92,441.92,0,0,1,36.93-72.61C91,201,114.82,170.86,143,142.44c15.14-14.74,27-25.29,38.92-34.5C253.8,49.46,344.81,12,437.74,2.72l3.36-.31c5.7-.54,11.42-1,17.07-2L462.32,0l56.07.24c7,1,14.11,1.82,21.18,2.63,15.68,1.82,31.9,3.69,48.25,7.54a429.23,429.23,0,0,1,68.11,19.38c21.59,7.39,44.44,17.8,71.21,32.49A491.07,491.07,0,0,1,868.22,181.09a491.73,491.73,0,0,1,57,88.35,455.74,455.74,0,0,1,31.62,80.21,457.7,457.7,0,0,1,17.07,84.17A482.63,482.63,0,0,1,971.22,562a466.52,466.52,0,0,1-33.56,117.85c-28,66.13-71.79,126.49-127,175,0,5.27.1,10.53.16,15.81.34,32.52.69,66.14-1,99.44l-.23,4.75-2.05,4.29a90.5,90.5,0,0,1-5,8.76l-7,11.18ZM666.39,891.1l9.9,5.2c17.44,9.15,34.72,18.61,52,28.08,11.59,6.34,23.2,12.7,34.84,19,.55-24.06.29-48.39.05-72.12-.09-9-.19-18-.24-27L762.88,833l8.56-7.19c53.53-44.94,95.87-101.9,122.45-164.7A420.54,420.54,0,0,0,924.13,555l0-.25A435.82,435.82,0,0,0,926.57,439a412.2,412.2,0,0,0-15.4-75.85,410.25,410.25,0,0,0-28.5-72.33A441.95,441.95,0,0,0,704,103.91c-24.12-13.23-44.6-22.59-64.24-29.33a388.73,388.73,0,0,0-62-17.64c-14.49-3.39-28.66-5-43.66-6.76-6.91-.8-13.83-1.61-20.73-2.56h-49c-6.48,1.05-12.73,1.63-18.79,2.2l-3.16.29c-83.66,8.34-165.68,42.12-230.86,95.11-10.83,8.42-21.49,17.88-35,31-25.24,25.47-46.76,52.66-63.66,80.52A397.1,397.1,0,0,0,79.5,322.34,400.24,400.24,0,0,0,57.1,394.7C53,412.42,50.24,431.2,48,456c-2.11,35.17-.67,69.22,4.34,100.52A440.86,440.86,0,0,0,402.69,920.18c84.63,16.76,174.58,8,253.39-24.79Z"
                                                              transform="translate(0.55)"/>
                                                        <path stroke="currentColor" stroke-width="3"
                                                              d="M430.51,806c-64.32,0-128.64-20.89-180.14-60.46l-3-2.5c-19.35-16.3-41.29-34.76-55.39-60l-36.62-65.56L223.07,650c10.88,5,81.14,24.5,128.92-10.23a108.76,108.76,0,0,0,37.89-62.5c4.3-20.72,2.32-44.37-6-72.55-2.73-10.15-5.72-19.63-8.71-29.1-5.1-16.22-10.38-33-13.83-50.64q-7.39-43.9.49-84a219.06,219.06,0,0,1,47.24-97.34c51.76-63.77,169-70.72,174-71l49.28-2.63-28.61,40.21c-17,24-32.24,58.64-27.69,71.8,7.24,21.84,20.81,41.6,33.14,58.09,6.42,9.1,12.7,17.44,19,25.78,10.23,13.6,20.81,27.65,30.35,42.68,15.5,26.21,26.5,50.53,34,75,10.6,37.8,13.68,73.74,9.35,107.4a224.33,224.33,0,0,1-26.19,80.19c-33,56.07-90.12,100-157.07,121.17A287.07,287.07,0,0,1,430.51,806ZM279.14,707.59l1.08.91c62.29,47.83,148.4,62.81,223.94,38.49,56-17.71,103.39-53.9,130.14-99.33A176.38,176.38,0,0,0,654.65,585c3.53-27.39.9-57-7.79-88-6.25-20.25-15.78-41.23-29-63.54-8.11-12.77-17.67-25.47-27.78-38.91-6.6-8.75-13.18-17.51-19.48-26.46-14.21-19-30.42-42.75-39.71-70.79-7.55-21.86-.71-48.24,8.92-70.37-33.54,7.41-73.57,21.67-93.9,46.88l-.42.5a171.07,171.07,0,0,0-37,76.09c-4.05,20.74-4.18,43-.31,66,2.82,14.41,7.47,29.2,12.4,44.87,3.19,10.11,6.36,20.23,9.12,30.47,10.44,35.33,12.72,66.56,6.82,94.93-6.89,35-27.21,68.19-55.71,90.92C348.52,701.11,311.52,708.08,279.14,707.59Z"
                                                              transform="translate(0.55)"/>
                                                    </g>
                                                </g>
                                            </svg>
                                            <span>
                                            @lang('ui.view_in_splus')
                                        </span>
                                        </div>
                                    @elseif(\Illuminate\Support\Str::contains($ad->link, ['https://x.com', '/x.com', 'twitter.com']))
                                        <div
                                            class="inline-block w-full p-1 px-3 py-4 mt-2 font-medium text-center text-white bg-black rounded-lg rtl:me-2">
                                            <svg class="inline-block fill-current size-6 me-1 ms-auto"
                                                 xmlns="http://www.w3.org/2000/svg"
                                                 version="1.1" id="Layer_1" width="24px" height="24px"
                                                 viewBox="0 0 24 24"
                                                 style="enable-background:new 0 0 24 24;" xml:space="preserve"><path
                                                    fill="CurrentColor"
                                                    d="M14.095479,10.316482L22.286354,1h-1.940718l-7.115352,8.087682L7.551414,1H1l8.589488,12.231093L1,23h1.940717  l7.509372-8.542861L16.448587,23H23L14.095479,10.316482z M11.436522,13.338465l-0.871624-1.218704l-6.924311-9.68815h2.981339  l5.58978,7.82155l0.867949,1.218704l7.26506,10.166271h-2.981339L11.436522,13.338465z"/></svg>
                                            <span>
                                            @lang('ui.view_in_x_twitter')
                                        </span>
                                        </div>
                                    @elseif(\Illuminate\Support\Str::contains($ad->link, ['youtube.com', 'youtu.be']))
                                        <div
                                            class="font-medium text-center px-3 mt-2 rtl:me-2 py-4 bg-[#ff0032] text-white p-1 inline-block rounded-lg w-full">
                                            <svg class="inline-block fill-current size-6 me-1 ms-auto"
                                                 viewBox="0 -3 20 20"
                                                 version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                 fill="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier"><title>youtube [#168]</title>
                                                    <defs></defs>
                                                    <g id="Page-1" stroke="none" stroke-width="1" fill="none"
                                                       fill-rule="evenodd">
                                                        <g id="Dribbble-Light-Preview"
                                                           transform="translate(-300.000000, -7442.000000)"
                                                           fill="CurrentColor">
                                                            <g id="icons" transform="translate(56.000000, 160.000000)">
                                                                <path
                                                                    d="M251.988432,7291.58588 L251.988432,7285.97425 C253.980638,7286.91168 255.523602,7287.8172 257.348463,7288.79353 C255.843351,7289.62824 253.980638,7290.56468 251.988432,7291.58588 M263.090998,7283.18289 C262.747343,7282.73013 262.161634,7282.37809 261.538073,7282.26141 C259.705243,7281.91336 248.270974,7281.91237 246.439141,7282.26141 C245.939097,7282.35515 245.493839,7282.58153 245.111335,7282.93357 C243.49964,7284.42947 244.004664,7292.45151 244.393145,7293.75096 C244.556505,7294.31342 244.767679,7294.71931 245.033639,7294.98558 C245.376298,7295.33761 245.845463,7295.57995 246.384355,7295.68865 C247.893451,7296.0008 255.668037,7296.17532 261.506198,7295.73552 C262.044094,7295.64178 262.520231,7295.39147 262.895762,7295.02447 C264.385932,7293.53455 264.28433,7285.06174 263.090998,7283.18289"
                                                                    id="youtube-[#168]"></path>
                                                            </g>
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                            <span>
                                            @lang('ui.view_in_youtube')
                                        </span>
                                        </div>
                                    @else
                                        <div
                                            class="inline-block w-full p-1 px-3 py-4 mt-2 font-medium text-center text-white bg-blue-500 rounded-lg rtl:me-2">
                                            <svg class="inline-block size-6 me-1 ms-auto" viewBox="0 0 24 24"
                                                 fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M14.1625 18.4876L13.4417 19.2084C11.053 21.5971 7.18019 21.5971 4.79151 19.2084C2.40283 16.8198 2.40283 12.9469 4.79151 10.5583L5.51236 9.8374"
                                                        stroke="CurrentColor" stroke-width="1.5"
                                                        stroke-linecap="round"></path>
                                                    <path d="M9.8374 14.1625L14.1625 9.8374" stroke="CurrentColor"
                                                          stroke-width="1.5" stroke-linecap="round"></path>
                                                    <path
                                                        d="M9.8374 5.51236L10.5583 4.79151C12.9469 2.40283 16.8198 2.40283 19.2084 4.79151M18.4876 14.1625L19.2084 13.4417C20.4324 12.2177 21.0292 10.604 20.9988 9"
                                                        stroke="CurrentColor" stroke-width="1.5"
                                                        stroke-linecap="round"></path>
                                                </g>
                                            </svg>
                                            <span>
                                            {{ strlen(\App\Helpers\Configs::get('custom_visit_link_label')) < 2  ? __('ui.visit_link') : \App\Helpers\Configs::get('custom_visit_link_label') }}
                                        </span>
                                        </div>
                                    @endif
                                </a>
                            @endif

                            @php
                                $hasAuctionBadgeForShowNumber = false;
                                if ($ad->badges) {
                                    $badges = json_decode($ad->badges, true);
                                    if (is_array($badges) && in_array('Auction', $badges)) {
                                        $hasAuctionBadgeForShowNumber = true;
                                    }
                                }
                            @endphp

                            @if($show_number && !$hasAuctionBadgeForShowNumber)
                                {{--
                                <a class="hidden w-full px-3 py-2 mt-2 text-center text-white bg-blue-500 border-2 border-blue-600 rounded-lg me-2 ms-auto dark:bg-blue-800 md:text-right md:block dark:border-blue-800"
                                   href="{{ $call_link }}" wire:navigate>
                                    <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M15.5562 14.5477L15.1007 15.0272C15.1007 15.0272 14.0181 16.167 11.0631 13.0559C8.10812 9.94484 9.1907 8.80507 9.1907 8.80507L9.47752 8.50311C10.1841 7.75924 10.2507 6.56497 9.63424 5.6931L8.37326 3.90961C7.61028 2.8305 6.13596 2.68795 5.26145 3.60864L3.69185 5.26114C3.25823 5.71766 2.96765 6.30945 3.00289 6.96594C3.09304 8.64546 3.81071 12.259 7.81536 16.4752C12.0621 20.9462 16.0468 21.1239 17.6763 20.9631C18.1917 20.9122 18.6399 20.6343 19.0011 20.254L20.4217 18.7584C21.3806 17.7489 21.1102 16.0182 19.8833 15.312L17.9728 14.2123C17.1672 13.7486 16.1858 13.8848 15.5562 14.5477Z"
                                                  fill="CurrentColor"></path>
                                            <path d="M13.2595 1.87983C13.3257 1.47094 13.7122 1.19357 14.1211 1.25976C14.1464 1.26461 14.2279 1.27983 14.2705 1.28933C14.3559 1.30834 14.4749 1.33759 14.6233 1.38082C14.9201 1.46726 15.3347 1.60967 15.8323 1.8378C16.8286 2.29456 18.1544 3.09356 19.5302 4.46936C20.906 5.84516 21.705 7.17097 22.1617 8.16725C22.3899 8.66487 22.5323 9.07947 22.6187 9.37625C22.6619 9.52466 22.6912 9.64369 22.7102 9.72901C22.7197 9.77168 22.7267 9.80594 22.7315 9.83125L22.7373 9.86245C22.8034 10.2713 22.5286 10.6739 22.1197 10.7401C21.712 10.8061 21.3279 10.53 21.2601 10.1231C21.258 10.1121 21.2522 10.0828 21.2461 10.0551C21.2337 9.9997 21.2124 9.91188 21.1786 9.79572C21.1109 9.56339 20.9934 9.21806 20.7982 8.79238C20.4084 7.94207 19.7074 6.76789 18.4695 5.53002C17.2317 4.29216 16.0575 3.59117 15.2072 3.20134C14.7815 3.00618 14.4362 2.88865 14.2038 2.82097C14.0877 2.78714 13.9417 2.75363 13.8863 2.7413C13.4793 2.67347 13.1935 2.28755 13.2595 1.87983Z"
                                                  fill="CurrentColor"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M13.4857 5.3293C13.5995 4.93102 14.0146 4.7004 14.4129 4.81419L14.2069 5.53534C14.4129 4.81419 14.4129 4.81419 14.4129 4.81419L14.4144 4.81461L14.4159 4.81505L14.4192 4.81602L14.427 4.81834L14.4468 4.8245C14.4618 4.82932 14.4807 4.8356 14.5031 4.84357C14.548 4.85951 14.6074 4.88217 14.6802 4.91337C14.8259 4.97581 15.0249 5.07223 15.2695 5.21694C15.7589 5.50662 16.4271 5.9878 17.2121 6.77277C17.9971 7.55775 18.4782 8.22593 18.7679 8.7154C18.9126 8.95991 19.009 9.15897 19.0715 9.30466C19.1027 9.37746 19.1254 9.43682 19.1413 9.48173C19.1493 9.50418 19.1555 9.52301 19.1604 9.53809L19.1665 9.55788L19.1688 9.56563L19.1698 9.56896L19.1702 9.5705C19.1702 9.5705 19.1707 9.57194 18.4495 9.77798L19.1707 9.57194C19.2845 9.97021 19.0538 10.3853 18.6556 10.4991C18.2607 10.6119 17.8492 10.3862 17.7313 9.99413L17.7276 9.98335C17.7223 9.96832 17.7113 9.93874 17.6928 9.89554C17.6558 9.8092 17.5887 9.66797 17.4771 9.47938C17.2541 9.10264 16.8514 8.53339 16.1514 7.83343C15.4515 7.13348 14.8822 6.73078 14.5055 6.50781C14.3169 6.39619 14.1757 6.32909 14.0893 6.29209C14.0461 6.27358 14.0165 6.26254 14.0015 6.25721L13.9907 6.25352C13.5987 6.13564 13.3729 5.72419 13.4857 5.3293Z"
                                                  fill="CurrentColor"></path>
                                        </g>
                                    </svg>
                                    @lang('messages.phone_call')
                                </a>
                                --}}

                                @php
                                    $hasNoCallBadge = false;
                                    $hasNoChatBadge = false;
                                    $hasAuctionBadge = false;
                                    if ($ad->badges) {
                                        $badges = json_decode($ad->badges, true);
                                        if (is_array($badges)) {
                                            if (in_array('NoCall', $badges)) {
                                                $hasNoCallBadge = true;
                                            }
                                            if (in_array('NoChat', $badges)) {
                                                $hasNoChatBadge = true;
                                            }
                                            // Check for the Auction badge - if present, hide the contact box
                                            if (in_array('Auction', $badges)) {
                                                $hasAuctionBadge = true;
                                            }
                                        }
                                    }

                                    // Check whether chat should be shown
                                    $shouldShowChat = false;
                                    if (\App\Helpers\Configs::get('Chat_feature', 1) && !$hasAuctionBadge && !$hasNoChatBadge) {
                                        // If allow_chat is enabled or the user can view the phone number
                                        // Even if the NoCall badge exists, chat is shown (when Chat_feature is enabled)
                                        $shouldShowChat = $allow_chat || ($call_link && !$hasNoCallBadge) || $hasNoCallBadge;
                                    }
                                @endphp

                                @if($call_link && !$hasNoCallBadge && !$hasAuctionBadge)
                                    <button type="button" wire:click="openCallModal" id="call_link"
                                            wire:loading.attr="disabled" wire:target="openCallModal"
                                            style="direction: ltr"
                                            class="group relative md:inline-flex h-[calc(48px+8px)] items-center justify-center rounded-lg py-1 pr-6 pl-14 font-medium text-blue-500 w-full mt-2 dark:bg-blue-700 bg-blue-100 dark:text-white hidden hover:text-white">
                                        <span class="z-10 pl-2 group-hover:text-white hover:text-white">
                                        @lang('messages.phone_call')
                                        </span>
                                        <div
                                            class="absolute left-1 inline-flex h-12 w-12 items-center justify-end rounded-lg transition-[width] group-hover:w-[calc(100%-8px)] bg-blue-500">
                                            <div class="me-3.5 flex items-center justify-center">
                                                <svg wire:loading.remove wire:target="openCallModal" width="20"
                                                     height="20" viewBox="0 0 24 24" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M3 5.5C3 14.0604 9.93959 21 18.5 21C18.8862 21 19.2691 20.9859 19.6483 20.9581C20.0834 20.9262 20.3009 20.9103 20.499 20.7963C20.663 20.7019 20.8185 20.5345 20.9007 20.364C21 20.1582 21 19.9181 21 19.438V16.6207C21 16.2169 21 16.015 20.9335 15.842C20.8749 15.6891 20.7795 15.553 20.6559 15.4456C20.516 15.324 20.3262 15.255 19.9468 15.117L16.74 13.9509C16.2985 13.7904 16.0777 13.7101 15.8683 13.7237C15.6836 13.7357 15.5059 13.7988 15.3549 13.9058C15.1837 14.0271 15.0629 14.2285 14.8212 14.6314L14 16C11.3501 14.7999 9.2019 12.6489 8 10L9.36863 9.17882C9.77145 8.93713 9.97286 8.81628 10.0942 8.64506C10.2012 8.49408 10.2643 8.31637 10.2763 8.1317C10.2899 7.92227 10.2096 7.70153 10.0491 7.26005L8.88299 4.05321C8.745 3.67376 8.67601 3.48403 8.55442 3.3441C8.44701 3.22049 8.31089 3.12515 8.15802 3.06645C7.98496 3 7.78308 3 7.37932 3H4.56201C4.08188 3 3.84181 3 3.63598 3.09925C3.4655 3.18146 3.29814 3.33701 3.2037 3.50103C3.08968 3.69907 3.07375 3.91662 3.04189 4.35173C3.01413 4.73086 3 5.11378 3 5.5Z"
                                                            stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </g>
                                                </svg>
                                                <svg wire:loading wire:target="openCallModal"
                                                     class="h-5 w-5 animate-spin text-white"
                                                     viewBox="0 0 24 24" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor"
                                                            stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                          d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </button>

                                    @if($shouldShowChat && !\App\Helpers\Tools::isMobile())
                                        <button
                                            class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                            href="{{ route('ad_conversation', ['ad' => $ad]) }}" wire:navigate
                                            rel="nofollow" data-nosnippet>
                                            <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <g id="Communication / Chat_Conversation">
                                                        <path id="Vector"
                                                              d="M16 8H20C20.5523 8 21 8.44772 21 9V20L17.667 17.231C17.4875 17.0818 17.2608 17 17.0273 17H9C8.44771 17 8 16.5523 8 16V13M16 8V5C16 4.44772 15.5523 4 15 4H4C3.44772 4 3 4.44772 3 5V16.0003L6.33301 13.2308C6.51255 13.0817 6.73924 13 6.97266 13H8M16 8V12C16 12.5523 15.5523 13 15 13H8"
                                                              stroke="CurrentColor" stroke-width="2"
                                                              stroke-linecap="round"
                                                              stroke-linejoin="round"></path>
                                                    </g>
                                                </g>
                                            </svg>
                                            @lang('messages.online_chat')
                                        </button>
                                    @endif
                                    @if(\App\Helpers\Configs::get('contactMethod_whatsapp', 0) && $ad->user?->phone)
                                        <a class="block w-full px-3 py-2 mt-2 text-center text-green-500 bg-green-100 rounded-lg rtl:me-2 ms-auto dark:bg-green-600 md:text-right ltr:md:text-left dark:text-white"
                                           href="https://wa.me/98{{ intval($ad->user?->phone) . '?text=' . route('ad.view' , [$ad])) . "%0A%0A" .  urlencode(\App\Helpers\Configs::get('whatsapp_message' , __('ui.Hello,_I_called_about_the_ad_you_posted'))}}"
                                           target="_blank">
                                            <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M2 22L3.41152 16.8691C2.54422 15.3639 2.08876 13.6568 2.09099 11.9196C2.08095 6.44549 6.52644 2 11.99 2C14.6417 2 17.1315 3.02806 19.0062 4.9034C19.9303 5.82266 20.6627 6.91616 21.1611 8.12054C21.6595 9.32492 21.9139 10.6162 21.9096 11.9196C21.9096 17.3832 17.4641 21.8287 12 21.8287C10.3368 21.8287 8.71374 21.4151 7.26204 20.6192L2 22ZM7.49424 18.8349L7.79675 19.0162C9.06649 19.7676 10.5146 20.1644 11.99 20.1654C16.5264 20.1654 20.2263 16.4662 20.2263 11.9291C20.2263 9.73176 19.3696 7.65554 17.8168 6.1034C17.0533 5.33553 16.1453 4.72636 15.1453 4.31101C14.1452 3.89565 13.0728 3.68232 11.99 3.68331C7.44343 3.6839 3.74476 7.38316 3.74476 11.9202C3.74476 13.4724 4.17843 14.995 5.00502 16.3055L5.19645 16.618L4.35982 19.662L7.49483 18.8354L7.49424 18.8349Z"
                                                        fill="CurrentColor"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M9.52024 7.76662C9.33885 7.35303 9.13737 7.34298 8.96603 7.34298C8.81477 7.33294 8.65288 7.33294 8.48154 7.33294C8.32083 7.33294 8.04845 7.39321 7.81684 7.64549C7.58464 7.89719 6.95007 8.49217 6.95007 9.71167C6.95007 10.9318 7.83693 12.1111 7.95805 12.2724C8.07858 12.4337 9.67149 15.0139 12.192 16.0124C14.2883 16.839 14.712 16.6777 15.1657 16.6269C15.6189 16.5767 16.6275 16.0325 16.839 15.4476C17.0405 14.8733 17.0405 14.3693 16.9802 14.2682C16.9199 14.1678 16.748 14.1069 16.5064 13.9758C16.2541 13.8552 15.0446 13.2502 14.813 13.1693C14.5808 13.0889 14.4195 13.0487 14.2582 13.2904C14.0969 13.5427 13.623 14.0969 13.4724 14.2582C13.3306 14.4195 13.1799 14.4396 12.9377 14.3185C12.686 14.1979 11.8895 13.9356 10.9418 13.0889C10.2056 12.4331 9.71167 11.6171 9.56041 11.3755C9.41979 11.1232 9.54032 10.992 9.67149 10.8709C9.78257 10.7604 9.92378 10.579 10.0449 10.4378C10.1654 10.296 10.2056 10.1855 10.2966 10.0242C10.377 9.86292 10.3368 9.71167 10.2765 9.59114C10.2157 9.48006 9.74239 8.25997 9.52024 7.76603V7.76662Z"
                                                          fill="CurrentColor"></path>
                                                </g>
                                            </svg>
                                            @lang('ui.message_in_whatsapp')
                                        </a>
                                    @endif
                                @elseif($ad->user?->phone)
                                    @auth
                                        <a class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                           href="{{ route('pricing') }}" wire:navigate rel="nofollow" data-nosnippet>
                                            <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <g id="Communication / Chat_Conversation">
                                                        <path id="Vector"
                                                              d="M16 8H20C20.5523 8 21 8.44772 21 9V20L17.667 17.231C17.4875 17.0818 17.2608 17 17.0273 17H9C8.44771 17 8 16.5523 8 16V13M16 8V5C16 4.44772 15.5523 4 15 4H4C3.44772 4 3 4.44772 3 5V16.0003L6.33301 13.2308C6.51255 13.0817 6.73924 13 6.97266 13H8M16 8V12C16 12.5523 15.5523 13 15 13H8"
                                                              stroke="CurrentColor" stroke-width="2"
                                                              stroke-linecap="round"
                                                              stroke-linejoin="round"></path>
                                                    </g>
                                                </g>
                                            </svg>
                                            <span class="text-xs">@lang('ui.send_message_for_premium_members')</span>
                                        </a>

                                        <a id="call_link" href="{{ route('pricing') }}" wire:navigate rel="nofollow"
                                           data-nosnippet
                                           class="group relative md:inline-flex h-[calc(48px+8px)] items-center justify-center rounded-lg py-1 pr-6 pl-14 font-medium text-blue-500 w-full mt-2 dark:bg-blue-700 bg-blue-100 hover:text-white dark:text-white  hidden">
                            <span class="z-10 pl-2 text-xs group-hover:text-white">
                                <span style="direction: rtl !important;">
                                    @lang('ui.upgrade_account_to_view_contact')
                                </span>
                            </span>
                                            <div
                                                class="absolute left-1 inline-flex h-12 w-12 items-center justify-end rounded-lg transition-[width] group-hover:w-[calc(100%-8px)] bg-blue-500">
                                                <div class="me-3.5 flex items-center justify-center text-white">
                                                    <svg class="" width="20" height="20"
                                                         viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                           stroke-linejoin="round"></g>
                                                        <g id="SVGRepo_iconCarrier">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                  d="M12 3a5 5 0 0 1 5 5v2.005c.77.015 1.246.07 1.635.268a2.5 2.5 0 0 1 1.092 1.092C20 11.9 20 12.6 20 14v3c0 1.4 0 2.1-.273 2.635a2.5 2.5 0 0 1-1.092 1.092C18.1 21 17.4 21 16 21H8c-1.4 0-2.1 0-2.635-.273a2.5 2.5 0 0 1-1.093-1.092C4 19.1 4 18.4 4 17v-3c0-1.4 0-2.1.272-2.635a2.5 2.5 0 0 1 1.093-1.092c.389-.199.865-.253 1.635-.268V8a5 5 0 0 1 5-5zm3 5v2H9V8a3 3 0 1 1 6 0z"
                                                                  fill="CurrentColor"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </a>
                                    @endauth
                                    @guest

                                        <a class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                           href="{{ route('login') }}" wire:navigate rel="nofollow"
                                           data-nosnippet>
                                            <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <g id="Communication / Chat_Conversation">
                                                        <path id="Vector"
                                                              d="M16 8H20C20.5523 8 21 8.44772 21 9V20L17.667 17.231C17.4875 17.0818 17.2608 17 17.0273 17H9C8.44771 17 8 16.5523 8 16V13M16 8V5C16 4.44772 15.5523 4 15 4H4C3.44772 4 3 4.44772 3 5V16.0003L6.33301 13.2308C6.51255 13.0817 6.73924 13 6.97266 13H8M16 8V12C16 12.5523 15.5523 13 15 13H8"
                                                              stroke="CurrentColor" stroke-width="2"
                                                              stroke-linecap="round"
                                                              stroke-linejoin="round"></path>
                                                    </g>
                                                </g>
                                            </svg>
                                            <span class="text-xs">@lang('ui.send_message_for_members')</span>
                                        </a>

                                        <a id="call_link" href="{{ route('login') }}" wire:navigate rel="nofollow"
                                           data-nosnippet
                                           class="group relative md:inline-flex h-[calc(48px+8px)] items-center justify-center rounded-lg py-1 pr-6 pl-14 font-medium text-blue-500 w-full mt-2 dark:bg-blue-700 bg-blue-100 hover:text-white dark:text-white  hidden">
                            <span class="z-10 pl-2 text-xs group-hover:text-white">
                                <span style="direction: rtl !important;">
                                    @lang('ui.login_to_view_contact')
                                </span>
                            </span>
                                            <div
                                                class="absolute left-1 inline-flex h-12 w-12 items-center justify-end rounded-lg transition-[width] group-hover:w-[calc(100%-8px)] bg-blue-500">
                                                <div class="me-3.5 flex items-center justify-center text-white">
                                                    <svg class="" width="20" height="20"
                                                         viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                           stroke-linejoin="round"></g>
                                                        <g id="SVGRepo_iconCarrier">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                  d="M12 3a5 5 0 0 1 5 5v2.005c.77.015 1.246.07 1.635.268a2.5 2.5 0 0 1 1.092 1.092C20 11.9 20 12.6 20 14v3c0 1.4 0 2.1-.273 2.635a2.5 2.5 0 0 1-1.092 1.092C18.1 21 17.4 21 16 21H8c-1.4 0-2.1 0-2.635-.273a2.5 2.5 0 0 1-1.093-1.092C4 19.1 4 18.4 4 17v-3c0-1.4 0-2.1.272-2.635a2.5 2.5 0 0 1 1.093-1.092c.389-.199.865-.253 1.635-.268V8a5 5 0 0 1 5-5zm3 5v2H9V8a3 3 0 1 1 6 0z"
                                                                  fill="CurrentColor"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </a>
                                    @endguest
                                @endif
                            @endif

                            @php
                                // Check whether chat should be shown (for the section outside call_link)
                                $shouldShowChatOuter = false;
                                $hasAuctionBadgeOuter = false;
                                if ($ad->badges) {
                                    $badges = json_decode($ad->badges, true);
                                    if (is_array($badges) && in_array('Auction', $badges)) {
                                        $hasAuctionBadgeOuter = true;
                                    }
                                }
                                if (\App\Helpers\Configs::get('Chat_feature', 1) && !$hasAuctionBadgeOuter) {
                                    $hasNoCallBadgeOuter = false;
                                    $hasNoChatBadgeOuter = false;
                                    if ($ad->badges) {
                                        $badges = json_decode($ad->badges, true);
                                        if (is_array($badges)) {
                                            if (in_array('NoCall', $badges)) {
                                                $hasNoCallBadgeOuter = true;
                                            }
                                            if (in_array('NoChat', $badges)) {
                                                $hasNoChatBadgeOuter = true;
                                            }
                                        }
                                    }
                                    // If allow_chat is enabled or the user can view the phone number
                                    // Even if the NoCall badge exists, chat is shown (when Chat_feature is enabled)
                                    $shouldShowChatOuter = !$hasNoChatBadgeOuter && ($allow_chat || ($call_link && !$hasNoCallBadgeOuter) || $hasNoCallBadgeOuter);
                                }
                            @endphp

                            @if(!$show_number && $shouldShowChatOuter && !$hasAuctionBadgeOuter && !\App\Helpers\Tools::isMobile())
                                <a class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                   href="{{ route('ad_conversation', ['ad' => $ad]) }}" wire:navigate rel="nofollow"
                                   data-nosnippet>
                                    <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <g id="Communication / Chat_Conversation">
                                                <path id="Vector"
                                                      d="M16 8H20C20.5523 8 21 8.44772 21 9V20L17.667 17.231C17.4875 17.0818 17.2608 17 17.0273 17H9C8.44771 17 8 16.5523 8 16V13M16 8V5C16 4.44772 15.5523 4 15 4H4C3.44772 4 3 4.44772 3 5V16.0003L6.33301 13.2308C6.51255 13.0817 6.73924 13 6.97266 13H8M16 8V12C16 12.5523 15.5523 13 15 13H8"
                                                      stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                      stroke-linejoin="round"></path>
                                            </g>
                                        </g>
                                    </svg>
                                    @lang('messages.online_chat')
                                </a>
                            @endif
                        @endif

                        @if($init && $ad->price && $allow_secure_payment && !\App\Helpers\Configs::get('Pricing_module' ,0))
                            @if($isOutOfStock)
                                <div
                                    class="block w-full px-3 py-2 mt-2 text-center text-gray-500 bg-gray-100 rounded-lg rtl:me-2 ms-auto dark:bg-gray-700 dark:text-gray-200 md:text-right ltr:md:text-left"
                                    data-nosnippet>
                                    {{ \App\Helpers\Configs::get('out_of_stock_label') ?: __('wallet.out_of_stock') }}
                                </div>
                            @else
                                <a class="block w-full px-3 py-2 mt-2 text-center text-green-500 bg-green-100 rounded-lg rtl:me-2 ms-auto dark:bg-green-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                   href="{{ route('start_securePayment' , ['ad' => $ad]) }}" wire:navigate
                                   rel="nofollow"
                                   data-nosnippet>
                                    <div>
                                        <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                                    <path fill-rule="nonzero"
                                                          d="M11 2l7.298 2.28a1 1 0 0 1 .702.955V7h2a1 1 0 0 1 1 1v2H9V8a1 1 0 0 1 1-1h7V5.97l-6-1.876L5 5.97v7.404a4 4 0 0 0 1.558 3.169l.189.136L11 19.58 14.782 17H10a1 1 0 0 1-1-1v-4h13v4a1 1 0 0 1-1 1l-3.22.001c-.387.51-.857.96-1.4 1.33L11 22l-5.38-3.668A6 6 0 0 1 3 13.374V5.235a1 1 0 0 1 .702-.954L11 2z"></path>
                                                </g>
                                            </g>
                                        </svg>
                                        @lang('wallet.start_secure_transaction')
                                    </div>
                                </a>
                            @endif
                        @endif

                        @if(\App\Helpers\Configs::get('CustomModuleJonobGardi_module' , 0) && $ad->status == 'published' && $ad->price && ($ad->price >= \App\Helpers\Configs::get('credit_payment_minimum_amount' , 20000000)))
                            <a class="block w-full px-3 py-2 mt-2 text-center text-green-500 bg-green-100 rounded-lg rtl:me-2 ms-auto dark:bg-green-600 md:text-right ltr:md:text-left dark:text-blue-100"
                               href="{{ route('start_transaction', ['ad' => $ad]) }}" wire:navigate rel="nofollow"
                               data-nosnippet>
                                <div>
                                    <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8.78355 21.9999C7.09836 21.2478 5.70641 20.0758 4.7915 18.5068"
                                                  stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M14.8252 2.18595C16.5021 1.70882 18.2333 2.16305 19.4417 3.39724"
                                                  stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path
                                                d="M4.0106 8.36655L3.63846 7.71539L4.0106 8.36655ZM6.50218 8.86743L7.15007 8.48962L6.50218 8.86743ZM3.2028 10.7531L2.55491 11.1309H2.55491L3.2028 10.7531ZM7.69685 3.37253L8.34474 2.99472V2.99472L7.69685 3.37253ZM8.53873 4.81624L7.89085 5.19405L8.53873 4.81624ZM10.4165 9.52517C10.6252 9.88299 11.0844 10.0039 11.4422 9.79524C11.8 9.58659 11.9209 9.12736 11.7123 8.76955L10.4165 9.52517ZM7.53806 12.1327C7.74672 12.4905 8.20594 12.6114 8.56376 12.4027C8.92158 12.1941 9.0425 11.7349 8.83384 11.377L7.53806 12.1327ZM4.39747 5.25817L3.74958 5.63598L4.39747 5.25817ZM11.8381 2.9306L12.486 2.55279V2.55279L11.8381 2.9306ZM14.3638 7.26172L15.0117 6.88391L14.3638 7.26172ZM16.0475 10.1491L16.4197 10.8003C16.5934 10.701 16.7202 10.5365 16.772 10.3433C16.8238 10.15 16.7962 9.94413 16.6954 9.77132L16.0475 10.1491ZM17.6632 5.37608L17.0153 5.75389L17.6632 5.37608ZM20.1888 9.7072L20.8367 9.32939V9.32939L20.1888 9.7072ZM6.99128 17.2497L7.63917 16.8719L6.99128 17.2497ZM16.9576 19.2533L16.5854 18.6021L16.9576 19.2533ZM13.784 15.3C13.9927 15.6578 14.4519 15.7787 14.8097 15.5701C15.1676 15.3614 15.2885 14.9022 15.0798 14.5444L13.784 15.3ZM4.38275 9.0177C5.01642 8.65555 5.64023 8.87817 5.85429 9.24524L7.15007 8.48962C6.4342 7.26202 4.82698 7.03613 3.63846 7.71539L4.38275 9.0177ZM3.63846 7.71539C2.44761 8.39597 1.83532 9.8969 2.55491 11.1309L3.85068 10.3753C3.64035 10.0146 3.75139 9.37853 4.38275 9.0177L3.63846 7.71539ZM7.04896 3.75034L7.89085 5.19405L9.18662 4.43843L8.34474 2.99472L7.04896 3.75034ZM7.89085 5.19405L10.4165 9.52517L11.7123 8.76955L9.18662 4.43843L7.89085 5.19405ZM8.83384 11.377L7.15007 8.48962L5.85429 9.24524L7.53806 12.1327L8.83384 11.377ZM7.15007 8.48962L5.04535 4.88036L3.74958 5.63598L5.85429 9.24524L7.15007 8.48962ZM5.57742 3.5228C6.21109 3.16065 6.8349 3.38327 7.04896 3.75034L8.34474 2.99472C7.62887 1.76712 6.02165 1.54123 4.83313 2.22048L5.57742 3.5228ZM4.83313 2.22048C3.64228 2.90107 3.02999 4.40199 3.74958 5.63598L5.04535 4.88036C4.83502 4.51967 4.94606 3.88363 5.57742 3.5228L4.83313 2.22048ZM11.1902 3.30841L13.7159 7.63953L15.0117 6.88391L12.486 2.55279L11.1902 3.30841ZM13.7159 7.63953L15.3997 10.5269L16.6954 9.77132L15.0117 6.88391L13.7159 7.63953ZM9.71869 3.08087C10.3524 2.71872 10.9762 2.94134 11.1902 3.30841L12.486 2.55279C11.7701 1.32519 10.1629 1.0993 8.9744 1.77855L9.71869 3.08087ZM8.9744 1.77855C7.78355 2.45914 7.17126 3.96006 7.89085 5.19405L9.18662 4.43843C8.97629 4.07774 9.08733 3.4417 9.71869 3.08087L8.9744 1.77855ZM17.0153 5.75389L19.5409 10.085L20.8367 9.32939L18.311 4.99827L17.0153 5.75389ZM15.5437 5.52635C16.1774 5.1642 16.8012 5.38682 17.0153 5.75389L18.311 4.99827C17.5952 3.77068 15.988 3.54478 14.7994 4.22404L15.5437 5.52635ZM14.7994 4.22404C13.6086 4.90462 12.9963 6.40555 13.7159 7.63953L15.0117 6.88391C14.8013 6.52322 14.9124 5.88718 15.5437 5.52635L14.7994 4.22404ZM2.55491 11.1309L6.34339 17.6276L7.63917 16.8719L3.85068 10.3753L2.55491 11.1309ZM16.5854 18.6021C13.2185 20.5264 9.24811 19.631 7.63917 16.8719L6.34339 17.6276C8.45414 21.2472 13.4079 22.1458 17.3297 19.9045L16.5854 18.6021ZM19.5409 10.085C21.1461 12.8377 19.9501 16.6792 16.5854 18.6021L17.3297 19.9045C21.2539 17.6618 22.9512 12.9554 20.8367 9.32939L19.5409 10.085ZM15.0798 14.5444C14.4045 13.3863 14.8772 11.6818 16.4197 10.8003L15.6754 9.49797C13.5735 10.6993 12.5995 13.2687 13.784 15.3L15.0798 14.5444Z"
                                                fill="CurrentColor"></path>
                                        </g>
                                    </svg>
                                    @lang('wallet.start_transaction')
                                </div>
                            </a>
                        @endif

                        @if(\App\Helpers\Configs::get('Auction_module', 0))
                            @livewire('auction::ad.auction-info', ['ad' => $ad], key('auction-info-' . $ad->id))
                        @endif

                        @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
                            @livewire('digitalfile::ad.digital-file-purchase', ['ad' => $ad], key('digital-file-purchase-' . $ad->id))
                        @endif

                        @if($init)
                            @auth
                                @can('update', $ad)
                                    @if(!$ad->deleted_at || auth()->user()->is_admin)

                                        <hr class="my-4 max-w-[80%] mx-auto border-slate-500/50" wire:transition>

                                        <a class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                           wire:transition
                                           href="{{ route('ad.edit', ['ad' => $ad]) }}" wire:navigate>
                                            <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M12 8.25C9.92894 8.25 8.25 9.92893 8.25 12C8.25 14.0711 9.92894 15.75 12 15.75C14.0711 15.75 15.75 14.0711 15.75 12C15.75 9.92893 14.0711 8.25 12 8.25ZM9.75 12C9.75 10.7574 10.7574 9.75 12 9.75C13.2426 9.75 14.25 10.7574 14.25 12C14.25 13.2426 13.2426 14.25 12 14.25C10.7574 14.25 9.75 13.2426 9.75 12Z"
                                                          fill="CurrentColor"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M11.9747 1.25C11.5303 1.24999 11.1592 1.24999 10.8546 1.27077C10.5375 1.29241 10.238 1.33905 9.94761 1.45933C9.27379 1.73844 8.73843 2.27379 8.45932 2.94762C8.31402 3.29842 8.27467 3.66812 8.25964 4.06996C8.24756 4.39299 8.08454 4.66251 7.84395 4.80141C7.60337 4.94031 7.28845 4.94673 7.00266 4.79568C6.64714 4.60777 6.30729 4.45699 5.93083 4.40743C5.20773 4.31223 4.47642 4.50819 3.89779 4.95219C3.64843 5.14353 3.45827 5.3796 3.28099 5.6434C3.11068 5.89681 2.92517 6.21815 2.70294 6.60307L2.67769 6.64681C2.45545 7.03172 2.26993 7.35304 2.13562 7.62723C1.99581 7.91267 1.88644 8.19539 1.84541 8.50701C1.75021 9.23012 1.94617 9.96142 2.39016 10.5401C2.62128 10.8412 2.92173 11.0602 3.26217 11.2741C3.53595 11.4461 3.68788 11.7221 3.68786 12C3.68785 12.2778 3.53592 12.5538 3.26217 12.7258C2.92169 12.9397 2.62121 13.1587 2.39007 13.4599C1.94607 14.0385 1.75012 14.7698 1.84531 15.4929C1.88634 15.8045 1.99571 16.0873 2.13552 16.3727C2.26983 16.6469 2.45535 16.9682 2.67758 17.3531L2.70284 17.3969C2.92507 17.7818 3.11058 18.1031 3.28089 18.3565C3.45817 18.6203 3.64833 18.8564 3.89769 19.0477C4.47632 19.4917 5.20763 19.6877 5.93073 19.5925C6.30717 19.5429 6.647 19.3922 7.0025 19.2043C7.28833 19.0532 7.60329 19.0596 7.8439 19.1986C8.08452 19.3375 8.24756 19.607 8.25964 19.9301C8.27467 20.3319 8.31403 20.7016 8.45932 21.0524C8.73843 21.7262 9.27379 22.2616 9.94761 22.5407C10.238 22.661 10.5375 22.7076 10.8546 22.7292C11.1592 22.75 11.5303 22.75 11.9747 22.75H12.0252C12.4697 22.75 12.8407 22.75 13.1454 22.7292C13.4625 22.7076 13.762 22.661 14.0524 22.5407C14.7262 22.2616 15.2616 21.7262 15.5407 21.0524C15.686 20.7016 15.7253 20.3319 15.7403 19.93C15.7524 19.607 15.9154 19.3375 16.156 19.1985C16.3966 19.0596 16.7116 19.0532 16.9974 19.2042C17.3529 19.3921 17.6927 19.5429 18.0692 19.5924C18.7923 19.6876 19.5236 19.4917 20.1022 19.0477C20.3516 18.8563 20.5417 18.6203 20.719 18.3565C20.8893 18.1031 21.0748 17.7818 21.297 17.3969L21.3223 17.3531C21.5445 16.9682 21.7301 16.6468 21.8644 16.3726C22.0042 16.0872 22.1135 15.8045 22.1546 15.4929C22.2498 14.7697 22.0538 14.0384 21.6098 13.4598C21.3787 13.1586 21.0782 12.9397 20.7378 12.7258C20.464 12.5538 20.3121 12.2778 20.3121 11.9999C20.3121 11.7221 20.464 11.4462 20.7377 11.2742C21.0783 11.0603 21.3788 10.8414 21.6099 10.5401C22.0539 9.96149 22.2499 9.23019 22.1547 8.50708C22.1136 8.19546 22.0043 7.91274 21.8645 7.6273C21.7302 7.35313 21.5447 7.03183 21.3224 6.64695L21.2972 6.60318C21.0749 6.21825 20.8894 5.89688 20.7191 5.64347C20.5418 5.37967 20.3517 5.1436 20.1023 4.95225C19.5237 4.50826 18.7924 4.3123 18.0692 4.4075C17.6928 4.45706 17.353 4.60782 16.9975 4.79572C16.7117 4.94679 16.3967 4.94036 16.1561 4.80144C15.9155 4.66253 15.7524 4.39297 15.7403 4.06991C15.7253 3.66808 15.686 3.2984 15.5407 2.94762C15.2616 2.27379 14.7262 1.73844 14.0524 1.45933C13.762 1.33905 13.4625 1.29241 13.1454 1.27077C12.8407 1.24999 12.4697 1.24999 12.0252 1.25H11.9747ZM10.5216 2.84515C10.5988 2.81319 10.716 2.78372 10.9567 2.76729C11.2042 2.75041 11.5238 2.75 12 2.75C12.4762 2.75 12.7958 2.75041 13.0432 2.76729C13.284 2.78372 13.4012 2.81319 13.4783 2.84515C13.7846 2.97202 14.028 3.21536 14.1548 3.52165C14.1949 3.61826 14.228 3.76887 14.2414 4.12597C14.271 4.91835 14.68 5.68129 15.4061 6.10048C16.1321 6.51968 16.9974 6.4924 17.6984 6.12188C18.0143 5.9549 18.1614 5.90832 18.265 5.89467C18.5937 5.8514 18.9261 5.94047 19.1891 6.14228C19.2554 6.19312 19.3395 6.27989 19.4741 6.48016C19.6125 6.68603 19.7726 6.9626 20.0107 7.375C20.2488 7.78741 20.4083 8.06438 20.5174 8.28713C20.6235 8.50382 20.6566 8.62007 20.6675 8.70287C20.7108 9.03155 20.6217 9.36397 20.4199 9.62698C20.3562 9.70995 20.2424 9.81399 19.9397 10.0041C19.2684 10.426 18.8122 11.1616 18.8121 11.9999C18.8121 12.8383 19.2683 13.574 19.9397 13.9959C20.2423 14.186 20.3561 14.29 20.4198 14.373C20.6216 14.636 20.7107 14.9684 20.6674 15.2971C20.6565 15.3799 20.6234 15.4961 20.5173 15.7128C20.4082 15.9355 20.2487 16.2125 20.0106 16.6249C19.7725 17.0373 19.6124 17.3139 19.474 17.5198C19.3394 17.72 19.2553 17.8068 19.189 17.8576C18.926 18.0595 18.5936 18.1485 18.2649 18.1053C18.1613 18.0916 18.0142 18.045 17.6983 17.8781C16.9973 17.5075 16.132 17.4803 15.4059 17.8995C14.68 18.3187 14.271 19.0816 14.2414 19.874C14.228 20.2311 14.1949 20.3817 14.1548 20.4784C14.028 20.7846 13.7846 21.028 13.4783 21.1549C13.4012 21.1868 13.284 21.2163 13.0432 21.2327C12.7958 21.2496 12.4762 21.25 12 21.25C11.5238 21.25 11.2042 21.2496 10.9567 21.2327C10.716 21.2163 10.5988 21.1868 10.5216 21.1549C10.2154 21.028 9.97201 20.7846 9.84514 20.4784C9.80512 20.3817 9.77195 20.2311 9.75859 19.874C9.72896 19.0817 9.31997 18.3187 8.5939 17.8995C7.86784 17.4803 7.00262 17.5076 6.30158 17.8781C5.98565 18.0451 5.83863 18.0917 5.73495 18.1053C5.40626 18.1486 5.07385 18.0595 4.81084 17.8577C4.74458 17.8069 4.66045 17.7201 4.52586 17.5198C4.38751 17.314 4.22736 17.0374 3.98926 16.625C3.75115 16.2126 3.59171 15.9356 3.4826 15.7129C3.37646 15.4962 3.34338 15.3799 3.33248 15.2971C3.28921 14.9684 3.37828 14.636 3.5801 14.373C3.64376 14.2901 3.75761 14.186 4.0602 13.9959C4.73158 13.5741 5.18782 12.8384 5.18786 12.0001C5.18791 11.1616 4.73165 10.4259 4.06021 10.004C3.75769 9.81389 3.64385 9.70987 3.58019 9.62691C3.37838 9.3639 3.28931 9.03149 3.33258 8.7028C3.34348 8.62001 3.37656 8.50375 3.4827 8.28707C3.59181 8.06431 3.75125 7.78734 3.98935 7.37493C4.22746 6.96253 4.3876 6.68596 4.52596 6.48009C4.66055 6.27983 4.74468 6.19305 4.81093 6.14222C5.07395 5.9404 5.40636 5.85133 5.73504 5.8946C5.83873 5.90825 5.98576 5.95483 6.30173 6.12184C7.00273 6.49235 7.86791 6.51962 8.59394 6.10045C9.31998 5.68128 9.72896 4.91837 9.75859 4.12602C9.77195 3.76889 9.80512 3.61827 9.84514 3.52165C9.97201 3.21536 10.2154 2.97202 10.5216 2.84515Z"
                                                          fill="CurrentColor"></path>
                                                </g>
                                            </svg>
                                            @text('ads.manage_ad')
                                        </a>

                                        @if(\App\Helpers\Configs::get('OpeningHours_module'))
                                            <a class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                               wire:transition
                                               href="{{ route('select-opening-hours', ['ad' => $ad]) }}" wire:navigate>
                                                <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M9 20H6C3.79086 20 2 18.2091 2 16V7C2 4.79086 3.79086 3 6 3H17C19.2091 3 21 4.79086 21 7V10"
                                                            stroke="CurrentColor" stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M8 2V4" stroke="CurrentColor" stroke-width="2"
                                                              stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M15 2V4" stroke="CurrentColor" stroke-width="2"
                                                              stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M2 8H21" stroke="CurrentColor" stroke-width="2"
                                                              stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M18.5 15.6429L17 17.1429" stroke="CurrentColor"
                                                              stroke-width="2" stroke-linecap="round"
                                                              stroke-linejoin="round"></path>
                                                        <circle cx="17" cy="17" r="5" stroke="CurrentColor"
                                                                stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"></circle>
                                                    </g>
                                                </svg>
                                                @text('ui.change_opening_schedule')
                                            </a>
                                        @endif

                                        @if(\App\Helpers\Configs::get('Pricing_module' ,0))
                                            <a class="block w-full px-3 py-2 mt-2 text-center text-blue-500 bg-blue-100 rounded-lg rtl:me-2 ms-auto dark:bg-blue-600 md:text-right ltr:md:text-left dark:text-blue-100"
                                               wire:transition
                                               href="{{ route('ad_pricing', ['ad' => $ad]) }}" wire:navigate
                                               rel="nofollow" data-nosnippet>
                                                <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M10 19H6.2C5.0799 19 4.51984 19 4.09202 18.782C3.71569 18.5903 3.40973 18.2843 3.21799 17.908C3 17.4802 3 16.9201 3 15.8V8.2C3 7.07989 3 6.51984 3.21799 6.09202C3.40973 5.71569 3.71569 5.40973 4.09202 5.21799C4.51984 5 5.0799 5 6.2 5H17.8C18.9201 5 19.4802 5 19.908 5.21799C20.2843 5.40973 20.5903 5.71569 20.782 6.09202C21 6.51984 21 7.0799 21 8.2V8.5M9 9.5V8.5M9 9.5H11.0001M9 9.5C7.88279 9.49998 7.00244 9.62616 7.0001 10.8325C6.99834 11.7328 7.00009 12 9.00009 12C11.0001 12 11.0001 12.2055 11.0001 13.1667C11.0001 13.889 11 14.5 9 14.5M9 15.5V14.5M9 14.5L7.0001 14.5M14 10H17M14 20L16.025 19.595C16.2015 19.5597 16.2898 19.542 16.3721 19.5097C16.4452 19.4811 16.5147 19.4439 16.579 19.399C16.6516 19.3484 16.7152 19.2848 16.8426 19.1574L21 15C21.5523 14.4477 21.5523 13.5523 21 13C20.4477 12.4477 19.5523 12.4477 19 13L14.8426 17.1574C14.7152 17.2848 14.6516 17.3484 14.601 17.421C14.5561 17.4853 14.5189 17.5548 14.4903 17.6279C14.458 17.7102 14.4403 17.7985 14.405 17.975L14 20Z"
                                                            stroke="CurrentColor" stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </g>
                                                </svg>
                                                @text('ui.change_pricing')
                                            </a>
                                        @endif

                                        @if((\App\Helpers\Configs::get('allow_boost_ads' , 1)) || auth()->user()->is_admin())
                                            <a class="block w-full px-3 py-2 mt-2 text-center text-white border-2 border-rose-500 rounded-lg rtl:me-2 ms-auto md:text-right ltr:md:text-left bg-rose-500"
                                               wire:transition
                                               href="{{ route('ad_boost', ['ad' => $ad]) }}" wire:navigate>
                                                <svg class="inline-block ms-2 size-6 me-4" fill="CurrentColor"
                                                     viewBox="0 0 24 24"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path d="M12,10h7L8,22l3-9H5L13,2Z"></path>
                                                    </g>
                                                </svg>
                                                @text('ads.boost_ad')
                                            </a>
                                        @endif

                                    @endif
                                @endcan
                            @endauth
                        @endif

                        <div class="flex flex-row items-center content-center justify-center align-middle"
                             wire:loading.class="opacity-40 animate-pulse" wire:target="init , like , bookmark">
                            @auth
                                <button wire:click="like()" x-tooltip="'@lang('ui.like')'"
                                        class="flex-row inline-block px-3 py-2 mt-2 text-center rounded-lg me-auto text-rose-500 like_btn">
                                    @if($is_liked)
                                        <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M2 9.1371C2 14 6.01943 16.5914 8.96173 18.9109C10 19.7294 11 20.5 12 20.5C13 20.5 14 19.7294 15.0383 18.9109C17.9806 16.5914 22 14 22 9.1371C22 4.27416 16.4998 0.825464 12 5.50063C7.50016 0.825464 2 4.27416 2 9.1371Z"
                                                    fill="CurrentColor"></path>
                                            </g>
                                        </svg>
                                    @else
                                        <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M5.62436 4.4241C3.96537 5.18243 2.75 6.98614 2.75 9.13701C2.75 11.3344 3.64922 13.0281 4.93829 14.4797C6.00072 15.676 7.28684 16.6675 8.54113 17.6345C8.83904 17.8642 9.13515 18.0925 9.42605 18.3218C9.95208 18.7365 10.4213 19.1004 10.8736 19.3647C11.3261 19.6292 11.6904 19.7499 12 19.7499C12.3096 19.7499 12.6739 19.6292 13.1264 19.3647C13.5787 19.1004 14.0479 18.7365 14.574 18.3218C14.8649 18.0925 15.161 17.8642 15.4589 17.6345C16.7132 16.6675 17.9993 15.676 19.0617 14.4797C20.3508 13.0281 21.25 11.3344 21.25 9.13701C21.25 6.98614 20.0346 5.18243 18.3756 4.4241C16.7639 3.68739 14.5983 3.88249 12.5404 6.02065C12.399 6.16754 12.2039 6.25054 12 6.25054C11.7961 6.25054 11.601 6.16754 11.4596 6.02065C9.40166 3.88249 7.23607 3.68739 5.62436 4.4241ZM12 4.45873C9.68795 2.39015 7.09896 2.10078 5.00076 3.05987C2.78471 4.07283 1.25 6.42494 1.25 9.13701C1.25 11.8025 2.3605 13.836 3.81672 15.4757C4.98287 16.7888 6.41022 17.8879 7.67083 18.8585C7.95659 19.0785 8.23378 19.292 8.49742 19.4998C9.00965 19.9036 9.55954 20.3342 10.1168 20.6598C10.6739 20.9853 11.3096 21.2499 12 21.2499C12.6904 21.2499 13.3261 20.9853 13.8832 20.6598C14.4405 20.3342 14.9903 19.9036 15.5026 19.4998C15.7662 19.292 16.0434 19.0785 16.3292 18.8585C17.5898 17.8879 19.0171 16.7888 20.1833 15.4757C21.6395 13.836 22.75 11.8025 22.75 9.13701C22.75 6.42494 21.2153 4.07283 18.9992 3.05987C16.901 2.10078 14.3121 2.39015 12 4.45873Z"
                                                      fill="CurrentColor"></path>
                                            </g>
                                        </svg>
                                    @endif
                                    <span class="inline-block">{{ $ad->likes_count }}</span>
                                </button>
                                <button wire:loading.class="animate-pulse" wire:click="bookmark"
                                        x-tooltip="'@lang('ads.bookmark_ad')'"
                                        class="inline-block py-2 mt-2 text-center text-blue-600 rounded-lg dark:border-blue-800 ms-2">
                                    @if($is_bookmarked)
                                        <svg class="inline-block size-6 bi bi-bookmark-check-fill" viewBox="0 0 16 16"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill-rule="evenodd"
                                                      d="M2 15.5V2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.74.439L8 13.069l-5.26 2.87A.5.5 0 0 1 2 15.5zm8.854-9.646a.5.5 0 0 0-.708-.708L7.5 7.793 6.354 6.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"></path>
                                            </g>
                                        </svg>
                                    @else
                                        <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M17 3C18.1046 3 19 3.89543 19 5L19 19.0536C19 20.5893 17.341 21.552 16.0077 20.7901L12.9923 19.067C12.3774 18.7157 11.6226 18.7157 11.0077 19.067L7.99228 20.7901C6.65897 21.552 5 20.5893 5 19.0536L5 5C5 3.89543 5.89543 3 7 3L17 3Z"
                                                    stroke="CurrentColor" stroke-width="2"
                                                    stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                    @endif
                                </button>
                            @endauth
                            @guest
                                <button onclick="login_alert()"
                                        class="flex-row inline-block px-3 py-2 mt-2 text-center rounded-lg me-auto text-rose-500 like_btn">
                                    <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M5.62436 4.4241C3.96537 5.18243 2.75 6.98614 2.75 9.13701C2.75 11.3344 3.64922 13.0281 4.93829 14.4797C6.00072 15.676 7.28684 16.6675 8.54113 17.6345C8.83904 17.8642 9.13515 18.0925 9.42605 18.3218C9.95208 18.7365 10.4213 19.1004 10.8736 19.3647C11.3261 19.6292 11.6904 19.7499 12 19.7499C12.3096 19.7499 12.6739 19.6292 13.1264 19.3647C13.5787 19.1004 14.0479 18.7365 14.574 18.3218C14.8649 18.0925 15.161 17.8642 15.4589 17.6345C16.7132 16.6675 17.9993 15.676 19.0617 14.4797C20.3508 13.0281 21.25 11.3344 21.25 9.13701C21.25 6.98614 20.0346 5.18243 18.3756 4.4241C16.7639 3.68739 14.5983 3.88249 12.5404 6.02065C12.399 6.16754 12.2039 6.25054 12 6.25054C11.7961 6.25054 11.601 6.16754 11.4596 6.02065C9.40166 3.88249 7.23607 3.68739 5.62436 4.4241ZM12 4.45873C9.68795 2.39015 7.09896 2.10078 5.00076 3.05987C2.78471 4.07283 1.25 6.42494 1.25 9.13701C1.25 11.8025 2.3605 13.836 3.81672 15.4757C4.98287 16.7888 6.41022 17.8879 7.67083 18.8585C7.95659 19.0785 8.23378 19.292 8.49742 19.4998C9.00965 19.9036 9.55954 20.3342 10.1168 20.6598C10.6739 20.9853 11.3096 21.2499 12 21.2499C12.6904 21.2499 13.3261 20.9853 13.8832 20.6598C14.4405 20.3342 14.9903 19.9036 15.5026 19.4998C15.7662 19.292 16.0434 19.0785 16.3292 18.8585C17.5898 17.8879 19.0171 16.7888 20.1833 15.4757C21.6395 13.836 22.75 11.8025 22.75 9.13701C22.75 6.42494 21.2153 4.07283 18.9992 3.05987C16.901 2.10078 14.3121 2.39015 12 4.45873Z"
                                                  fill="CurrentColor"></path>
                                        </g>
                                    </svg>
                                    {{ $ad->likes_count }}
                                </button>

                                <button onclick="login_alert()"
                                        class="inline-block py-2 mt-2 text-center text-blue-600 rounded-lg dark:border-blue-800">
                                    <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M17 3C18.1046 3 19 3.89543 19 5L19 19.0536C19 20.5893 17.341 21.552 16.0077 20.7901L12.9923 19.067C12.3774 18.7157 11.6226 18.7157 11.0077 19.067L7.99228 20.7901C6.65897 21.552 5 20.5893 5 19.0536L5 5C5 3.89543 5.89543 3 7 3L17 3Z"
                                                stroke="CurrentColor" stroke-width="2" stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </button>
                            @endguest

                            <button onclick="share()" x-tooltip="'@lang('ui.share')'"
                                    class="py-2 mt-2 text-center text-blue-600 rounded-lg ms-2 me-2 md:text-right ad_share_btn">
                                <svg class="inline-block ms-2 size-6 me-4" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M12.7917 15.7991L14.2223 14.3676C16.5926 11.9959 16.5926 8.15054 14.2223 5.7788C11.8521 3.40707 8.0091 3.40707 5.63885 5.7788L2.77769 8.64174C0.407436 11.0135 0.407436 14.8588 2.77769 17.2306C3.87688 18.3304 5.29279 18.9202 6.73165 19"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        <path
                                            d="M11.2083 8.20092L9.77769 9.63239C7.40744 12.0041 7.40744 15.8495 9.77769 18.2212C12.1479 20.5929 15.9909 20.5929 18.3612 18.2212L21.2223 15.3583C23.5926 12.9865 23.5926 9.14118 21.2223 6.76945C20.1231 5.66957 18.7072 5.07976 17.2683 5"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                    </g>
                                </svg>
                            </button>
                        </div>

                        <hr class="my-4 max-w-[80%] mx-auto border-slate-500/50">

                        <button type="button" id="report" data-nosnippet
                                wire:loading.attr="disabled" wire:target="openReportModal"
                                class="block w-full my-2 text-sm font-light text-center rounded-lg text-neutral-500 dark:text-neutral-100"
                                wire:click="openReportModal">@text('ui.report_ad')
                            <svg wire:loading.remove wire:target="openReportModal" class="inline size-6 ms-2"
                                 viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M12 8L12 13" stroke="CurrentColor" stroke-width="2"
                                          stroke-linecap="round"></path>
                                    <path d="M12 16V15.9888" stroke="CurrentColor" stroke-width="2"
                                          stroke-linecap="round"></path>
                                    <path
                                        d="M3 12C3 4.5885 4.5885 3 12 3C19.4115 3 21 4.5885 21 12C21 19.4115 19.4115 21 12 21C4.5885 21 3 19.4115 3 12Z"
                                        stroke="CurrentColor" stroke-width="2"></path>
                                </g>
                            </svg>
                            <svg wire:loading wire:target="openReportModal"
                                 class="inline size-5 ms-2 animate-spin"
                                 viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                            </svg>
                        </button>

                        <div x-data="{
                                open_report_modal: @entangle('show_report_modal').live,
                                callOpen: @entangle('show_call_modal').live
                             }"
                             x-effect="
                                 if (open_report_modal || callOpen) {
                                     modalOpen = true;
                                 } else {
                                     modalOpen = false;
                                 }
                             "
                             x-cloak>

                            <span style="display: none" x-text="open_report_modal"></span>

                            <template x-teleport="body">
                                <div x-show="open_report_modal" x-cloak data-nosnippet
                                     class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-950/65 p-4 dark:bg-slate-950/80"
                                     @click="open_report_modal = false; modalOpen = false; $wire.closeReportModal()"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100"
                                     x-transition:leave-end="opacity-0"
                                     style="display: none;">
                                    <div
                                        class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-4 shadow-2xl shadow-slate-950/30 dark:border-slate-700 dark:bg-slate-900"
                                        @click.stop
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 scale-95"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-95">
                                        @auth()
                                            <form wire:submit="submitReport">
                                                <svg class="size-20 mx-auto block text-green-500 mb-4"
                                                     viewBox="0 0 24 24"
                                                     fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8C11 8.55228 11.4477 9 12 9C12.5523 9 13 8.55228 13 8Z"
                                                            fill="CurrentColor"></path>
                                                        <path
                                                            d="M12 17.75C12.4142 17.75 12.75 17.4142 12.75 17V11C12.75 10.5858 12.4142 10.25 12 10.25C11.5858 10.25 11.25 10.5858 11.25 11V17C11.25 17.4142 11.5858 17.75 12 17.75Z"
                                                            fill="CurrentColor"></path>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M12.0574 1.25H11.9426C9.63424 1.24999 7.82519 1.24998 6.41371 1.43975C4.96897 1.63399 3.82895 2.03933 2.93414 2.93414C2.03933 3.82895 1.63399 4.96897 1.43975 6.41371C1.24998 7.82519 1.24999 9.63422 1.25 11.9426V12.0574C1.24999 14.3658 1.24998 16.1748 1.43975 17.5863C1.63399 19.031 2.03933 20.1711 2.93414 21.0659C3.82895 21.9607 4.96897 22.366 6.41371 22.5603C7.82519 22.75 9.63423 22.75 11.9426 22.75H12.0574C14.3658 22.75 16.1748 22.75 17.5863 22.5603C19.031 22.366 20.1711 21.9607 21.0659 21.0659C21.9607 20.1711 22.366 19.031 22.5603 17.5863C22.75 16.1748 22.75 14.3658 22.75 12.0574V11.9426C22.75 9.63423 22.75 7.82519 22.5603 6.41371C22.366 4.96897 21.9607 3.82895 21.0659 2.93414C20.1711 2.03933 19.031 1.63399 17.5863 1.43975C16.1748 1.24998 14.3658 1.24999 12.0574 1.25ZM3.9948 3.9948C4.56445 3.42514 5.33517 3.09825 6.61358 2.92637C7.91356 2.75159 9.62177 2.75 12 2.75C14.3782 2.75 16.0864 2.75159 17.3864 2.92637C18.6648 3.09825 19.4355 3.42514 20.0052 3.9948C20.5749 4.56445 20.9018 5.33517 21.0736 6.61358C21.2484 7.91356 21.25 9.62177 21.25 12C21.25 14.3782 21.2484 16.0864 21.0736 17.3864C20.9018 18.6648 20.5749 19.4355 20.0052 20.0052C19.4355 20.5749 18.6648 20.9018 17.3864 21.0736C16.0864 21.2484 14.3782 21.25 12 21.25C9.62177 21.25 7.91356 21.2484 6.61358 21.0736C5.33517 20.9018 4.56445 20.5749 3.9948 20.0052C3.42514 19.4355 3.09825 18.6648 2.92637 17.3864C2.75159 16.0864 2.75 14.3782 2.75 12C2.75 9.62177 2.75159 7.91356 2.92637 6.61358C3.09825 5.33517 3.42514 4.56445 3.9948 3.9948Z"
                                                              fill="CurrentColor"></path>
                                                    </g>
                                                </svg>

                                                <p class="md:text-center">
                                                    شما در حال گزارش آگهی
                                                    <span class="font-semibold">{{ $ad->title }}</span>
                                                    هستید
                                                </p>

                                                @if(count($report_topics))
                                                    <div class="w-full form-control mb-3">
                                                        <label for="report_reason" class="label">
                                                            <span class="dark:text-white label-text">موضوع گزارش</span>
                                                        </label>
                                                        <select id="report_reason" wire:model.defer="report_reason"
                                                                required
                                                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                                                            <option value="">موضوع گزارش را انتخاب کنید</option>
                                                            @foreach($report_topics as $topic)
                                                                <option value="{{ $topic }}">{{ $topic }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('report_reason')
                                                        <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                @endif

                                                <div class="w-full form-control">
                                                    <label class="label">
                                                        <span class="dark:text-white label-text">توضیحات</span>
                                                    </label>
                                                    <textarea id="description"
                                                              wire:model.defer="report_description"
                                                              class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                                                              placeholder="گزارش و ایرادات وارد شده به آگهی را وارد نمایید"></textarea>
                                                    @error('report_description')
                                                    <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                    <button type="button" wire:click="closeReportModal"
                                                            @click="open = false; modalOpen = false"
                                                            class="px-3 py-2 text-neutral-700 w-full bg-neutral-100 rounded-lg dark:bg-slate-800 dark:text-neutral-100">
                                                        @lang('ui.cancel')
                                                    </button>
                                                    <button type="submit"
                                                            wire:loading.attr="disabled"
                                                            wire:target="submitReport"
                                                            class="px-3 py-2 text-white w-full bg-blue-500 rounded-lg dark:bg-blue-800">
                                                        @lang('messages.send_report')
                                                    </button>
                                                </div>
                                            </form>
                                        @endauth

                                        @guest()
                                            <div class="md:text-center">
                                                <svg class="text-green-500 size-20 mx-auto mb-4" viewBox="0 0 24 24"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <circle cx="12" cy="6" r="4" fill="CurrentColor"></circle>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M16.5 22C14.8501 22 14.0251 22 13.5126 21.4874C13 20.9749 13 20.1499 13 18.5C13 16.8501 13 16.0251 13.5126 15.5126C14.0251 15 14.8501 15 16.5 15C18.1499 15 18.9749 15 19.4874 15.5126C20 16.0251 20 16.8501 20 18.5C20 20.1499 20 20.9749 19.4874 21.4874C18.9749 22 18.1499 22 16.5 22ZM18.468 17.7458C18.6958 17.518 18.6958 17.1487 18.468 16.9209C18.2402 16.693 17.8709 16.693 17.6431 16.9209L15.7222 18.8417L15.3569 18.4764C15.1291 18.2486 14.7598 18.2486 14.532 18.4764C14.3042 18.7042 14.3042 19.0736 14.532 19.3014L15.3097 20.0791C15.5375 20.307 15.9069 20.307 16.1347 20.0791L18.468 17.7458Z"
                                                              fill="CurrentColor"></path>
                                                        <path
                                                            d="M15.4147 13.5074C14.4046 13.1842 13.24 13 12 13C8.13401 13 5 14.7909 5 17C5 19.1406 7.94244 20.8884 11.6421 20.9949C11.615 20.8686 11.594 20.7432 11.5775 20.6201C11.4998 20.0424 11.4999 19.3365 11.5 18.586V18.414C11.4999 17.6635 11.4998 16.9576 11.5775 16.3799C11.6639 15.737 11.8705 15.0333 12.4519 14.4519C13.0334 13.8705 13.737 13.6639 14.3799 13.5774C14.6919 13.5355 15.0412 13.5162 15.4147 13.5074Z"
                                                            fill="CurrentColor"></path>
                                                    </g>
                                                </svg>

                                                <p>برای جلوگیری از ارسال گزارش‌های جعلی، امکان ثبت گزارش از طریق کاربران
                                                    عضو امکان پذیر می‌باشد، از طریق دکمه زیر به راحتی عضو یا وارد
                                                    شوید</p>
                                                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                    <button type="button" wire:click="closeReportModal"
                                                            @click="open = false; modalOpen = false"
                                                            class="px-3 py-2 text-neutral-700 w-full bg-neutral-100 rounded-lg dark:bg-slate-800 dark:text-neutral-100">
                                                        @lang('ui.cancel')
                                                    </button>
                                                    <a href="{{ route('login') }}" rel="nofollow" data-nosnippet
                                                       class="px-3 py-2 text-white w-full dark:bg-blue-800 bg-blue-500 rounded-lg block text-center dark:border-blue-800 border-blue-600 border-2"
                                                       wire:navigate>ورود / عضویت</a>
                                                </div>
                                            </div>
                                        @endguest
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div x-data="{
                                open: @entangle('show_call_modal').live,
                                reportOpen: @entangle('show_report_modal').live
                             }"
                             x-effect="
                                 if (open || reportOpen) {
                                     modalOpen = true;
                                 } else {
                                     modalOpen = false;
                                 }
                             "
                             x-cloak>
                            <template x-teleport="body">
                                <div x-show="open" x-cloak data-nosnippet
                                     class="fixed inset-0 z-[80] flex items-end justify-center bg-slate-950/65 p-4 sm:items-center dark:bg-slate-950/80"
                                     @click="open = false; modalOpen = false; $wire.closeCallModal()"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100"
                                     x-transition:leave-end="opacity-0"
                                     style="display: none;">
                                    <div
                                        class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white text-right shadow-2xl shadow-slate-950/30 dark:border-slate-700 dark:bg-slate-900"
                                        @click.stop
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95 sm:translate-y-0"
                                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                        x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95 sm:translate-y-0">
                                        <div
                                            class="flex items-center justify-between border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                                            <div>
                                                <div class="text-base font-semibold text-slate-900 dark:text-white">
                                                    اطلاعات تماس آگهی دهنده
                                                </div>
                                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                    برای تماس، شماره را لمس کنید.
                                                </div>
                                            </div>
                                            <button type="button" wire:click="closeCallModal"
                                                    @click="open = false; modalOpen = false"
                                                    aria-label="بستن مودال تماس"
                                                    class="inline-flex size-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                                                <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg" stroke="currentColor"
                                                     stroke-width="2">
                                                    <path d="M18 6L6 18"></path>
                                                    <path d="M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="p-4">
                                            <div
                                                class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3 dark:bg-slate-800/80">
                                                <span
                                                    class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-200">
                                                    <svg class="size-6" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor"
                                                         stroke-width="2">
                                                        <path
                                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                                    </svg>
                                                </span>
                                                <a style="letter-spacing: 0.12em"
                                                   class="block min-w-0 flex-1 truncate text-left text-2xl font-semibold text-slate-900 dark:text-white"
                                                   href="{{ $call_link }}"
                                                   aria-label="تماس با شماره {{ $ad->user?->phone }}">
                                                    {{ $ad->user?->phone }}
                                                </a>
                                            </div>

                                            <p class="my-4 text-sm leading-6 text-slate-500 dark:text-slate-300">
                                                {{ \App\Helpers\Configs::get('site_name') }} یک سایت آگهی محور می‌باشد و
                                                آگهی‌ها توسط کاربران ثبت شده است
                                            </p>

                                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                <button type="button" wire:click="closeCallModal"
                                                        @click="open = false; modalOpen = false"
                                                        aria-label="انصراف و بستن مودال تماس"
                                                        class="w-full rounded-xl bg-slate-100 px-3 py-3 text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700">
                                                    @lang('ui.cancel')
                                                </button>
                                                <a href="{{ $call_link }}" rel="nofollow" data-nosnippet
                                                   aria-label="تماس با آگهی دهنده"
                                                   class="block w-full rounded-xl bg-blue-600 px-3 py-3 text-center font-semibold text-white transition hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600">
                                                    @lang('messages.phone_call')
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    @if($init && \App\Helpers\Configs::get('OpeningHours_module') && $ad->schedule)
                        @include('openinghours::ScheduleTable')
                    @endif

                    <div wire:target="get_details" id="ad_notes"
                         class="relative w-full p-4 bg-white border border-gray-200 shadow-sm rounded-2xl dark:border-gray-700 dark:bg-slate-900"
                         wire:ignore>
                        <svg class="inline-block text-yellow-500 size-6" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M8 2V5" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                                <path d="M16 2V5" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                                <path
                                    d="M21 8.5V13.63C20.11 12.92 18.98 12.5 17.75 12.5C16.52 12.5 15.37 12.93 14.47 13.66C13.26 14.61 12.5 16.1 12.5 17.75C12.5 18.73 12.78 19.67 13.26 20.45C13.63 21.06 14.11 21.59 14.68 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path opacity="0.4" d="M7 11H13" stroke="currentColor" stroke-width="1.5"
                                      stroke-miterlimit="10"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path opacity="0.4" d="M7 16H9.62" stroke="currentColor" stroke-width="1.5"
                                      stroke-miterlimit="10"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path
                                    d="M23 17.75C23 18.73 22.72 19.67 22.24 20.45C21.96 20.93 21.61 21.35 21.2 21.69C20.28 22.51 19.08 23 17.75 23C16.6 23 15.54 22.63 14.68 22C14.11 21.59 13.63 21.06 13.26 20.45C12.78 19.67 12.5 18.73 12.5 17.75C12.5 16.1 13.26 14.61 14.47 13.66C15.37 12.93 16.52 12.5 17.75 12.5C18.98 12.5 20.11 12.92 21 13.63C22.22 14.59 23 16.08 23 17.75Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path opacity="0.4"
                                      d="M17.75 20.25C17.75 18.87 18.87 17.75 20.25 17.75C18.87 17.75 17.75 16.63 17.75 15.25C17.75 16.63 16.63 17.75 15.25 17.75C16.63 17.75 17.75 18.87 17.75 20.25Z"
                                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <span class="inline text-sm font-medium text-yellow-500">
                    @lang('messages.personal_note')
                        <svg wire:target="note" wire:loading
                             class="absolute inline-block size-6 top-2 left-2 animate-spin" viewBox="0 0 16 16"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g
                                id="SVGRepo_iconCarrier"> <g fill="CurrentColor" fill-rule="evenodd"
                                                             clip-rule="evenodd"> <path
                                        d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                                        opacity=".2"></path> <path
                                        d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path> </g> </g></svg>
                </span>
                        <form onsubmit="return saveNote()">
                            @guest
                                <p class="mt-2 text-xs text-neutral-500">@lang('messages.login_to_save_notes_to_account')</p>
                            @endguest
                            <textarea @auth wire:keyup.debounce.1000="save_note()" wire:loading.class="blur-sm"
                                      wire:target="init"
                                      @endauth
                                      @guest onchange="saveNote()"
                                      @endguest class="w-full mt-2 text-sm rounded-lg dark:bg-gray-800 bg-slate-100 dark:border-slate-700 border-slate-200"
                                      id="note"
                                      wire:model="note"
                                      placeholder="@lang('messages.note')"></textarea>
                            @if(count($sample_notes))
                                <div class="align-middle">
                                    <div id="personal_notes_samples"
                                         class="flex flex-row flex-wrap gap-1 pt-1 font-medium">
                                        @foreach($sample_notes as $note)
                                            <a id="sample_text_{{ $note->id }}"
                                               class="px-2 py-1 text-xs text-yellow-700 bg-yellow-100 rounded-md cursor-pointer dark:text-amber-400 dark:bg-amber-300/10"
                                               wire:click="save_note">{{ $note->text }}</a>

                                            <script>
                                                document.querySelector("#sample_text_{{ $note->id }}").onclick = function () {
                                                    document.querySelector("#note").value = document.querySelector("#sample_text_{{ $note->id }}").text;
                                                    document.getElementById("note").dispatchEvent(new Event('input'));
                                                    saveNote();
                                                };
                                            </script>

                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>

                    @if($init && $ad->user->shop)
                        <div
                            class="p-2 bg-white border border-gray-200 rounded-2xl dark:bg-slate-900 dark:border-gray-700">
                            <div class="flex justify-center mt-2">
                                @if($ad->user->photo)
                                    <img
                                        class="w-16 h-16 rounded-full object-cover border border-slate-200 dark:border-slate-700"
                                        src="/storage/{{ $ad->user->photo }}"
                                        alt="{{ $ad->user->name }}">
                                @else
                                    <div
                                        class="flex items-center justify-center w-16 h-16 rounded-full border border-slate-200 text-slate-500 dark:border-slate-700 dark:text-slate-300">
                                        <svg class="size-7" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g
                                                id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier"
                                               stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g
                                                id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M2 14C2 10.2288 2 8.34315 3.17157 7.17157C4.34315 6 6.22876 6 10 6H14C17.7712 6 19.6569 6 20.8284 7.17157C22 8.34315 22 10.2288 22 14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path
                                                    d="M16 6C16 4.11438 16 3.17157 15.4142 2.58579C14.8284 2 13.8856 2 12 2C10.1144 2 9.17157 2 8.58579 2.58579C8 3.17157 8 4.11438 8 6"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path
                                                    d="M17 9C17 9.55228 16.5523 10 16 10C15.4477 10 15 9.55228 15 9C15 8.44772 15.4477 8 16 8C16.5523 8 17 8.44772 17 9Z"
                                                    fill="CurrentColor"></path>
                                                <path
                                                    d="M9 9C9 9.55228 8.55228 10 8 10C7.44772 10 7 9.55228 7 9C7 8.44772 7.44772 8 8 8C8.55228 8 9 8.44772 9 9Z"
                                                    fill="CurrentColor"></path>
                                            </g>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <span class="block my-2 text-sm text-center">
                        {{ $ad->user->shop->name }}
                    </span>
                            <a href="{{ route('view_shop' , ['shop' => $ad->user->shop]) }}"
                               wire:navigate
                               class="block w-full p-2 text-sm text-center rounded-lg bg-slate-100 dark:bg-gray-800 text-neutral-500 hover:bg-slate-200 hover:dark:bg-slate-700">
                                @text('ads.view_all_ads')
                            </a>
                        </div>
                    @elseif(\App\Helpers\Configs::get('show_users_profile' , 0) == 1)
                        <div class="p-2 mt-4 bg-white rounded-2xl dark:bg-slate-900">
                            <div class="flex justify-center mt-2">
                                @if($ad->user->photo)
                                    <img
                                        class="w-16 h-16 rounded-full object-cover border border-slate-200 dark:border-slate-700"
                                        src="/storage/{{ $ad->user->photo }}"
                                        alt="{{ $ad->user->name }}">
                                @else
                                    <div
                                        class="flex items-center justify-center w-16 h-16 rounded-full border border-slate-200 text-slate-500 dark:border-slate-700 dark:text-slate-300">
                                        <svg class="size-7" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                            <g
                                                id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier"
                                               stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g
                                                id="SVGRepo_iconCarrier">
                                                <circle cx="12" cy="6" r="4" stroke="CurrentColor"
                                                        stroke-width="1.5"></circle>
                                                <ellipse opacity="0.5"
                                                         cx="12" cy="17"
                                                         rx="7" ry="4"
                                                         stroke="CurrentColor"
                                                         stroke-width="1.5"></ellipse>
                                            </g>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <span class="block my-2 text-sm text-center">
                        {{ $ad->user->name }}
                    </span>
                            <a href="{{ route('user.ads' , ['user' => base64_encode($ad->user->id * 20 + 2076)] ) }}"
                               wire:navigate
                               class="block w-full p-2 text-sm text-center rounded-lg bg-slate-100 dark:bg-gray-800 text-neutral-500 hover:bg-slate-200 hover:dark:bg-slate-700">
                                @lang('ads.view_all_ads')
                            </a>
                        </div>
                    @endif

                </div>
            @endif
        </div>

        @if($ad->location)
            <script>
                function show_map(latitude) {
                    const map = L.map('map', {
                            center: latitude,
                            gestureHandling: true,
                            gestureHandlingOptions: {
                                text: {
                                    touch: "@lang('ui.use_two_fingers_for_zoom')",
                                    scroll: "@lang('ui.use_ctrl_key_for_zoom')",
                                    scrollMac: "@lang('ui.use_ctrl_key_for_zoom')"
                                }
                            }
                        }
                    ).setView(latitude, 15);

                    tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19
                    }).addTo(map);

                    const icon = L.icon({
                        iconUrl: '/storage/photos/location.png',
                        iconSize: [40, 40],
                        iconAnchor: [16, 32],
                    });
                    const marker = L.marker(latitude, {icon: icon}).addTo(map);

                }

                var latitude = [{{ $ad->location }}];


                setTimeout(function () {
                    show_map(latitude);
                    L.control.gestureHandling().addTo(map);
                }, 800);

            </script>
            <div class="w-full mt-4 bg-blue-500 dark:bg-blue-800 rounded-2xl" onscroll="show_map(latitude)">
                <div id="map" class="w-full p-4 rounded-2xl mt-4 h-52 md:h-[350px] z-1 dark:bg-blue-800 bg-blue-500"
                     style="z-index: 1" wire:ignore>
                </div>
                <a href="geo:{{ $ad->location }}"
                   class="block py-2 text-center text-white md:hidden">@lang('ui.open_map')</a>
                <a target="_blank"
                   href="https://www.google.com/maps/search/{{ $ad->location }}?coh=198943&entry=tts"
                   class="hidden block py-2 text-center text-white md:block">@lang('categories.open_map')</a>
            </div>
            <span id="mapGestureGuide"
                  class="block mx-auto mt-2 mb-2 text-sm text-center text-neutral-500">@lang('categories.use_two_fingers_or_ctrl_for_zoom')</span>
        @endif

        <script>
            function getViewedAds() {
                const viewedAds = JSON.parse(localStorage.getItem('viewed_ads')) || [];

                viewedAds.forEach(function (slug) {
                    const el = document.querySelector(`#ad-${slug} .viewed-label`);
                    if (el) {
                        el.style.display = 'inline';
                    }
                });
            }
        </script>

        <script>
            var note_id = '{{$ad->slug}}';

            function saveNote() {
                const noteText = document.getElementById("note").value;
                localStorage.setItem(note_id, noteText, {
                    expires: new Date(Date.now() + 1000 * 60 * 60 * 24 * 365)
                });
            }

            function login_alert() {
                Swal.fire({
                    showConfirmButton: false,
                    timer: 1500,
                    scrollbarPadding: false,
                    timerProgressBar: true,
                    icon: 'info',
                    text: '@lang('messages.login_to_save_and_like')',
                    customClass: {
                        popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                        confirmButton: "bg-blue-500",
                    },
                    confirmButtonText: '@lang('ui.confirm')',
                    showCloseButton: true
                })
            }


            document.addEventListener('getNote', () => {
                document.querySelector("#note").textContent = localStorage.getItem('{{ $ad->slug }}');
            });

            function share() {
                let link = location.href;

                try {
                    navigator.share({
                        url: link,
                    })
                        .then(() => console.log('Successful share'))
                        .catch((error) => console.log('Error sharing', error));
                } catch {
                    Swal.fire({
                        showConfirmButton: false,
                        timer: 1500,
                        scrollbarPadding: false,
                        timerProgressBar: true,
                        icon: 'info',
                        text: '@lang('ui.your_browser_doesnt_support_share')',
                        customClass: {
                            popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                            confirmButton: "bg-blue-500",
                        },
                        confirmButtonText: '@lang('ui.confirm')',
                        showCloseButton: true
                    })
                }
            }
        </script>

        @if(\App\Helpers\Configs::get('Tags_module' , 0))
            @livewire('tags::show-tags', ['ad' => $ad])
        @endif

        @if($init && \App\Helpers\Configs::get('show_ad_insights', 1) && auth()->check() && (auth()->id() === $ad->user_id || auth()->user()->is_admin()))
            @livewire('listing::ad.ad-insights', ['ad' => $ad])
        @endif

        @livewire('listing::ad.components.SimilarAdsWidget' , [$ad])

        @if(\App\Helpers\Configs::get('AdComment_module'))
            @livewire('adcomment::comment', ['ad' => $ad])
        @endif

        @if(str_starts_with(\App\Helpers\Configs::get('danger_text') , '<'))
            <div class="mt-4 mb-32">
                {!! \App\Helpers\Configs::get('danger_text') !!}
            </div>
        @else
            <p id="ad_view_danger_text"
               class="p-3 py-4 mt-4 mb-32 text-sm font-semibold bg-white border-2 border-yellow-300 border-solid md:mb-4 rounded-2xl md:mb-0 dark:border-yellow-700 text-rose-500 dark:bg-slate-900">
                {!! nl2br(\App\Helpers\Configs::get('danger_text')) ?? __('settings.change_danger_text_from_settings') !!}
            </p>
        @endif

        <!-- Mobile Section -->

        @if($init && (\App\Helpers\Tools::isMobile() || app()->isLocal()))
            @php
                $hasNoCallBadge = false;
                $hasNoChatBadge = false;
                $hasAuctionBadge = false;
                $isVerifiedSeller = false;
                if ($ad->badges) {
                    $badges = json_decode($ad->badges, true);
                    if (is_array($badges)) {
                        if (in_array('NoCall', $badges)) {
                            $hasNoCallBadge = true;
                        }
                        if (in_array('NoChat', $badges)) {
                            $hasNoChatBadge = true;
                        }
                        // Check for the Auction badge - if present, hide the contact box
                        if (in_array('Auction', $badges)) {
                            $hasAuctionBadge = true;
                        }
                        if (in_array('verified', $badges)) {
                            $isVerifiedSeller = true;
                        }
                    }
                }
                if (!$isVerifiedSeller) {
                    $isVerifiedSeller = $ad->user && in_array($ad->user->verify_level, ['fullyVerified', 'basicVerified'], true)
                        && \App\Helpers\Configs::get('show_verified_badge_in_ads', 1);
                }

                $shouldShowCall = false;
                if (!$hasNoCallBadge && !$hasAuctionBadge) {
                    // Case 1: show only to users with a premium subscription
                    if (\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users', 0)) {
                        $shouldShowCall = auth()->check() && auth()->user()->has_subscription;
                    }
                    // Case 2: show only to logged-in users
                    elseif (!\App\Helpers\Configs::get('show_number_to_guests', 1)) {
                        $shouldShowCall = auth()->check();
                    }
                    // Case 3: show to all users
                    else {
                        $shouldShowCall = true;
                    }
                }

                // Check whether chat should be shown
                $shouldShowChat = false;
                if (\App\Helpers\Configs::get('Chat_feature', 1) && !$hasAuctionBadge && !$hasNoChatBadge) {
                    // If allow_chat is enabled or the user can view the phone number
                    // Even if the NoCall badge exists, chat is shown (when Chat_feature is enabled)
                    $shouldShowChat = $allow_chat || ($call_link && !$hasNoCallBadge) || $hasNoCallBadge;
                }

                $showSecurePaymentMobile = $ad->price
                    && $allow_secure_payment
                    && !\App\Helpers\Configs::get('Pricing_module', 0)
                    && $ad->status !== 'out_of_stock'
                    && !$hasAuctionBadge;
                $showSecurePaymentSoldOutMobile = $ad->price
                    && $allow_secure_payment
                    && !\App\Helpers\Configs::get('Pricing_module', 0)
                    && $ad->status === 'out_of_stock'
                    && !$hasAuctionBadge;
                $showDigitalFileMobile = \App\Helpers\Configs::get('DigitalFile_module', 0)
                    && \Modules\DigitalFile\App\Models\AdDigitalFile::query()
                        ->where('ad_id', $ad->id)
                        ->where('is_active', true)
                        ->exists();

                // Chat is always shown (when Chat_feature is enabled)
                $shouldShowContact = $shouldShowCall || $shouldShowChat || $showSecurePaymentMobile || $showSecurePaymentSoldOutMobile || $showDigitalFileMobile;
            @endphp

            @if(!\App\Helpers\Configs::get('agency_call_methods' , 0))
                @if($shouldShowContact && !$hasAuctionBadge)
                    @if($call_link || $shouldShowChat || $showSecurePaymentMobile || $showSecurePaymentSoldOutMobile || $showDigitalFileMobile)
                        <!-- Mobile Contact Actions - Enhanced Design -->
                        <div id="Mobile_Contact_Actions"
                             x-show="!modalOpen"
                             data-nosnippet
                             x-cloak
                             class="fixed bottom-0 left-0 right-0 z-50 px-4 pb-3 md:hidden">
                            <div
                                @class([
                                    'relative overflow-visible border shadow-2xl rounded-2xl border-white/30 dark:border-gray-600/60 bg-slate-500/40 dark:bg-gray-800/20 backdrop-blur-md',
                                    'hidden' => (!$shouldShowChat && !$call_link && !$showSecurePaymentMobile && !$showSecurePaymentSoldOutMobile),
                                ])>
                                @if($ad->user->photo)
                                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 z-10">
                                        <div class="relative">
                                            <img
                                                class="mobile_userProfile w-14 h-14 rounded-full object-cover border-2 border-white shadow-md"
                                                src="/storage/{{ $ad->user->photo }}"
                                                alt="{{ $ad->user->name }}">
                                            @if($isVerifiedSeller)
                                                <span
                                                    class="verified_badge absolute -bottom-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-blue-500 ring-2 ring-white">
                                                    <svg class="h-2.5 w-2.5 text-white" viewBox="0 0 20 20"
                                                         fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                              d="M16.704 5.293a1 1 0 010 1.414l-7.5 7.5a1 1 0 01-1.414 0l-3.5-3.5a1 1 0 011.414-1.414l2.793 2.793 6.793-6.793a1 1 0 011.414 0z"
                                                              clip-rule="evenodd"/>
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                <div @class([
                                    'flex flex-col items-center gap-3 p-2 font-medium text-md',
                                    'pt-7' => $ad->user->photo,
                                ])>
                                    @php
                                        $hasMobilePrice = is_numeric($ad->price) && $ad->price != null;
                                    @endphp
                                    <div @class([
                                        'mobile_name flex w-full items-center px-3 price',
                                        'justify-between' => $hasMobilePrice,
                                        'justify-center' => !$hasMobilePrice,
                                    ])>
                                        <span
                                            class="text-md font-medium text-white/90 dark:text-gray-200 truncate max-w-[60%]">
                                        {{ $ad->user->name }}
                                            </span>
                                        @if($hasMobilePrice)
                                            <div class="flex min-w-0 max-w-[58%] flex-col items-end gap-1">
                                                @if((int) $ad->price === 0)
                                                    <span
                                                        class="mobile_price text-sm font-medium text-white/80 dark:text-gray-300 whitespace-nowrap">
                                                        @text('ads.agreed_price')
                                                    </span>
                                                @else
                                                    @if($hasActiveDiscount)
                                                        <div class="flex items-center gap-1 whitespace-nowrap">
                                                            <span
                                                                class="mobile_price text-xs font-medium text-white/60 dark:text-gray-400 line-through">
                                                                {{ number_format($ad->price) }}
                                                                @if($ad->currency)
                                                                    @include('custom.currencies')
                                                                @else
                                                                    {{ \App\Helpers\Configs::getCurrency() }}
                                                                @endif
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] text-white">
                                                                {{ (int) $discountPercent }}%
                                                            </span>
                                                        </div>
                                                        <div class="flex items-center gap-1.5 whitespace-nowrap">
                                                            <span
                                                                class="text-sm font-semibold text-rose-500 dark:text-rose-500">
                                                                {{ number_format($discountedPrice) }}
                                                            </span>
                                                            <span
                                                                class="text-sm font-semibold text-white/80 dark:text-gray-200">
                                                                @if($ad->currency)
                                                                    @include('custom.currencies')
                                                                @else
                                                                    {{ \App\Helpers\Configs::getCurrency() }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                    @else
                                                        <div
                                                            class="mobile_price text-sm font-medium text-white/80 dark:text-gray-300 whitespace-nowrap">
                                                            {{ number_format($ad->price) }}
                                                            @if($ad->currency)
                                                                @include('custom.currencies')
                                                            @else
                                                                {{ \App\Helpers\Configs::getCurrency() }}
                                                            @endif
                                                        </div>
                                                    @endif
                                                @endif

                                                @if($hasActiveDiscount && $discountTimePercent !== null)
                                                    <div
                                                        class="relative h-1.5 w-28 overflow-hidden rounded-full bg-slate-300/60 dark:bg-slate-700/70">
                                                        <div
                                                            class="absolute inset-y-0 left-0 transition-all duration-500 {{ $discountTimeColorClass }}"
                                                            style="width: {{ $discountTimePercent }}%"></div>
                                                    </div>
                                                @endif
                                                @if($inventoryBarPercent !== null)
                                                    <div class="w-28">
                                                        <div
                                                            class="mb-1 text-[10px] text-rose-300 dark:text-rose-300 whitespace-nowrap text-right">
                                                            {{ $inventoryRemainingLabel }}
                                                        </div>
                                                        <div
                                                            class="relative h-1.5 w-28 overflow-hidden rounded-full bg-slate-300/60 dark:bg-slate-700/70">
                                                            <div
                                                                class="absolute inset-y-0 left-0 transition-all duration-500 {{ $inventoryBarColorClass }}"
                                                                style="width: {{ $inventoryBarPercent }}%"></div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($hasActiveDiscount && $discountEndAtIso)
                                                    <div class="flex w-full justify-start pt-1"
                                                         x-data="discountCountdownData(@js($discountEndAtIso))"
                                                         x-init="init()"
                                                         dir="ltr">
                                                        <div
                                                            class="inline-flex items-center rounded-md bg-rose-600/90 px-2 py-0.5 text-[11px] font-light font-mono text-white tabular-nums whitespace-nowrap">
                                                            <span
                                                                x-text="String((Number(days) * 24) + Number(hours)).padStart(2, '0')"></span>
                                                            <span>:</span>
                                                            <span x-text="minutes"></span>
                                                            <span>:</span>
                                                            <span x-text="seconds"></span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    @if($showDigitalFileMobile)
                                        <div class="w-full">
                                            @livewire('digitalfile::ad.digital-file-purchase', ['ad' => $ad], key('digital-file-mobile-purchase-' . $ad->id))
                                        </div>
                                    @endif

                                    @if($showSecurePaymentMobile || $showSecurePaymentSoldOutMobile)
                                        <div class="flex w-full items-center gap-2">
                                            <div class="flex items-center gap-2">
                                                @if($call_link && $call_link != '#' && !$hasNoCallBadge && !$hasAuctionBadge)
                                                    <button type="button" wire:click="openCallModal"
                                                            wire:loading.attr="disabled" wire:target="openCallModal"
                                                            class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg transition-transform duration-300 active:scale-[0.96]">
                                                        <svg wire:loading.remove wire:target="openCallModal"
                                                             class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                                             stroke="currentColor" stroke-width="2">
                                                            <path
                                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                                        </svg>
                                                        <svg wire:loading wire:target="openCallModal"
                                                             class="h-6 w-6 animate-spin" viewBox="0 0 24 24"
                                                             fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                    stroke="currentColor"
                                                                    stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor"
                                                                  d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                                        </svg>
                                                    </button>
                                                @endif
                                                @if($shouldShowChat)
                                                    <a href="{{ route('ad_conversation', ['ad' => $ad]) }}"
                                                       rel="nofollow" data-nosnippet
                                                       class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-lg transition-transform duration-300 active:scale-[0.96]">
                                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                                             stroke="currentColor" stroke-width="2">
                                                            <path
                                                                d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                                        </svg>
                                                    </a>
                                                @endif
                                            </div>
                                            @if($showSecurePaymentSoldOutMobile)
                                                <div class="flex-1 overflow-hidden rounded-2xl shadow-lg">
                                                    <div
                                                        class="flex items-center justify-center gap-2 bg-gray-500/70 p-4 text-sm font-semibold text-white">
                                                        <span>{{ \App\Helpers\Configs::get('out_of_stock_label') ?: __('wallet.out_of_stock') }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <a class="flex-1 overflow-hidden rounded-2xl shadow-lg"
                                                   href="{{ route('start_securePayment' , ['ad' => $ad]) }}"
                                                   wire:navigate
                                                   rel="nofollow" data-nosnippet>
                                                    <div
                                                        class="flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-green-600 p-4 text-sm font-semibold text-white transition-transform duration-300 active:scale-[0.99]">
                                                        <svg class="h-6 w-6" viewBox="0 0 24 24"
                                                             xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                                            <path fill="none" d="M0 0h24v24H0z"></path>
                                                            <path fill-rule="nonzero"
                                                                  d="M11 2l7.298 2.28a1 1 0 0 1 .702.955V7h2a1 1 0 0 1 1 1v2H9V8a1 1 0 0 1 1-1h7V5.97l-6-1.876L5 5.97v7.404a4 4 0 0 0 1.558 3.169l.189.136L11 19.58 14.782 17H10a1 1 0 0 1-1-1v-4h13v4a1 1 0 0 1-1 1l-3.22.001c-.387.51-.857.96-1.4 1.33L11 22l-5.38-3.668A6 6 0 0 1 3 13.374V5.235a1 1 0 0 1 .702-.954L11 2z"></path>
                                                        </svg>
                                                        <span>@lang('wallet.start_secure_transaction')</span>
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                    @elseif(!$showDigitalFileMobile)
                                        <div class="flex w-full flex-row gap-1">
                                            @if($call_link && $call_link != '#' && !$hasNoCallBadge && !$hasAuctionBadge)
                                                <button type="button" wire:click="openCallModal"
                                                        wire:loading.attr="disabled" wire:target="openCallModal"
                                                        class="relative flex-1 overflow-hidden group">
                                                    <div
                                                        class="'p-4 font-semibold text-white transition-all duration-300 rounded-xl rounded-xl p-4 text-white font-semibold shadow-lg bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 dark:from-green-600 dark:to-emerald-700 dark:hover:from-green-700 dark:hover:to-emerald-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]'">
                                                        <div class="flex items-center justify-center gap-2">
                                                            <div wire:loading.remove wire:target="openCallModal"
                                                                 class="relative">
                                                                <svg wire:loading.remove wire:target="openCallModal"
                                                                     class="w-6 h-6 transition-transform duration-300 group-hover:scale-110"
                                                                     viewBox="0 0 24 24" fill="none"
                                                                     stroke="currentColor"
                                                                     stroke-width="2">
                                                                    <path
                                                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                                                </svg>
                                                                <div
                                                                    class="absolute w-3 h-3 bg-white rounded-full -top-1 -right-1 animate-pulse"></div>
                                                            </div>
                                                            <svg wire:loading wire:target="openCallModal"
                                                                 class="h-5 w-5 animate-spin" viewBox="0 0 24 24"
                                                                 fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                        stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor"
                                                                      d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                                            </svg>
                                                            <span
                                                                class="text-sm font-medium">@lang('ui.contact_information')</span>
                                                        </div>
                                                    </div>
                                                </button>
                                            @endif

                                            @if($shouldShowChat)
                                                <a href="{{ route('ad_conversation', ['ad' => $ad]) }}" rel="nofollow"
                                                   data-nosnippet
                                                   class="relative flex-1 overflow-hidden group">
                                                    <div
                                                        class="p-4 font-semibold text-white transition-all duration-300 rounded-xl rounded-xl p-4 text-white font-semibold shadow-lg bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 dark:from-blue-600 dark:to-indigo-700 dark:hover:from-blue-700 dark:hover:to-indigo-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]">
                                                        <div class="flex items-center justify-center gap-2">
                                                            <div class="relative">
                                                                <svg
                                                                    class="w-6 h-6 transition-transform duration-300 group-hover:scale-110"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2">
                                                                    <path
                                                                        d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                                                </svg>
                                                                <div
                                                                    class="absolute w-3 h-3 bg-white rounded-full -top-1 -right-1 animate-pulse"></div>
                                                            </div>
                                                            <span
                                                                class="text-sm font-medium">@lang('messages.online_chat')</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                            @else
                                @php
                                    // Check whether chat should be shown (when init is false)
                                    $shouldShowChatElse = false;
                                    $hasAuctionBadgeElse = false;
                                    if ($ad->badges) {
                                        $badges = json_decode($ad->badges, true);
                                        if (is_array($badges) && in_array('Auction', $badges)) {
                                            $hasAuctionBadgeElse = true;
                                        }
                                    }
                                    if (\App\Helpers\Configs::get('Chat_feature', 1) && !$hasAuctionBadgeElse) {
                                        $shouldShowChatElse = $allow_chat;
                                    }
                                @endphp
                                @if(($show_number || $shouldShowChatElse) && !$hasAuctionBadgeElse)
                                    @guest
                                        <!-- Guest User - Login Prompt -->
                                        <div class="fixed left-0 right-0 z-50 px-4 pb-2 md:hidden bottom-16">
                                            <div
                                                class="overflow-hidden border shadow-2xl bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl border-gray-200/50 dark:border-gray-700/50">
                                                <a href="{{ '/users/login?redirect=' . route('pricing') }}"
                                                   rel="nofollow" data-nosnippet
                                                   class="relative block overflow-hidden group">
                                                    <div
                                                        class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 dark:from-amber-600 dark:to-orange-700 dark:hover:from-amber-700 dark:hover:to-orange-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] p-4 text-white font-semibold shadow-lg">
                                                        <div class="flex items-center justify-center gap-3">
                                                            <div class="relative">
                                                                <svg
                                                                    class="w-6 h-6 transition-transform duration-300 group-hover:scale-110"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2">
                                                                    <rect x="3" y="11" width="18" height="11" rx="2"
                                                                          ry="2"/>
                                                                    <circle cx="12" cy="16" r="1"/>
                                                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                                                </svg>
                                                                <div
                                                                    class="absolute w-3 h-3 bg-white rounded-full -top-1 -right-1 animate-pulse"></div>
                                                            </div>
                                                            <div class="text-center">
                                            <span
                                                class="block text-sm font-medium">@lang('ui.login_to_view_contact')</span>
                                                                <span
                                                                    class="text-xs opacity-90">@lang('ui.login_to_view_contact')</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    @endguest

                                    @auth
                                        <!-- Authenticated User - Premium Upgrade -->
                                        <div class="fixed left-0 right-0 z-50 px-4 pb-2 md:hidden bottom-16">
                                            <div
                                                class="overflow-hidden border shadow-2xl bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl border-gray-200/50 dark:border-gray-700/50">
                                                <a href="{{ route('pricing') }}" rel="nofollow" data-nosnippet
                                                   class="relative block overflow-hidden group">
                                                    <div
                                                        class="bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 dark:from-purple-600 dark:to-pink-700 dark:hover:from-purple-700 dark:hover:to-pink-800 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] p-4 text-white font-semibold shadow-lg">
                                                        <div class="flex items-center justify-center gap-3">
                                                            <div class="relative">
                                                                <svg
                                                                    class="w-6 h-6 transition-transform duration-300 group-hover:scale-110"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2">
                                                                    <path
                                                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                                                </svg>
                                                                <div
                                                                    class="absolute w-3 h-3 bg-white rounded-full -top-1 -right-1 animate-pulse"></div>
                                                            </div>
                                                            <div class="text-center">
                                            <span
                                                class="block text-sm font-medium">@lang('ui.contact_number_for_premium_members')</span>
                                                                <span
                                                                    class="text-xs opacity-90">ارتقا به عضویت ویژه</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    @endauth
                                @endif
                            @endif
                            @endif
                            @endif

                            <script>
                                var isSafari = navigator.vendor && navigator.vendor.indexOf('Apple') > -1 &&
                                    navigator.userAgent &&
                                    navigator.userAgent.indexOf('CriOS') == -1 &&
                                    navigator.userAgent.indexOf('FxiOS') == -1;
                                if (!isSafari) {
                                    window.scroll(0, 0);
                                }
                            </script>

                            <script>
                                function markAsViewed() {
                                    const adId = '{{ $ad->slug }}';
                                    let viewedAds = JSON.parse(localStorage.getItem('viewed_ads')) || [];

                                    if (!viewedAds.includes(adId)) {
                                        viewedAds.push(adId);
                                        localStorage.setItem('viewed_ads', JSON.stringify(viewedAds));
                                    }
                                }
                            </script>

                            <div class="h-14 md:hidden"></div>
                            <style>
                                html {
                                    scroll-behavior: auto !important;
                                }
                            </style>
                        </div>
    </div>
</div>
