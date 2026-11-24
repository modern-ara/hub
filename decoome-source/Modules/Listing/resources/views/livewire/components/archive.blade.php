@if(file_exists(base_path('resources/views/custom/archive_loop.blade.php')))
    @include('custom.archive_loop')
@else
    @php
        $vipAdsModuleEnabled = \App\Helpers\Configs::get('VIPADS_module', 0);
        $CustomTiersViewExists = file_exists(base_path('resources/views/custom/archive/tiers.blade.php'));
        $current_day = strtolower(now()->format('l'));
        $current_hour = now()->format('H:i');
        $currency = \App\Helpers\Configs::getCurrency();
        $inventoryBarEnabled = filter_var(\App\Helpers\Configs::get('ad_inventory', 0), FILTER_VALIDATE_BOOLEAN);
        $useVerticalCard = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN);
        $verified_badge_title = App\Helpers\Configs::get('verified_badge_label' , __('user.verified_user'));
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
        $archiveCardLayoutClass = $useVerticalCard ? 'flex-col-reverse' : 'flex-row-reverse rtl:flex-row';
        $archiveCardContentClass = $useVerticalCard ? 'p-2 pb-3 w-full h-full flex flex-col' : 'p-2 pb-10 w-full h-full flex flex-col';
        $archiveCardMetaClass = $useVerticalCard
            ? 'absolute top-2 right-2 z-10 flex flex-row-reverse align-middle items-center justify-center text-neutral-500'
            : 'bottom-0 right-0 absolute flex flex-row-reverse align-middle items-center justify-center text-neutral-500';
        $archiveDateBadgeMarginClass = $useVerticalCard ? 'me-0' : 'me-2';
        $archiveCardMediaWrapperClass = $useVerticalCard ? 'p-1 w-full relative' : 'p-1 flex-shrink-0 ms-auto relative';
        $archiveCardMediaClass = $useVerticalCard
            ? 'w-full h-40 md:h-44 rounded-lg object-cover object-center border-2 border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-gray-800 group-hover:contrast-125 duration-200'
            : 'rounded-lg object-cover object-center size-32 md:size-36 border-2 border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-gray-800 group-hover:contrast-125 duration-200';
        $archiveCardMinWidthClass = $useVerticalCard ? 'min-w-0 w-full' : 'min-w-[18rem]';
        $archiveInventoryWrapClass = $useVerticalCard ? 'mt-auto pt-2' : 'pt-2 pb-8';
        $archiveDiscountPercentBadgeClass = $useVerticalCard
            ? 'absolute left-2 top-2 z-5 inline-flex items-center rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] text-white'
            : 'absolute right-2 top-2 z-5 inline-flex items-center rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] text-white';
        $archiveDiscountTimerBadgeClass = $useVerticalCard
            ? 'text-xs text-white px-2 py-1 rounded-md bg-rose-600/70 dark:bg-rose-700/50 font-light font-mono absolute inset-x-0 bottom-2 mx-auto w-fit tabular-nums'
            : 'text-xs text-white px-2 py-1 rounded-md bg-rose-600/70 dark:bg-rose-700/50 font-light font-mono absolute inset-x-0 top-1.5 mx-auto w-fit tabular-nums';
        $archiveDiscountBarWrapperClass = $useVerticalCard
            ? 'absolute top-1 left-3 right-3 z-8'
            : 'absolute top-1 left-2 right-2 z-8';
        $archivePinnedBadgeClass = $useVerticalCard
            ? 'text-xs text-white px-2 me-2 py-1 rounded-md bg-gray-500 dark:bg-slate-700 font-medium absolute left-0 top-10 opacity-70'
            : 'text-xs text-white px-2 me-2 py-1 rounded-md bg-gray-500 dark:bg-slate-700 font-medium absolute left-0 top-2 opacity-70';

        // Multilingual_module
        if (\App\Helpers\Configs::get('Multilingual_module')){
            $special_label = __('ads.special');
        }else{
            $special_label = \App\Helpers\Configs::get('special_label' , __('ads.special'));
        }

        // Multi currency
       if (\App\Helpers\Configs::get('multi_currency' ,0)){
           $multi_currency = true;
       }else{
            $multi_currency = false;
       }

       if ($ShowOpeningHours = \App\Helpers\Configs::get('OpeningHours_label' , 1) && \App\Helpers\Configs::get('OpeningHours_module' , 0) && \App\Helpers\Configs::get('custom_opening_hours_module_label' , 1)){
           $opening_hours_label = [
               \App\Helpers\Configs::get('custom_open_label' , __('ui.open')),
               \App\Helpers\Configs::get('custom_closed_label' , __('ui.closed'))
            ];
       }elseif(\App\Helpers\Configs::get('OpeningHours_module' , 0)){
            $opening_hours_label = [
               __('ui.open'),
               __('ui.closed')
            ];
       }

    @endphp

    @foreach($ads as $ad)
        @php
            $discountPercent = 0;
            $hasDiscount = false;
            $discountedPrice = null;
            $discountEndAtIso = null;
            $inventoryRemainingLabel = null;
            $inventoryBarPercent = null;
            $inventoryBarColorClass = 'bg-gradient-to-r from-amber-300 via-orange-400 to-orange-500';
            $inventoryBarShadowClass = 'shadow-[0_0_14px_rgba(251,146,60,0.55)]';
            $inventoryTooltip = null;
            $inventoryCount = null;
            $purchasedCount = null;
            $showVipTierStars = $vipAdsModuleEnabled && (int) $ad->tier > 0;

            if ($inventoryBarEnabled && is_numeric($ad->inventory)) {
                $inventoryCount = max(0, (int) $ad->inventory);
                $purchasedCount = max(0, (int) ($ad->purchased_count ?? 0));
                $totalInventoryCount = $inventoryCount + $purchasedCount;
                $inventoryRemainingLabel = $inventoryCount <= 10
                    ? number_format($inventoryCount) . ' عدد در انبار باقی مانده'
                    : null;
                $inventoryBarPercent = $totalInventoryCount > 0
                    ? (int) round(min(100, max(0, ($inventoryCount / $totalInventoryCount) * 100)))
                    : 0;
                $inventoryTooltip = 'موجودی: '.number_format($inventoryCount).' | خرید شده: '.number_format($purchasedCount);

                if ($inventoryBarPercent <= 20) {
                    $inventoryBarColorClass = 'bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500';
                    $inventoryBarShadowClass = 'shadow-[0_0_16px_rgba(239,68,68,0.6)]';
                } elseif ($inventoryBarPercent <= 50) {
                    $inventoryBarColorClass = 'bg-gradient-to-r from-amber-300 via-orange-400 to-orange-600';
                    $inventoryBarShadowClass = 'shadow-[0_0_16px_rgba(249,115,22,0.58)]';
                }
            }

            if (is_numeric($ad->discount) && (float) $ad->discount > 0 && is_numeric($ad->price)) {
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
                $hasDiscount = ! $isDiscountExpired && ! $isDiscountNotStarted;

                if ($hasDiscount) {
                    $discountedPrice = max(0, ((float) $ad->price) - ((((float) $ad->price) * $discountPercent) / 100));
                }

                if ($hasDiscount && $discountEndAt) {
                    $discountEndAtIso = $discountEndAt->copy()->timezone('UTC')->toIso8601String();
                }

                if (
                    $hasDiscount
                    && is_numeric($ad->discount_inventory)
                    && (int) $ad->discount_inventory > 0
                ) {
                    $discountInventoryTotal = max(0, (int) $ad->discount_inventory);
                    $soldCount = max(0, (int) ($ad->purchased_count ?? 0));
                    $discountInventoryRemaining = max(0, $discountInventoryTotal - $soldCount);
                    $inventoryBarPercent = $discountInventoryTotal > 0
                        ? (int) round(min(100, max(0, ($discountInventoryRemaining / $discountInventoryTotal) * 100)))
                        : 0;
                    $inventoryTooltip = 'باقی‌مانده تخفیف: '.number_format($discountInventoryRemaining).' از '.number_format($discountInventoryTotal).' | فروش‌رفته: '.number_format($soldCount);

                    if ($inventoryBarPercent <= 20) {
                        $inventoryBarColorClass = 'bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500';
                        $inventoryBarShadowClass = 'shadow-[0_0_16px_rgba(239,68,68,0.6)]';
                    } elseif ($inventoryBarPercent <= 50) {
                        $inventoryBarColorClass = 'bg-gradient-to-r from-amber-300 via-orange-400 to-orange-600';
                        $inventoryBarShadowClass = 'shadow-[0_0_16px_rgba(249,115,22,0.58)]';
                    }
                }
            }


            $isPinned =  ($loop->index < $pinned_counts) && $ad->badges && in_array('pinned' , json_decode($ad->badges, true)) && (!$hasDiscount);
        @endphp
        <div
            x-data="{ adVisible: false }"
            x-init="$nextTick(() => setTimeout(() => adVisible = true, {{ min($loop->index, 11) * 35 }}))"
            :class="adVisible ? 'opacity-100' : 'opacity-0'"
            class="archive_ad_item relative h-full {{ $archiveCardMinWidthClass }} cursor-pointer group scrollbar-hide transition-opacity duration-150 @if($ad->type == 'permanent') permanent @endif"
            onclick="saveScrollPosition()"
            id="ad-{{ $ad->slug }}"
            href="{{ route('ad.view', ['ad' => $ad]) }}"
            wire:navigate>
            <div

                class="rounded-2xl relative h-full flex flex-col shadow hover:shadow-md hover:shadow-gray-300 duration-200 hover:dark:shadow-gray-800 dark:text-white py-2 px-2 skeleton bg-white group border border-gray-200 dark:border-gray-700 dark:bg-slate-900">
                @if($hasDiscount && $inventoryBarPercent !== null)
                    <div class="{{ $archiveDiscountBarWrapperClass }}">
                        <div class="relative w-full">
                            <div
                                class="relative h-1.5 overflow-hidden rounded-full bg-slate-300/90 dark:bg-slate-700/90">
                                <div
                                    class="absolute inset-y-0 left-0 rounded-full transition-all duration-500 {{ $inventoryBarColorClass }} {{ $inventoryBarShadowClass }}"
                                    style="width: {{ $inventoryBarPercent }}%"
                                    title="{{ $inventoryTooltip }}"></div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="flex relative flex-1 {{ $archiveCardLayoutClass }}">
                    @if($ad->aparat_video)
                        <svg
                            class="absolute left-2 bottom-2 me-auto dark:text-white rounded-full bg-white p-1 size-6 dark:bg-slate-900/50 z-2"
                            viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                               stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M16 10L18.5768 8.45392C19.3699 7.97803 19.7665 7.74009 20.0928 7.77051C20.3773 7.79703 20.6369 7.944 20.806 8.17433C21 8.43848 21 8.90095 21 9.8259V14.1741C21 15.099 21 15.5615 20.806 15.8257C20.6369 16.056 20.3773 16.203 20.0928 16.2295C19.7665 16.2599 19.3699 16.022 18.5768 15.5461L16 14M6.2 18H12.8C13.9201 18 14.4802 18 14.908 17.782C15.2843 17.5903 15.5903 17.2843 15.782 16.908C16 16.4802 16 15.9201 16 14.8V9.2C16 8.0799 16 7.51984 15.782 7.09202C15.5903 6.71569 15.2843 6.40973 14.908 6.21799C14.4802 6 13.9201 6 12.8 6H6.2C5.0799 6 4.51984 6 4.09202 6.21799C3.71569 6.40973 3.40973 6.71569 3.21799 7.09202C3 7.51984 3 8.07989 3 9.2V14.8C3 15.9201 3 16.4802 3.21799 16.908C3.40973 17.2843 3.71569 17.5903 4.09202 17.782C4.51984 18 5.07989 18 6.2 18Z"
                                    stroke="CurrentColor" stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    @endif

                    @if($ad->badges && in_array('shop' , json_decode($ad->badges, true)))
                        <svg
                            class="absolute right-2 top-3 me-auto dark:text-white rounded-full bg-white p-1 size-6 dark:bg-slate-900/50"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                               stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M3.5 11V14C3.5 17.7712 3.5 19.6569 4.67157 20.8284C5.84315 22 7.72876 22 11.5 22H12.5C16.2712 22 18.1569 22 19.3284 20.8284C20.5 19.6569 20.5 17.7712 20.5 14V11"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path
                                    d="M9.4998 2H14.4998L15.1515 8.51737C15.338 10.382 13.8737 12 11.9998 12C10.1259 12 8.6616 10.382 8.84806 8.51737L9.4998 2Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path
                                    d="M3.32975 5.35133C3.50783 4.46093 3.59687 4.01573 3.77791 3.65484C4.15938 2.89439 4.84579 2.33168 5.66628 2.10675C6.05567 2 6.50969 2 7.41771 2H9.50002L8.77549 9.24527C8.61911 10.8091 7.30318 12 5.73155 12C3.8011 12 2.35324 10.2339 2.73183 8.34093L3.32975 5.35133Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path
                                    d="M20.6703 5.35133C20.4922 4.46093 20.4031 4.01573 20.2221 3.65484C19.8406 2.89439 19.1542 2.33168 18.3337 2.10675C17.9443 2 17.4903 2 16.5823 2H14.5L15.2245 9.24527C15.3809 10.8091 16.6968 12 18.2685 12C20.1989 12 21.6468 10.2339 21.2682 8.34093L20.6703 5.35133Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path
                                    d="M9.5 21.5V18.5C9.5 17.5654 9.5 17.0981 9.70096 16.75C9.83261 16.522 10.022 16.3326 10.25 16.201C10.5981 16 11.0654 16 12 16C12.9346 16 13.4019 16 13.75 16.201C13.978 16.3326 14.1674 16.522 14.299 16.75C14.5 17.0981 14.5 17.5654 14.5 18.5V21.5"
                                    stroke="CurrentColor" stroke-width="1.5"
                                    stroke-linecap="round"></path>
                            </g>
                        </svg>
                    @endif

                    <div class="{{ $archiveCardContentClass }}">
                        <div
                            class="{{ $archiveCardMetaClass }}">
                            @if($ad->badges && in_array('republished' , json_decode($ad->badges, true)))
                                <span
                                    class="text-xs text-yellow-500 px-2 me-2 py-1 rounded-full bg-slate-100 dark:text-white dark:bg-slate-700 font-medium z-2">
                                                    <svg class="size-4 inline" viewBox="0 0 16 16" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M2 0V16H4V14H12V16H14V0H12V2H4V0H2ZM4 4V7H12V4H4ZM12 12H4V9H12V12Z"
                                                                fill="CurrentColor"></path> </g></svg>
                                                        @lang('ui.promoted')
                                                    </span>
                            @endif
                            @if(!$isPinned)
                                <span
                                    class="ad-date inline-flex whitespace-nowrap items-center bg-slate-100 text-green-800 text-xs font-medium px-2.5 rounded-sm rtl:rounded-l-full ltr:rounded-r-full dark:bg-slate-800 dark:text-white text-center align-middle py-1 {{ $archiveDateBadgeMarginClass }}">
                                                    {{ \Carbon\Carbon::parse($ad->published_at)->diffForHumans() }}
                                                </span>
                            @endif
                        </div>
                        <a href="{{ route('ad.view', ['ad' => $ad]) }}" class="block max-w-full">
                            @if($showVipTierStars)
                                @if($CustomTiersViewExists)
                                    @include('custom.archive.tiers')
                                @else
                                    <span
                                        class="inline-flex items-center gap-0 align-middle bg-yellow-100/80 dark:bg-yellow-900/80 rounded-full p-0.5">
                                    @for($i = 0; $i < (int) $ad->tier; $i++)
                                            <svg class="size-4 shrink-0 text-amber-500 dark:text-amber-300"
                                                 viewBox="0 0 24 24" fill="CurrentColor"
                                                 xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11.4806 3.4995C11.6728 3.04044 12.3272 3.04044 12.5194 3.4995L14.6458 8.5799C14.7269 8.77364 14.9094 8.90553 15.1185 8.92208L20.6001 9.35611C21.0957 9.39534 21.2979 10.0134 20.9203 10.3349L16.7445 13.8906C16.5852 14.0262 16.5156 14.2404 16.5642 14.4444L17.8397 19.7973C17.9551 20.2816 17.4258 20.6632 17.0014 20.404L12.3134 17.5411C12.1344 17.4317 11.8656 17.4317 11.6866 17.5411L6.99863 20.404C6.57418 20.6632 6.04489 20.2816 6.16035 19.7973L7.43577 14.4444C7.4844 14.2404 7.4148 14.0262 7.2555 13.8906L3.07973 10.3349C2.70213 10.0134 2.9043 9.39534 3.39994 9.35611L8.88149 8.92208C9.09062 8.90553 9.27307 8.77364 9.35417 8.5799L11.4806 3.4995Z"></path>
                                        </svg>
                                        @endfor
                                </span>
                                @endif
                            @endif
                            <h2 style="word-break: break-word"

                                class="text-sm inline text-neutral-800 dark:text-white text-sm z-10 font-medium text-left rtl:text-right">
                                {{ str($ad->title)->words('11') }}
                            </h2>
                        </a>
                        @if($inventoryRemainingLabel)
                            <div class="{{ $archiveInventoryWrapClass }}">
                                <span

                                    class="inline text-xs text-rose-500 dark:text-rose-400">
                                    {{ $inventoryRemainingLabel }}
                                </span>
                            </div>
                        @endif
                        @if($ad->labels)
                            <div class="ad_labels bg-slate-500/5 p-2 rounded-lg mt-2">
                                @foreach(json_decode($ad->labels , true) as $key => $value)
                                    <p class="text-xs text-neutral-500">
                                        {{ $key }} :

                                        @if($value == 'true')
                                            <span class="font-black">✓</span>
                                        @elseif($value == 'false')
                                            <span class="font-black">✕</span>
                                        @else
                                            <span class="font-medium">{{ $value }}</span>
                                        @endif

                                    </p>
                                @endforeach
                            </div>
                        @endif
                        @php
                            $badgeLabels = [];
                            if ($ad->badges) {
                                $decodedBadges = json_decode($ad->badges, true);
                                if (is_array($decodedBadges) && isset($decodedBadges['labels']) && is_array($decodedBadges['labels'])) {
                                    foreach ($decodedBadges['labels'] as $labelItem) {
                                        if (!is_array($labelItem)) {
                                            continue;
                                        }

                                        $labelTitle = trim((string) ($labelItem['title'] ?? ''));
                                        $labelSvg = trim((string) ($labelItem['svg'] ?? ''));
                                        if ($labelTitle === '' || $labelSvg === '') {
                                            continue;
                                        }

                                        $badgeLabels[] = [
                                            'id' => (string) ($labelItem['id'] ?? ''),
                                            'title' => $labelTitle,
                                            'svg' => $labelSvg,
                                        ];
                                    }
                                }
                            }
                        @endphp
                        @if(!empty($badgeLabels))
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach($badgeLabels as $labelItem)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-500/10 px-2 py-1 text-[11px] font-medium text-slate-500">
                                        <span
                                            class="inline-flex size-3.5 items-center justify-center [&>svg]:size-3.5 [&>svg]:shrink-0">
                                            {!! $labelItem['svg'] !!}
                                        </span>
                                        <span>{{ $labelItem['title'] }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        <div class="left-2 bottom-2 absolute">
                        </div>
                    </div>

                    <div class="{{ $archiveCardMediaWrapperClass }}">
                        @if($hasDiscount)
                            <span
                                class="{{ $archiveDiscountPercentBadgeClass }}">
                                {{ (int) $discountPercent }}%
                            </span>
                        @endif
                        <img alt="{{$ad->title}}"
                             class="{{ $archiveCardMediaClass }}"
                             class=""
                             src="{{ $ad->thumb ?  $base_url . '/storage/uploads/' . $ad->slug . '/thumb.webp' . '?v=' . $ad->thumb : '/storage/photos/default_image.png' }}"
                             loading="lazy">
                        @if($ad->status === 'out_of_stock')
                            <div style="z-index: 3"
                                 class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div
                                    class="relative w-24 h-24 md:w-28 md:h-28 rotate-[-11deg] drop-shadow-[0_4px_10px_rgba(0,0,0,0.45)]">
                                    <span
                                        class="absolute inset-0 rounded-full border-[5px] border-red-700 bg-white/25 backdrop-blur-[1.5px]"></span>
                                    <span class="absolute inset-[7px] rounded-full border-[2px] border-red-700"></span>
                                    <span
                                        class="absolute inset-0 flex items-center justify-center text-rose-800 text-xl md:text-2xl font-black tracking-tight [text-shadow:0_1px_0_rgba(255,255,255,0.6)]">
                                        {{ \App\Helpers\Configs::get('out_of_stock_label') == '' ? __('wallet.out_of_stock') : \App\Helpers\Configs::get('out_of_stock_label') }}
                                    </span>
                                </div>
                            </div>
                        @endif
                        @if($hasDiscount && $discountEndAtIso)
                            <span
                                x-data="{
                                    endTs: new Date(@js($discountEndAtIso)).getTime(),
                                    remaining: '00:00:00',
                                    timer: null,
                                    init() {
                                        this.tick();
                                        this.timer = setInterval(() => this.tick(), 1000);
                                    },
                                    tick() {
                                        const diff = this.endTs - Date.now();
                                        if (diff <= 0) {
                                            this.remaining = '00:00:00';
                                            if (this.timer) {
                                                clearInterval(this.timer);
                                                this.timer = null;
                                            }
                                            return;
                                        }

                                        const totalSeconds = Math.floor(diff / 1000);
                                        const hours = Math.floor(totalSeconds / 3600);
                                        const minutes = Math.floor((totalSeconds % 3600) / 60);
                                        const seconds = totalSeconds % 60;

                                        const hh = String(hours).padStart(2, '0');
                                        const mm = String(minutes).padStart(2, '0');
                                        const ss = String(seconds).padStart(2, '0');
                                        this.remaining = `${hh}:${mm}:${ss}`;
                                    }
                                }"
                                x-init="init()"
                                dir="ltr"
                                class="{{ $archiveDiscountTimerBadgeClass }}">
                                <span x-text="remaining"></span>
                            </span>
                        @endif
                        <span style="display: none;"
                              class="viewed-label whitespace-nowrap text-xs leading-none text-white px-2 py-1 rounded-md bg-gray-500 dark:bg-slate-700 font-medium absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-8 opacity-70 hover:hidden duration-100 group-hover:opacity-15">
                            @lang('ui.viewed')
                        </span>

                        @if($isPinned)
                            <span
                                class="{{ $archivePinnedBadgeClass }}">
                                <svg class="size-4 inline" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg"><g
                                        id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier"
                                                                                       stroke-linecap="round"
                                                                                       stroke-linejoin="round"></g><g
                                        id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M17.1218 1.87023C15.7573 0.505682 13.4779 0.76575 12.4558 2.40261L9.61062 6.95916C9.61033 6.95965 9.60913 6.96167 9.6038 6.96549C9.59728 6.97016 9.58336 6.97822 9.56001 6.9848C9.50899 6.99916 9.44234 6.99805 9.38281 6.97599C8.41173 6.61599 6.74483 6.22052 5.01389 6.87251C4.08132 7.22378 3.61596 8.03222 3.56525 8.85243C3.51687 9.63502 3.83293 10.4395 4.41425 11.0208L7.94975 14.5563L1.26973 21.2363C0.879206 21.6269 0.879206 22.26 1.26973 22.6506C1.66025 23.0411 2.29342 23.0411 2.68394 22.6506L9.36397 15.9705L12.8995 19.5061C13.4808 20.0874 14.2853 20.4035 15.0679 20.3551C15.8881 20.3044 16.6966 19.839 17.0478 18.9065C17.6998 17.1755 17.3043 15.5086 16.9444 14.5375C16.9223 14.478 16.9212 14.4114 16.9355 14.3603C16.9421 14.337 16.9502 14.3231 16.9549 14.3165C16.9587 14.3112 16.9606 14.31 16.9611 14.3098L21.5177 11.4645C23.1546 10.4424 23.4147 8.16307 22.0501 6.79853L17.1218 1.87023ZM14.1523 3.46191C14.493 2.91629 15.2528 2.8296 15.7076 3.28445L20.6359 8.21274C21.0907 8.66759 21.0041 9.42737 20.4584 9.76806L15.9019 12.6133C14.9572 13.2032 14.7469 14.3637 15.0691 15.2327C15.3549 16.0037 15.5829 17.1217 15.1762 18.2015C15.1484 18.2752 15.1175 18.3018 15.0985 18.3149C15.0743 18.3316 15.0266 18.3538 14.9445 18.3589C14.767 18.3699 14.5135 18.2916 14.3137 18.0919L5.82846 9.6066C5.62872 9.40686 5.55046 9.15333 5.56144 8.97583C5.56651 8.8937 5.58877 8.84605 5.60548 8.82181C5.61855 8.80285 5.64516 8.7719 5.71886 8.74414C6.79869 8.33741 7.91661 8.56545 8.68762 8.85128C9.55668 9.17345 10.7171 8.96318 11.3071 8.01845L14.1523 3.46191Z"
                                                                        fill="CurrentColor"></path> </g></svg>
                                                    </span>
                        @endif

                        @if($ad->badges && in_array('special' , json_decode($ad->badges, true)))
                            <span
                                class="text-xs text-white px-2 me-2 py-1 rounded-md bg-[#E51542] font-medium absolute right-2 bottom-2 mt-2">
                                                    <svg class="size-4 inline-block" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                d="M12 3L14.0357 8.16153C14.2236 8.63799 14.3175 8.87622 14.4614 9.0771C14.5889 9.25516 14.7448 9.41106 14.9229 9.53859C15.1238 9.68245 15.362 9.77641 15.8385 9.96432L21 12L15.8385 14.0357C15.362 14.2236 15.1238 14.3175 14.9229 14.4614C14.7448 14.5889 14.5889 14.7448 14.4614 14.9229C14.3175 15.1238 14.2236 15.362 14.0357 15.8385L12 21L9.96432 15.8385C9.77641 15.362 9.68245 15.1238 9.53859 14.9229C9.41106 14.7448 9.25516 14.5889 9.0771 14.4614C8.87622 14.3175 8.63799 14.2236 8.16153 14.0357L3 12L8.16153 9.96432C8.63799 9.77641 8.87622 9.68245 9.0771 9.53859C9.25516 9.41106 9.41106 9.25516 9.53859 9.0771C9.68245 8.87622 9.77641 8.63799 9.96432 8.16153L12 3Z"
                                                                stroke="#fdd408" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path> </g></svg>
                                                    {{ $special_label }}
                                                    </span>
                        @endif
                    </div>
                </div>

                <div
                    class="text-neutral-500 dark:text-sky-100 bg-gray-100/20 dark:bg-gray-800/20 p-1 rounded-md mt-1 rounded-bl-xl rounded-br-xl text-sm w-full flex px-2 items-center flex-wrap gap-1">
                    <div
                        class="inline font-light text-sm">
                        @if($ad->city_id)
                            {{ $ad->city_name ?? '' }}
                            @if($ad->neighborhood)
                                <span
                                    class="font-light text-xs">
                                                    {{ $ad->neighborhood->name ?? null }}</span>
                            @endif
                        @endif

                        @if($ad->badges && in_array('verified' , json_decode($ad->badges, true)))
                            <span
                                class="verified_badge text-xs me-1 rounded-full dark:text-blue-300 text-blue-500">
                                                    <svg class="size-5 inline" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                opacity="0.4"
                                                                d="M9.59236 3.20031C9.34886 3.40782 9.2271 3.51158 9.09706 3.59874C8.79896 3.79854 8.46417 3.93721 8.1121 4.00672C7.95851 4.03705 7.79903 4.04977 7.48008 4.07522L7.48007 4.07523C6.67869 4.13918 6.278 4.17115 5.94371 4.28923C5.17051 4.56233 4.56233 5.17051 4.28923 5.94371C4.17115 6.278 4.13918 6.67869 4.07523 7.48007L4.07522 7.48008C4.04977 7.79903 4.03705 7.95851 4.00672 8.1121C3.93721 8.46417 3.79854 8.79896 3.59874 9.09706C3.51158 9.2271 3.40781 9.34887 3.20028 9.59239L3.20027 9.5924C2.67883 10.2043 2.4181 10.5102 2.26522 10.8301C1.91159 11.57 1.91159 12.43 2.26522 13.1699C2.41811 13.4898 2.67883 13.7957 3.20027 14.4076L3.20031 14.4076C3.4078 14.6511 3.51159 14.7729 3.59874 14.9029C3.79854 15.201 3.93721 15.5358 4.00672 15.8879C4.03705 16.0415 4.04977 16.201 4.07522 16.5199L4.07523 16.5199C4.13918 17.3213 4.17115 17.722 4.28923 18.0563C4.56233 18.8295 5.17051 19.4377 5.94371 19.7108C6.27799 19.8288 6.67867 19.8608 7.48 19.9248L7.48008 19.9248C7.79903 19.9502 7.95851 19.963 8.1121 19.9933C8.46417 20.0628 8.79896 20.2015 9.09706 20.4013C9.22711 20.4884 9.34887 20.5922 9.5924 20.7997C10.2043 21.3212 10.5102 21.5819 10.8301 21.7348C11.57 22.0884 12.43 22.0884 13.1699 21.7348C13.4898 21.5819 13.7957 21.3212 14.4076 20.7997C14.6511 20.5922 14.7729 20.4884 14.9029 20.4013C15.201 20.2015 15.5358 20.0628 15.8879 19.9933C16.0415 19.963 16.201 19.9502 16.5199 19.9248L16.52 19.9248C17.3213 19.8608 17.722 19.8288 18.0563 19.7108C18.8295 19.4377 19.4377 18.8295 19.7108 18.0563C19.8288 17.722 19.8608 17.3213 19.9248 16.52L19.9248 16.5199C19.9502 16.201 19.963 16.0415 19.9933 15.8879C20.0628 15.5358 20.2015 15.201 20.4013 14.9029C20.4884 14.7729 20.5922 14.6511 20.7997 14.4076C21.3212 13.7957 21.5819 13.4898 21.7348 13.1699C22.0884 12.43 22.0884 11.57 21.7348 10.8301C21.5819 10.5102 21.3212 10.2043 20.7997 9.5924C20.5922 9.34887 20.4884 9.22711 20.4013 9.09706C20.2015 8.79896 20.0628 8.46417 19.9933 8.1121C19.963 7.95851 19.9502 7.79903 19.9248 7.48008L19.9248 7.48C19.8608 6.67867 19.8288 6.27799 19.7108 5.94371C19.4377 5.17051 18.8295 4.56233 18.0563 4.28923C17.722 4.17115 17.3213 4.13918 16.5199 4.07523L16.5199 4.07522C16.201 4.04977 16.0415 4.03705 15.8879 4.00672C15.5358 3.93721 15.201 3.79854 14.9029 3.59874C14.7729 3.51158 14.6511 3.40781 14.4076 3.20027C13.7957 2.67883 13.4898 2.41811 13.1699 2.26522C12.43 1.91159 11.57 1.91159 10.8301 2.26522C10.5102 2.4181 10.2043 2.67883 9.5924 3.20027L9.59236 3.20031Z"
                                                                fill="#0f89e6"></path> <path
                                                                d="M16.3736 9.86298C16.6914 9.54515 16.6914 9.02984 16.3736 8.71201C16.0557 8.39417 15.5404 8.39417 15.2226 8.71201L10.3723 13.5623L8.77753 11.9674C8.4597 11.6496 7.94439 11.6496 7.62656 11.9674C7.30873 12.2853 7.30873 12.8006 7.62656 13.1184L9.79685 15.2887C10.1147 15.6065 10.63 15.6065 10.9478 15.2887L16.3736 9.86298Z"
                                                                fill="#0f89e6"></path> </g></svg>
                                                    {{ $verified_badge_title }}
                                                    </span>
                        @endif

                        @if($ad->likes_count)
                            <div
                                class="me-auto text-xs px-1 py-1 rounded-full items-center dark:text-neutral-400 text-rose-500 like_btn pr-2 inline">
                                <svg class="inline-block h-4 me-1"
                                     fill="CurrentColor" version="1.1"
                                     baseProfile="tiny" id="Layer_1"
                                     xmlns="http://www.w3.org/2000/svg"
                                     viewBox="-0.5 0.5 42 42" xml:space="preserve"><g
                                        id="SVGRepo_bgCarrier"
                                        stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier"
                                       stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M20.938,10.725C14.51,0.796,1.5,6.205,1.5,17.021c0,8.122,17.836,20.827,19.438,22.479 C22.551,37.848,39.5,25.143,39.5,17.021C39.5,6.287,27.378,0.796,20.938,10.725z"></path>
                                    </g></svg>
                                <span class="inline-block">{{ $ad->likes_count }}</span>
                            </div>
                        @endif
                    </div>

                    @if(\App\Helpers\Configs::get('OpeningHours_module') && $ShowOpeningHours)
                        @if($ad->isFullTime($current_day))
                            <div
                                class="inline text-xs text-green-500 rtl:mr-auto ltr:ml-auto">
                                <svg class="size-4 inline-block" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path opacity="0.4"
                                              d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                              fill="CurrentColor"></path>
                                        <path
                                            d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                                            fill="CurrentColor"></path>
                                    </g>
                                </svg>
                                @lang('ui.twenty_four_hours')
                            </div>
                        @elseif ($ad->isOpen($current_day , $current_hour))
                            <div
                                class="inline text-xs text-green-500 rtl:mr-auto ltr:ml-auto">
                                <svg class="size-4 inline-block" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z"
                                            fill="CurrentColor"></path>
                                        <path
                                            d="M2.72778 5.81803C2.62732 5.41619 2.22012 5.17186 1.81828 5.27233C1.41643 5.37279 1.17211 5.77999 1.27257 6.18184L1.65454 7.7097C2.3593 10.5287 4.49604 12.7495 7.25018 13.5787L7.25018 18.0519C7.25015 18.9504 7.25012 19.6996 7.33009 20.2944C7.41449 20.9222 7.60016 21.489 8.05563 21.9445C8.5111 22.3999 9.0779 22.5856 9.7057 22.67C10.3005 22.75 11.0497 22.75 11.9482 22.7499H12.0522C12.9507 22.75 13.6999 22.75 14.2947 22.67C14.9225 22.5856 15.4892 22.3999 15.9447 21.9445C16.4002 21.489 16.5859 20.9222 16.6703 20.2944C16.7502 19.6996 16.7502 18.9504 16.7502 18.052L16.7502 13.859C17.7313 14.1514 18.4808 15.0039 18.6058 16.067L19.2553 21.5876C19.3037 21.9989 19.6764 22.2932 20.0878 22.2448C20.4992 22.1964 20.7934 21.8237 20.745 21.4123L20.0956 15.8918C19.8512 13.815 18.0912 12.2499 16.0002 12.2499H8.0847C5.64125 11.6764 3.71957 9.78517 3.10975 7.3459L2.72778 5.81803Z"
                                            fill="CurrentColor"></path>
                                    </g>
                                </svg>
                                @lang('ui.open')
                            </div>
                        @elseif($ad->isOpen() !== null)
                            <div
                                class="inline text-xs text-orange-500 rtl:mr-auto ltr:ml-auto">
                                <svg class="inline-block size-4" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <g clip-path="url(#clip0_429_11108)">
                                            <path
                                                d="M14.8305 9.17367L13.3112 7.65438C13.6396 6.81816 13.8587 5.92696 13.9507 4.99842C14.0052 4.44883 14.4477 4 14.9999 4H15.9999C18.2091 4 20.0512 5.81867 19.5062 7.95952C19.1287 9.44253 18.544 10.8428 17.7848 12.1277M12.4854 12.4851C11.5278 13.4427 10.4092 14.2392 9.1736 14.8305L7.65431 13.3112C6.81809 13.6397 5.9269 13.8587 4.99836 13.9508C4.44876 14.0053 3.99994 14.4477 3.99994 15V16C3.99994 18.2091 5.81861 20.0513 7.95946 19.5063C10.7871 18.7864 13.3139 17.3135 15.3138 15.3136"
                                                stroke="CurrentColor" stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M4 4L20 20" stroke="CurrentColor" stroke-width="2.5"
                                                  stroke-linecap="round"></path>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_429_11108">
                                                <rect width="24" height="24" fill="white"></rect>
                                            </clipPath>
                                        </defs>
                                    </g>
                                </svg>
                                @lang('ui.closed')
                            </div>

                        @else
                            <div class="rtl:mr-auto ltr:ml-auto">
                            </div>
                        @endif
                    @endif

                    @if($ad->price == 'null' || $ad->price == '')

                    @elseif($ad->price == 0)
                        <div
                            class="archive_ad_price inline text-xs rtl:mr-auto ltr:ml-auto">
                            {{ $ad->numericPrice() }}
                        </div>
                    @else
                        <div
                            class="archive_ad_price inline text-xs rtl:mr-auto ltr:ml-auto">
                            @if($hasDiscount)
                                <span class="line-through text-neutral-500 dark:text-neutral-400">
                                    {{ number_format((float) $ad->price) }}
                                </span>
                                <span class="ms-1 font-semibold text-rose-500 dark:text-rose-300">
                                    {{ number_format($discountedPrice) }}
                                </span>
                            @else
                                {{ $ad->numericPrice() }}
                            @endif

                            @if($multi_currency && $ad->currency)
                                @if(file_exists(base_path('resources/views/custom/currencies.blade.php')))
                                    @include('custom.currencies')
                                @else
                                    @switch($ad->currency)
                                        @case('USD') $ @break
                                        @case('EUR') € @break
                                        @case('GBP') £ @break
                                        @case('JPY') ¥ @break
                                        @case('CNY') ¥ @break
                                        @case('CHF') Fr @break
                                        @case('CAD') C$ @break
                                        @case('AUD') A$ @break
                                        @case('NZD') NZ$ @break
                                        @case('INR') ₹ @break
                                        @case('RUB') ₽ @break
                                        @case('TRY') ₺ @break
                                        @case('IRR') ﷼ @break
                                        @case('IRT') تومان @break
                                        @case('AFN') AFN @break
                                        @case('AED') د.إ @break
                                        @case('SAR') ر.س @break
                                        @case('IQD') ع.د @break
                                        @case('KWD') د.ك @break
                                        @case('QAR') ر.ق @break
                                        @case('OMR') ر.ع @break
                                        @case('BHD') د.ب @break
                                        @case('JOD') د.ا @break
                                        @case('EGP') ج.م @break
                                        @case('KRW') ₩ @break
                                        @case('SGD') S$ @break
                                        @case('HKD') HK$ @break
                                        @case('SEK') kr @break
                                        @case('NOK') kr @break
                                        @case('DKK') kr @break
                                        @case('ZAR') R @break
                                        @case('BRL') R$ @break
                                        @case('MXN') $ @break
                                        @case('AZN') ₼ @break
                                        @case('GEL') ₾ @break
                                        @case('AMD') ֏ @break
                                        @case('THB') ฿ @break
                                        @case('VND') ₫ @break
                                        @case('ILS') ₪ @break
                                        @case('IDR') Rp @break
                                        @case('MYR') RM @break
                                        @case('PHP') ₱ @break
                                        @case('PLN') zł @break
                                        @case('CZK') Kč @break
                                        @case('HUF') Ft @break
                                        @case('PKR') ₨ @break
                                        @case('KGS') сом @break
                                        @case('TJS') SM @break
                                        @case('TMT') T @break
                                        @case('UZS') som @break
                                        @case('UAH') ₴ @break
                                        @case('BTC') ₿ @break
                                        @case('ETH') Ξ @break
                                        @case('USDT') ₮ @break
                                        @default
                                            {{ $ad->currency }}
                                    @endswitch
                                @endif
                            @else
                                {{ $currency }}
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@endif
