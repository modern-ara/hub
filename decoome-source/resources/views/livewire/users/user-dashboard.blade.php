<div class="min-h-screen user-dashboard-mobile-simple">
    @push('styles')
        <style>
            @media (max-width: 767px) {
                .user-dashboard-mobile-simple .mobile-simple-list {
                    border-radius: 1rem;
                    overflow: hidden;
                    background: #fff;
                }

                .dark .user-dashboard-mobile-simple .mobile-simple-list {
                    background: #0f172a;
                }

                .user-dashboard-mobile-simple .mobile-simple-list > * {
                    border-radius: 0 !important;
                    box-shadow: none !important;
                    border: 0 !important;
                    background: transparent !important;
                }

                .user-dashboard-mobile-simple .mobile-simple-list > * + * {
                    border-top: 1px solid rgb(241 245 249) !important;
                }

                .dark .user-dashboard-mobile-simple .mobile-simple-list > * + * {
                    border-top-color: rgb(30 41 59) !important;
                }

                .user-dashboard-mobile-simple [x-cloak] {
                    display: none !important;
                }

                @keyframes dashboard-chart-reveal {
                    from {
                        clip-path: inset(0 100% 0 0);
                        opacity: .45;
                    }
                    to {
                        clip-path: inset(0 0 0 0);
                        opacity: 1;
                    }
                }

                .dashboard-chart-reveal {
                    animation: dashboard-chart-reveal 700ms cubic-bezier(0.22, 1, 0.36, 1) both;
                    will-change: clip-path, opacity;
                }

                @media (prefers-reduced-motion: reduce) {
                    .dashboard-chart-reveal {
                        animation: none;
                    }
                }

                .user-dashboard-mobile-simple .mobile-flat {
                    border-radius: 0 !important;
                    box-shadow: none !important;
                    border: 0 !important;
                    background: transparent !important;
                }
            }
        </style>
    @endpush
    @push('scripts')
        <script
            src="/assets/js/scrollreveal.js"></script>
    @endpush

    @php
        $isAuthenticated = auth()->check();
        $user = $isAuthenticated ? auth()->user() : null;
        $userAdsCount = 0;
        $deletedAdsCount = 0;
        if ($isAuthenticated && \App\Helpers\Configs::get('Listing_module', 0)) {
            $userAdsQuery = \Modules\Listing\App\Models\Ad::query()->where('user_id', $user->id);
            $userAdsCount = (clone $userAdsQuery)->count();
            $deletedAdsCount = $userAdsQuery->onlyTrashed()->count();
        }
        $incomes = $isAuthenticated ? \App\Http\Controllers\Settings\WalletController::getIncomeBalance($user) : 0;
        $withdrawal_requests = $isAuthenticated ? App\Models\Withdrawal::where('user_id', $user->id)->count() : 0;
        $digitalFilePurchasesCount = 0;
        $digitalFileEnabled = \App\Helpers\Configs::get('DigitalFile_module', 0);
        $isDigitalFileSeller = !$digitalFileEnabled || ($isAuthenticated && \Modules\DigitalFile\App\Support\DigitalFileSeller::canSell($user));
        $digitalFileSalesToday = 0;
        $digitalFileSalesMonth = 0;
        $digitalFileSalesYear = 0;
        $digitalFileSoldFiles = 0;
        if ($isAuthenticated && \App\Helpers\Configs::get('DigitalFile_module', 0)) {
            $digitalFilePurchasesCount = \Modules\DigitalFile\App\Models\AdDigitalFilePurchase::query()
                ->where('buyer_id', $user->id)
                ->whereIn('status', ['paid', 'completed'])
                ->count();

            if ($isDigitalFileSeller) {
                $digitalFileSoldFiles = \Modules\DigitalFile\App\Models\AdDigitalFilePurchase::query()
                    ->where('seller_id', $user->id)
                    ->whereIn('status', ['paid', 'completed'])
                    ->count();
                $digitalFileSalesToday = \Modules\DigitalFile\App\Models\AdDigitalFilePurchase::query()
                    ->where('seller_id', $user->id)
                    ->whereIn('status', ['paid', 'completed'])
                    ->whereDate('created_at', now()->toDateString())
                    ->sum('amount');
                $digitalFileSalesMonth = \Modules\DigitalFile\App\Models\AdDigitalFilePurchase::query()
                    ->where('seller_id', $user->id)
                    ->whereIn('status', ['paid', 'completed'])
                    ->whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->sum('amount');
                $digitalFileSalesYear = \Modules\DigitalFile\App\Models\AdDigitalFilePurchase::query()
                    ->where('seller_id', $user->id)
                    ->whereIn('status', ['paid', 'completed'])
                    ->whereYear('created_at', now()->year)
                    ->sum('amount');
            }
        }
    @endphp

    @if($isAuthenticated && $user->role == 'superuser')
        @php
            $ads_count = \Modules\Listing\App\Models\Ad::count();
            $users_count = \App\Models\User::count();
        @endphp
    @endif

    <!-- Custom Dashboard Widgets -->
    @if(file_exists(base_path('custom/resources/views/dashboardWidget.blade.php')))
        @include('custom::dashboardWidget')
    @endif

    <!-- User Profile Card -->
    <div class="container mx-auto mb-6">
        <div class="relative p-4 bg-white rounded-2xl dark:bg-slate-900 mobile-flat">
            @if($isAuthenticated)
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full overflow-hidden border border-slate-200 bg-gray-100 dark:bg-gray-800 dark:border-slate-700 flex-shrink-0">
                            @if($user->photo)
                                <img class="w-full h-full object-cover" src="/storage/{{ $user->photo }}"
                                     alt="{{ $user->name }}">
                            @else
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                    <circle cx="12" cy="6" r="4" stroke="CurrentColor" stroke-width="1.5"></circle>
                                    <ellipse opacity="0.5" cx="12" cy="17" rx="7" ry="4" stroke="CurrentColor"
                                             stroke-width="1.5"></ellipse>
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-lg font-semibold text-gray-800 dark:text-white truncate">
                                {{ $user->name }}
                            </h1>
                            <span
                                class="inline-flex mt-1 px-2 py-0.5 text-xs text-gray-500 rounded-lg dark:text-gray-400 bg-slate-300/10">
                            {{ $user->phone }}
                        </span>
                            @if($user->has_subscription)
                                <div class="flex items-center text-xs text-yellow-600 dark:text-yellow-400">
                                    <svg class="w-3 h-3 me-1" viewBox="0 0 24 24" version="1.1"
                                         xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                                        <path
                                            d="M12.9873,5.73973 C13.5921,5.39577 14,4.74552 14,4 C14,2.89543 13.1046,2 12,2 C10.8954,2 10,2.89543 10,4 C10,4.7472 10.4097,5.39869 11.0168,5.74205 L11.0078,5.76034 C10.3521,7.12693 9.44232,9.08475 8.03664,9.81975 C6.88336,10.4228 5.22628,10.1194 3.99634,9.8944 C3.94215,9.11525 3.29293,8.5 2.5,8.5 C1.67157,8.5 1,9.17157 1,10 C1,10.7347 1.52815,11.346 2.22548,11.4749 L5.17264,19.0836 C5.62005,20.2387 6.7314,21 7.97011,21 L16.0299,21 C17.2686,21 18.3799,20.2387 18.8274,19.0836 L21.7745,11.4749 C22.4718,11.346 23,10.7347 23,10 C23,9.17157 22.3284,8.5 21.5,8.5 C20.7223,8.5 20.0828,9.09186 20.0074,9.84973 C18.7483,10.013 17.1251,10.2213 15.9634,9.61387 C14.5859,8.89364 13.6634,7.07077 12.9873,5.73973 Z"
                                            fill="CurrentColor"></path>
                                    </svg>
                                    @lang('user.special_member')
                                </div>
                            @endif
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                @lang('user.membership_history'):
                                {{ str_replace(' ' . __('user.time_before'), '', \Carbon\Carbon::parse($user->created_at)->diffForHumans()) }}
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if(\App\Helpers\Configs::get('Shahkar_module') && $user->verify_level() != 'fullyVerified')
                            <a href="{{ route('shahkar_service_verify') }}" wire:navigate
                               class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-xl transition-colors dark:bg-gray-800 dark:text-blue-200 dark:border-blue-700">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M9.5924 3.20027C9.34888 3.4078 9.22711 3.51158 9.09706 3.59874C8.79896 3.79854 8.46417 3.93721 8.1121 4.00672C7.95851 4.03705 7.79903 4.04977 7.48008 4.07522C6.6787 4.13918 6.278 4.17115 5.94371 4.28923C5.17051 4.56233 4.56233 5.17051 4.28923 5.94371C4.17115 6.278 4.13918 6.6787 4.07522 7.48008C4.04977 7.79903 4.03705 7.95851 4.00672 8.1121C3.93721 8.46417 3.79854 8.79896 3.59874 9.09706C3.51158 9.22711 3.40781 9.34887 3.20027 9.5924C2.67883 10.2043 2.4181 10.5102 2.26522 10.8301C1.91159 11.57 1.91159 12.43 2.26522 13.1699C2.41811 13.4898 2.67883 13.7957 3.20027 14.4076C3.40778 14.6511 3.51158 14.7729 3.59874 14.9029C3.79854 15.201 3.93721 15.5358 4.00672 15.8879C4.03705 16.0415 4.04977 16.201 4.07522 16.5199C4.13918 17.3213 4.17115 17.722 4.28923 18.0563C4.56233 18.8295 5.17051 19.4377 5.94371 19.7108C6.278 19.8288 6.6787 19.8608 7.48008 19.9248C7.79903 19.9502 7.95851 19.963 8.1121 19.9933C8.46417 20.0628 8.79896 20.2015 9.09706 20.4013C9.22711 20.4884 9.34887 20.5922 9.5924 20.7997C10.2043 21.3212 10.5102 21.5819 10.8301 21.7348C11.57 22.0884 12.43 22.0884 13.1699 21.7348C13.4898 21.5819 13.7957 21.3212 14.4076 20.7997C14.6511 20.5922 14.7729 20.4884 14.9029 20.4013C15.201 20.2015 15.5358 20.0628 15.8879 19.9933C16.0415 19.963 16.201 19.9502 16.5199 19.9248C17.3213 19.8608 17.722 19.8288 18.0563 19.7108C18.8295 19.4377 19.4377 18.8295 19.7108 18.0563C19.8288 17.722 19.8608 17.3213 19.9248 16.5199C19.9502 16.201 19.963 16.0415 19.9933 15.8879C20.0628 15.5358 20.2015 15.201 20.4013 14.9029C20.4884 14.7729 20.5922 14.6511 20.7997 14.4076C21.3212 13.7957 21.5819 13.4898 21.7348 13.1699C22.0884 12.43 22.0884 11.57 21.7348 10.8301C21.5819 10.5102 21.3212 10.2043 20.7997 9.5924C20.5922 9.34887 20.4884 9.22711 20.4013 9.09706C20.2015 8.79896 20.0628 8.46417 19.9933 8.1121C19.963 7.95851 19.9502 7.79903 19.9248 7.48008C19.8608 6.6787 19.8288 6.278 19.7108 5.94371C19.4377 5.17051 18.8295 4.56233 18.0563 4.28923C17.722 4.17115 17.3213 4.13918 16.5199 4.07522C16.201 4.04977 16.0415 4.03705 15.8879 4.00672C15.5358 3.93721 15.201 3.79854 14.9029 3.59874C14.7729 3.51158 14.6511 3.40781 14.4076 3.20027C13.7957 2.67883 13.4898 2.41811 13.1699 2.26522C12.43 1.91159 11.57 1.91159 10.8301 2.26522C10.5102 2.4181 10.2043 2.67883 9.5924 3.20027ZM16.3735 9.86314C16.6913 9.5453 16.6913 9.03 16.3735 8.71216C16.0557 8.39433 15.5403 8.39433 15.2225 8.71216L10.3723 13.5624L8.77746 11.9676C8.45963 11.6498 7.94432 11.6498 7.62649 11.9676C7.30866 12.2854 7.30866 12.8007 7.62649 13.1186L9.79678 15.2889C10.1146 15.6067 10.6299 15.6067 10.9478 15.2889L16.3735 9.86314Z"
                                          fill="CurrentColor"></path>
                                </svg>
                                @lang('user.verify_identity_for_blue_tick')
                            </a>
                        @endif
                        <a href="{{ route('edit_profile') }}" wire:navigate
                           class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-xl transition-colors dark:bg-gray-800 dark:text-blue-200 dark:border-blue-700">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 8.00012L4 16.0001V20.0001L8 20.0001L16 12.0001M12 8.00012L14.8686 5.13146L14.8704 5.12976C15.2652 4.73488 15.463 4.53709 15.691 4.46301C15.8919 4.39775 16.1082 4.39775 16.3091 4.46301C16.5369 4.53704 16.7345 4.7346 17.1288 5.12892L18.8686 6.86872C19.2646 7.26474 19.4627 7.46284 19.5369 7.69117C19.6022 7.89201 19.6021 8.10835 19.5369 8.3092C19.4628 8.53736 19.265 8.73516 18.8695 9.13061L18.8686 9.13146L16 12.0001M12 8.00012L16 12.0001"
                                    stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            @lang('user.edit_profile')
                        </a>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" wire:navigate
                   class="flex items-center justify-between gap-3 p-1 rounded-xl">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full overflow-hidden border border-slate-200 bg-gray-100 dark:bg-gray-800 dark:border-slate-700 flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <circle cx="12" cy="6" r="4" stroke="CurrentColor" stroke-width="1.5"></circle>
                                <ellipse opacity="0.5" cx="12" cy="17" rx="7" ry="4" stroke="CurrentColor"
                                         stroke-width="1.5"></ellipse>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-base font-semibold text-gray-800 dark:text-white truncate">وارد حساب کاربری
                                شوید</h1>
                            <span class="inline-flex mt-1 text-xs text-gray-500 dark:text-gray-400">
                            برای استفاده از امکانات
                        </span>
                        </div>
                    </div>
                    <svg class="size-6 text-gray-400 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </svg>
                </a>
            @endif

            @if($isAuthenticated && $user->has_subscription)
                <div class="p-3 mt-3 rounded-lg bg-gray-50 dark:bg-gray-800">
                    @php
                        $remainingAdQuota = DB::table('quota')
                            ->where('user_id', $user->id)
                            ->where('type', 'ad')
                            ->whereNull('used_at')
                            ->where(function ($query) {
                                $query->whereNull('expire_at')
                                    ->orWhere('expire_at', '>=', now());
                            })
                            ->count() ?? 0;

                        $remainingRepublishQuota = DB::table('quota')
                            ->where('user_id', $user->id)
                            ->where('type', 'republish')
                            ->whereNull('used_at')
                            ->where(function ($query) {
                                $query->whereNull('expire_at')
                                    ->orWhere('expire_at', '>=', now());
                            })
                            ->count() ?? 0;

                        $remainingPinQuota = DB::table('quota')
                            ->where('user_id', $user->id)
                            ->where('type', 'pin')
                            ->whereNull('used_at')
                            ->where(function ($query) {
                                $query->whereNull('expire_at')
                                    ->orWhere('expire_at', '>=', now());
                            })
                            ->count() ?? 0;

                        $remainingSpecialQuota = DB::table('quota')
                            ->where('user_id', $user->id)
                            ->where('type', 'special')
                            ->whereNull('used_at')
                            ->where(function ($query) {
                                $query->whereNull('expire_at')
                                    ->orWhere('expire_at', '>=', now());
                            })
                            ->count() ?? 0;
                    @endphp
                    <div class="mb-2 text-xs text-gray-600 dark:text-gray-400">@lang('user.remaining_quotas')</div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-green-500 me-1" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            @lang('user.free_ad_registration')
                            : {{ number_format($remainingAdQuota) }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-green-500 me-1" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            @lang('user.free_boost')
                            : {{ number_format($remainingRepublishQuota) }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-green-500 me-1" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            @lang('user.free_pins')
                            : {{ number_format($remainingPinQuota) }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-green-500 me-1" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            @lang('user.free_special_ad')
                            : {{ number_format($remainingSpecialQuota) }}
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @if($isAuthenticated && $listingModuleEnabled && \App\Helpers\Configs::get('show_ad_insights', 1))
        <div class="container mx-auto mb-6" wire:init="loadTotalAdViews">
            <div class="rounded-2xl bg-white p-4 dark:bg-slate-900 mobile-flat">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                <circle cx="12" cy="12" r="2.5" stroke-width="1.8"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800 dark:text-white">بازدید کل آگهی‌های شما</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">بروزرسانی روزانه</p>
                        </div>
                    </div>
                    <div class="text-left">
                        @if(is_null($totalAdViews))
                            <svg class="size-5 animate-spin text-indigo-500" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" aria-label="در حال دریافت آمار بازدید">
                                <circle class="opacity-25" cx="12" cy="12" r="9" stroke-width="3"/>
                                <path class="opacity-90" d="M21 12a9 9 0 0 0-9-9" stroke-width="3"
                                      stroke-linecap="round"/>
                            </svg>
                        @else
                            <span class="text-lg font-bold text-slate-800 dark:text-white">
                                {{ number_format($totalAdViews) }}
                            </span>
                        @endif
                    </div>
                </div>

                @if(is_null($totalAdViews))
                    <div class="mt-5 border-t border-slate-100 pt-4 dark:border-slate-800" aria-live="polite"
                         aria-label="در حال بارگذاری نمودار بازدید">
                        <div class="mb-4 flex gap-2">
                            <span class="h-8 w-20 animate-pulse rounded-lg bg-slate-100 dark:bg-slate-800"></span>
                            <span class="h-8 w-24 animate-pulse rounded-lg bg-slate-100 dark:bg-slate-800"></span>
                            <span class="h-8 w-24 animate-pulse rounded-lg bg-slate-100 dark:bg-slate-800"></span>
                        </div>
                        <div class="flex h-72 items-end gap-2 rounded-xl bg-slate-50 px-4 pb-4 dark:bg-slate-800/50">
                            @foreach([35, 58, 44, 72, 50, 88, 64, 78, 48, 92, 61, 70] as $height)
                                <span class="flex-1 animate-pulse rounded-t bg-slate-200 dark:bg-slate-700"
                                      style="height: {{ $height }}%"></span>
                            @endforeach
                        </div>
                    </div>
                @elseif($adViewStats)
                    @php
                        $dashboardChartConfigs = collect([
                            'week' => ['label' => '۷ روز اخیر', 'data' => $adViewStats['week'] ?? []],
                            'month' => ['label' => 'یک ماه اخیر', 'data' => $adViewStats['month'] ?? []],
                            'six_months' => ['label' => '۶ ماه اخیر', 'data' => $adViewStats['six_months'] ?? []],
                        ])->mapWithKeys(function (array $period, string $key) {
                            $data = collect($period['data'])->map(function (array $item) use ($key) {
                                $date = \Carbon\Carbon::parse($item['date'] . ($key === 'six_months' ? '-01' : ''));

                                return [
                                    'date' => app()->getLocale() === 'fa'
                                        ? (new \Hekmatinasser\Verta\Verta($date))->format($key === 'six_months' ? 'Y/m' : 'Y/m/d')
                                        : $date->format($key === 'six_months' ? 'Y-m' : 'Y-m-d'),
                                    'views' => $item['views'],
                                ];
                            });

                            return [$key => [
                                'type' => 'line',
                                'data' => ['labels' => $data->pluck('date')->values(), 'datasets' => [[
                                    'label' => $period['label'], 'data' => $data->pluck('views')->values(),
                                    'borderColor' => '#4f46e5', 'backgroundColor' => 'rgba(79, 70, 229, 0.14)',
                                    'fill' => true, 'tension' => 0.35,
                                ]]],
                                'options' => ['responsive' => true, 'maintainAspectRatio' => false, 'animation' => ['duration' => 700, 'easing' => 'easeOutQuart'], 'plugins' => ['legend' => ['display' => false]], 'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]],
                            ]];
                        })->all();
                    @endphp
                    <div wire:ignore id="dashboard-ad-view-chart" data-chart-configs='@json($dashboardChartConfigs)'
                         class="mt-5 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div class="mb-3 flex flex-wrap gap-2" data-chart-controls role="tablist"
                             aria-label="بازه زمانی بازدید آگهی‌ها">
                            @foreach(['week' => '۷ روز اخیر', 'month' => 'یک ماه اخیر', 'six_months' => '۶ ماه اخیر'] as $key => $label)
                                <button type="button" data-chart-range="{{ $key }}"
                                        @class([
                                            'rounded-lg px-3 py-2 text-xs font-medium transition-colors',
                                            'bg-indigo-600 text-white' => $key === 'month',
                                            'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $key !== 'month',
                                        ])
                                        aria-label="نمایش بازدید {{ $label }}">{{ $label }}</button>
                            @endforeach
                        </div>
                        <div data-chart-canvas class="h-72">
                            <canvas class="h-full w-full"></canvas>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @script
    <script>
        window.initializeDashboardAdViewChart = () => {
            const chartContainer = document.getElementById('dashboard-ad-view-chart');
            if (!chartContainer) return;

            const chartConfigs = JSON.parse(chartContainer.dataset.chartConfigs);
            const canvas = chartContainer.querySelector('canvas');
            const chartArea = chartContainer.querySelector('[data-chart-canvas]');

            const renderChart = (range) => {
                const existingChart = typeof Chart.getChart === 'function' ? Chart.getChart(canvas) : null;
                if (existingChart) existingChart.destroy();

                new Chart(canvas.getContext('2d'), chartConfigs[range]);
                chartArea.classList.remove('dashboard-chart-reveal');
                void chartArea.offsetWidth;
                chartArea.classList.add('dashboard-chart-reveal');

                chartContainer.querySelectorAll('[data-chart-range]').forEach((button) => {
                    const isActive = button.dataset.chartRange === range;
                    button.classList.toggle('bg-indigo-600', isActive);
                    button.classList.toggle('text-white', isActive);
                    button.classList.toggle('bg-slate-100', !isActive);
                    button.classList.toggle('text-slate-600', !isActive);
                    button.classList.toggle('dark:bg-slate-800', !isActive);
                    button.classList.toggle('dark:text-slate-300', !isActive);
                });
            };

            const initializeChart = () => {
                renderChart('month');
                chartContainer.querySelectorAll('[data-chart-range]').forEach((button) => {
                    button.onclick = () => renderChart(button.dataset.chartRange);
                });
            };

            if (window.Chart) {
                initializeChart();
                return;
            }

            const currentScript = document.querySelector('script[data-chart-js]');
            if (currentScript) {
                currentScript.addEventListener('load', initializeChart, {once: true});
                return;
            }

            const chartScript = document.createElement('script');
            chartScript.src = '/assets/js/chart.js';
            chartScript.dataset.chartJs = 'true';
            chartScript.onload = initializeChart;
            document.head.appendChild(chartScript);
        };

        const scheduleDashboardAdViewChart = () => setTimeout(() => window.initializeDashboardAdViewChart(), 0);
        Livewire.on('dashboard-ad-view-stats-loaded', scheduleDashboardAdViewChart);
        document.addEventListener('livewire:navigated', scheduleDashboardAdViewChart);
        scheduleDashboardAdViewChart();
    </script>
    @endscript

    @if($isAuthenticated && \App\Helpers\Configs::get('Business_module', 0) && \App\Helpers\Configs::get('Listing_module', 1))
        <div class="container mx-auto mb-6">
            <a href="{{ route('business.dashboard') }}" wire:navigate
               class="flex items-center justify-between gap-4 rounded-2xl border border-blue-200 bg-white p-4 text-slate-800 dark:border-blue-900 dark:bg-slate-900 dark:text-white mobile-flat">
                <div>
                    <h2 class="font-semibold">
                        {{ $user->shop ? __('business::business.manage_business') : __('business::business.register_your_business') }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">@lang('business::business.register_business_description')</p>
                </div>
                <svg class="size-6 shrink-0 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M9 6l6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    @endif

    @if($isAuthenticated && session()->has('original_admin_id'))
        <div class="container mx-auto mb-6">
            <a href="{{ route('revert-to-admin') }}"
               class="block w-full text-center p-4 bg-rose-600 text-white rounded-2xl shadow-lg font-bold text-lg mobile-flat">
                @lang('user.revert_to_admin')
            </a>
        </div>
    @endif

    <!-- Dashboard Cards -->
    <div class="container mx-auto ">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 mobile-simple-list">

            <!-- Mobile Quick Settings -->
            <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden"
                 x-data="{
                            ui_theme: $persist('auto'),
                            applyTheme(mode) {
                                if (mode === 'auto') {
                                    localStorage.removeItem('currentTheme');
                                    localStorage.removeItem('theme');
                                } else {
                                    localStorage.currentTheme = mode;
                                    localStorage.theme = mode;
                                }
                                this.ui_theme = mode;
                                switch_theme();
                            },
                            cycleTheme() {
                                if (this.ui_theme === 'light') {
                                    this.applyTheme('dark');
                                } else if (this.ui_theme === 'dark') {
                                    this.applyTheme('auto');
                                } else {
                                    this.applyTheme('light');
                                }
                            }
                        }">
                <div class="theme_switcher divide-y divide-gray-100 dark:divide-slate-800">
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <svg class="size-6 text-gray-500 dark:text-gray-400" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M11.0174 2.80157C6.37072 3.29221 2.75 7.22328 2.75 12C2.75 17.1086 6.89137 21.25 12 21.25C16.7767 21.25 20.7078 17.6293 21.1984 12.9826C19.8717 14.6669 17.8126 15.75 15.5 15.75C11.4959 15.75 8.25 12.5041 8.25 8.5C8.25 6.18738 9.33315 4.1283 11.0174 2.80157Z"
                                          fill="CurrentColor"></path>
                                </svg>
                                <span
                                    class="text-sm  text-gray-700 dark:text-gray-300">حالت نمایش</span>
                            </div>
                            <div
                                class="inline-flex items-center p-1 rounded-full bg-gray-100 dark:bg-slate-700 border border-gray-200 dark:border-slate-600">
                                <button type="button"
                                        class="px-2 py-1 text-xs rounded-full transition-colors"
                                        :class="ui_theme === 'light' ? 'bg-white dark:bg-slate-800 text-gray-800 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-300'"
                                        x-on:click="applyTheme('light')">
                                    روشن
                                </button>
                                <button type="button"
                                        class="px-2 py-1 text-xs rounded-full transition-colors"
                                        :class="ui_theme === 'dark' ? 'bg-white dark:bg-slate-800 text-gray-800 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-300'"
                                        x-on:click="applyTheme('dark')">
                                    تاریک
                                </button>
                                <button type="button"
                                        class="px-2 py-1 text-xs rounded-full transition-colors"
                                        :class="ui_theme === 'auto' ? 'bg-white dark:bg-slate-800 text-gray-800 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-300'"
                                        x-on:click="applyTheme('auto')">
                                    خودکار
                                </button>
                            </div>
                        </div>
                    </div>


                    @guest
                        <a href="{{ route('login') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                            <div class="flex items-center gap-2">
                                <svg class="size-6 text-gray-500 dark:text-gray-400" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5"
                                          d="M15.9998 2L14.9998 2C12.1714 2 10.7576 2.00023 9.87891 2.87891C9.00023 3.75759 9.00023 5.1718 9.00023 8.00023L9.00023 16.0002C9.00023 18.8287 9.00023 20.2429 9.87891 21.1215C10.7574 22 12.1706 22 14.9976 22L14.9998 22L15.9998 22C18.8282 22 20.2424 22 21.1211 21.1213C21.9998 20.2426 21.9998 18.8284 21.9998 16L21.9998 8L21.9998 7.99998C21.9998 5.17157 21.9998 3.75736 21.1211 2.87868C20.2424 2 18.8282 2 15.9998 2Z"
                                          fill="CurrentColor"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M1.25098 11.999C1.25098 11.5848 1.58676 11.249 2.00098 11.249L13.9735 11.249L12.0129 9.56845C11.6984 9.29889 11.662 8.82541 11.9315 8.51092C12.2011 8.19642 12.6746 8.16 12.9891 8.42957L16.4891 11.4296C16.6553 11.5721 16.751 11.7801 16.751 11.999C16.751 12.218 16.6553 12.426 16.4891 12.5685L12.9891 15.5685C12.6746 15.838 12.2011 15.8016 11.9315 15.4871C11.662 15.1726 11.6984 14.6991 12.0129 14.4296L13.9735 12.749L2.00098 12.749C1.58676 12.749 1.25098 12.4132 1.25098 11.999Z"
                                          fill="CurrentColor"></path>
                                </svg>
                                <span>@lang('ui.login')</span>
                            </div>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                            </svg>
                        </a>
                    @endguest
                </div>
            </div>

            @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
                <a href="{{ $isAuthenticated ? route('digitalfile.my_downloads') : route('login') }}" wire:navigate
                   class="p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900 flex items-center justify-between text-sm  text-gray-700 dark:text-gray-300 md:hidden">
                    <span class="flex items-center gap-2">
                        <svg class="size-6 text-gray-500 dark:text-gray-400" viewBox="0 0 24 24"
                             fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 10v6m0 0l-3-3m3 3l3-3M7 7h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2z"/>
                        </svg>
                        @lang('digitalfile::digitalfile.my_downloads')
                    </span>
                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ $digitalFilePurchasesCount }}</span>
                </a>
                @if($isAuthenticated && ! $isDigitalFileSeller)
                    <button type="button"
                            wire:click="becomeDigitalFileSeller"
                            wire:loading.attr="disabled"
                            class="p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900 flex items-center justify-between text-sm  text-gray-700 dark:text-gray-300 md:hidden disabled:opacity-50">
                        <span>@lang('digitalfile::digitalfile.become_seller')</span>
                        <span class="text-blue-500">@lang('ui.send')</span>
                    </button>
                @endif
                @if($isAuthenticated && $isDigitalFileSeller)
                    <div class="p-4 bg-white rounded-2xl dark:bg-slate-900">
                        <div class="mb-3 text-sm font-semibold text-gray-800 dark:text-white">
                            @lang('digitalfile::digitalfile.seller_sales_summary')
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-slate-800">
                                <div
                                    class="text-xs text-gray-500 dark:text-gray-400">@lang('digitalfile::digitalfile.sales_today')</div>
                                <div
                                    class="mt-1 font-semibold text-gray-900 dark:text-white">{{ number_format($digitalFileSalesToday) }}</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-slate-800">
                                <div
                                    class="text-xs text-gray-500 dark:text-gray-400">@lang('digitalfile::digitalfile.sales_month')</div>
                                <div
                                    class="mt-1 font-semibold text-gray-900 dark:text-white">{{ number_format($digitalFileSalesMonth) }}</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-slate-800">
                                <div
                                    class="text-xs text-gray-500 dark:text-gray-400">@lang('digitalfile::digitalfile.sales_year')</div>
                                <div
                                    class="mt-1 font-semibold text-gray-900 dark:text-white">{{ number_format($digitalFileSalesYear) }}</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-slate-800">
                                <div
                                    class="text-xs text-gray-500 dark:text-gray-400">@lang('digitalfile::digitalfile.sold_files')</div>
                                <div
                                    class="mt-1 font-semibold text-gray-900 dark:text-white">{{ number_format($digitalFileSoldFiles) }}</div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <!-- My Ads Card -->
            @if($isDigitalFileSeller)
                <a href="{{ $isAuthenticated ? route('ads.index') : route('login') }}" wire:navigate
                   class="hidden md:block p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900">
                    <div class="md:hidden flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="size-6 text-gray-500 dark:text-gray-400 flex-shrink-0"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 6.878V6a2.25 2.25 0 012.25-2.25h7.5A2.25 2.25 0 0118 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 004.5 9v.878m13.5-3A2.25 2.25 0 0119.5 9v.878m0 0a2.246 2.246 0 00-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0121 12v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6c0-.98.626-1.813 1.5-2.122"/>
                            </svg>
                            <span
                                class="text-sm  text-gray-700 dark:text-gray-300 truncate">@lang('ads.my_ads')</span>
                        </div>
                        <div class="text-sm  text-gray-500 dark:text-gray-400">
                            {{ $userAdsCount }}
                        </div>
                    </div>
                    <div class="hidden md:flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 me-3"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 6.878V6a2.25 2.25 0 012.25-2.25h7.5A2.25 2.25 0 0118 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 004.5 9v.878m13.5-3A2.25 2.25 0 0119.5 9v.878m0 0a2.246 2.246 0 00-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0121 12v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6c0-.98.626-1.813 1.5-2.122"/>
                            </svg>
                            <span class="text-sm  text-gray-700 dark:text-gray-300">@lang('ads.my_ads')</span>
                        </div>
                        <span
                            class="px-2 py-1 text-xs text-orange-600 bg-orange-100 rounded-full dark:bg-orange-900 dark:text-orange-400">@lang('user.management')</span>
                    </div>
                    <div class="hidden md:block text-lg font-semibold text-gray-800 dark:text-white">
                        {{ $userAdsCount }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">@lang('ads.ads')</span>
                    </div>
                </a>

                <!-- Wallet Card -->
                <a href="{{ $isAuthenticated ? route('wallet') : route('login') }}" wire:navigate
                   class="hidden md:block p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900">
                    <div class="hidden md:hidden flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="size-6 text-gray-500 dark:text-gray-400 flex-shrink-0" viewBox="-0.5 0 25 25"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <path
                                    d="M18 3.91992H6C3.79086 3.91992 2 5.71078 2 7.91992V17.9199C2 20.1291 3.79086 21.9199 6 21.9199H18C20.2091 21.9199 22 20.1291 22 17.9199V7.91992C22 5.71078 20.2091 3.91992 18 3.91992Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M2 9.96997H5.37006C6.16571 9.96997 6.92872 10.286 7.49133 10.8486C8.05394 11.4112 8.37006 12.1743 8.37006 12.97C8.37006 13.7656 8.05394 14.5287 7.49133 15.0913C6.92872 15.6539 6.16571 15.97 5.37006 15.97H2"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span
                                class="text-sm  text-gray-700 dark:text-gray-300 truncate">@lang('wallet.wallet')</span>
                        </div>
                        <div class="text-sm  text-gray-500 dark:text-gray-400">
                            @if($isAuthenticated && $user->has_wallet())
                                @if(in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', __('user.toman_currency')]))
                                    {{ number_format($user->wallet->balance) }}
                                @else
                                    {{ $user->wallet->balance + $user->wallet->gift_balance }}
                                @endif
                            @else
                                <svg class="size-6 text-gray-400 dark:text-gray-500" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 3L21 21" stroke="CurrentColor" stroke-width="1.8"
                                          stroke-linecap="round"></path>
                                    <path
                                        d="M10.58 10.58C10.21 10.95 10 11.46 10 12C10 13.1 10.9 14 12 14C12.54 14 13.05 13.79 13.42 13.42"
                                        stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                    <path
                                        d="M9.36 5.37C10.19 5.12 11.08 5 12 5C16.5 5 20.27 7.94 21.54 12C21.26 12.88 20.85 13.7 20.34 14.43M6.1 6.1C4.42 7.2 3.1 8.91 2.46 12C3.73 16.06 7.5 19 12 19C13.91 19 15.67 18.47 17.19 17.57"
                                        stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                </svg>
                            @endif
                        </div>
                    </div>
                    <div class="hidden md:flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 me-3" viewBox="-0.5 0 25 25"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <path
                                    d="M18 3.91992H6C3.79086 3.91992 2 5.71078 2 7.91992V17.9199C2 20.1291 3.79086 21.9199 6 21.9199H18C20.2091 21.9199 22 20.1291 22 17.9199V7.91992C22 5.71078 20.2091 3.91992 18 3.91992Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M2 9.96997H5.37006C6.16571 9.96997 6.92872 10.286 7.49133 10.8486C8.05394 11.4112 8.37006 12.1743 8.37006 12.97C8.37006 13.7656 8.05394 14.5287 7.49133 15.0913C6.92872 15.6539 6.16571 15.97 5.37006 15.97H2"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span class="text-sm  text-gray-700 dark:text-gray-300">@lang('wallet.wallet')</span>
                        </div>
                        <span
                            class="px-2 py-1 text-xs text-orange-600 bg-orange-100 rounded-full dark:bg-orange-900 dark:text-orange-400">@lang('user.wallet_management')</span>
                    </div>
                    <div class="hidden md:block text-lg font-semibold text-gray-800 dark:text-white">
                        @if($isAuthenticated && $user->has_wallet())
                            @if(in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', __('user.toman_currency')]))
                                {{ number_format($user->wallet->balance) }}
                            @else
                                {{ $user->wallet->balance + $user->wallet->gift_balance }}
                            @endif
                            <span
                                class="text-sm text-gray-500 dark:text-gray-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                        @else
                            {{ $isAuthenticated ? __('user.no_balance') : __('ui.login') }}
                        @endif
                    </div>
                </a>
            @endif

            <!-- Withdrawable Balance Card -->
            @if($isDigitalFileSeller)
                <div class="hidden md:block p-4 bg-white rounded-2xl dark:bg-slate-900">
                    <div class="hidden md:hidden flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="size-6 text-gray-500 dark:text-gray-400 flex-shrink-0" viewBox="0 0 24 24"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <path
                                    d="M12 14.5C13.3807 14.5 14.5 13.3807 14.5 12C14.5 10.6193 13.3807 9.5 12 9.5C10.6193 9.5 9.5 10.6193 9.5 12C9.5 13.3807 10.6193 14.5 12 14.5Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M18.5 9.5V14.5" stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span
                                class="text-sm  text-gray-700 dark:text-gray-300 truncate">@lang('wallet.withdrawable_balance')</span>
                        </div>
                        <div class="text-sm  text-gray-500 dark:text-gray-400">
                            @if($isAuthenticated)
                                {{ number_format($incomes) }}
                            @else
                                <svg class="size-6 text-gray-400 dark:text-gray-500" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 3L21 21" stroke="CurrentColor" stroke-width="1.8"
                                          stroke-linecap="round"></path>
                                    <path
                                        d="M10.58 10.58C10.21 10.95 10 11.46 10 12C10 13.1 10.9 14 12 14C12.54 14 13.05 13.79 13.42 13.42"
                                        stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                    <path
                                        d="M9.36 5.37C10.19 5.12 11.08 5 12 5C16.5 5 20.27 7.94 21.54 12C21.26 12.88 20.85 13.7 20.34 14.43M6.1 6.1C4.42 7.2 3.1 8.91 2.46 12C3.73 16.06 7.5 19 12 19C13.91 19 15.67 18.47 17.19 17.57"
                                        stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                </svg>
                            @endif
                        </div>
                    </div>
                    <div class="hidden md:flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 me-3" viewBox="-0.5 0 25 25"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 10.9199V2.91992" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                                <path d="M14.8008 6.11992L18.0008 2.91992L21.2008 6.11992" stroke="CurrentColor"
                                      stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path
                                    d="M10.58 3.96997H6C4.93913 3.96997 3.92178 4.39146 3.17163 5.1416C2.42149 5.89175 2 6.9091 2 7.96997V17.97C2 19.0308 2.42149 20.0482 3.17163 20.7983C3.92178 21.5485 4.93913 21.97 6 21.97H18C19.0609 21.97 20.0783 21.5485 20.8284 20.7983C21.5786 20.0482 22 19.0308 22 17.97V13.8999"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M2 9.96997H5.37006C6.16571 9.96997 6.92872 10.286 7.49133 10.8486C8.05394 11.4112 8.37006 12.1743 8.37006 12.97C8.37006 13.7656 8.05394 14.5287 7.49133 15.0913C6.92872 15.6539 6.16571 15.97 5.37006 15.97H2"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span
                                class="text-sm  text-gray-700 dark:text-gray-300">@lang('wallet.withdrawable_balance')</span>
                        </div>
                        <a href="{{ $isAuthenticated ? route('wallet_withdrawal') : route('login') }}" wire:navigate
                           class="px-2 py-1 text-xs text-orange-600 transition-colors bg-orange-100 rounded-full dark:bg-orange-900 dark:text-orange-400">@lang('user.withdraw')</a>
                    </div>
                    <div class="hidden md:block text-lg font-semibold text-gray-800 dark:text-white">
                        {{ number_format($incomes) }}
                        <span
                            class="text-sm text-gray-500 dark:text-gray-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>
            @endif

            <!-- Discount Power Card -->
            @if(\App\Helpers\Configs::get('CustomModuleJonobGardi_module' , 0))
                <a href="{{ route('discount_power_top_up') }}" wire:navigate
                   class="p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-orange-500 me-3" fill="CurrentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M12,10h7L8,22l3-9H5L13,2Z"></path>
                            </svg>
                            <span
                                class="text-sm  text-gray-700 dark:text-gray-300">@lang('user.discount_power')</span>
                        </div>
                        <span
                            class="px-2 py-1 text-xs text-orange-600 bg-orange-100 rounded-full dark:bg-orange-900 dark:text-orange-400">@lang('user.increase')</span>
                    </div>
                    <div class="text-lg font-semibold text-gray-800 dark:text-white">
                        {{ number_format($isAuthenticated ? \App\Http\Controllers\Settings\WalletController::getGiftBalance($user) : 0) }}
                        <span
                            class="text-sm text-gray-500 dark:text-gray-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </a>
            @endif

            @php
                $showInviteCard = \App\Helpers\Configs::get('allow_invite', 0);
                $showRewardsCard = $isAuthenticated && \App\Helpers\Configs::get('Rewards_module');
                $invitedUsersCount = $showInviteCard && $isAuthenticated
                    ? \Illuminate\Support\Facades\DB::table('users_extra_data')->where('referer', $user->id)->count()
                    : 0;
                $userRewards = $showRewardsCard ? ($user->rewards ?? 0) : 0;
                $showInviteRewardsCard = $showInviteCard || $showRewardsCard;
            @endphp

            @if($showInviteRewardsCard)
                <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                    <div class="divide-y divide-gray-100 dark:divide-slate-800">
                        @if($showInviteCard)
                            <a href="{{ $isAuthenticated ? route('invite_friends') : route('login') }}" wire:navigate
                               class="flex items-center justify-between gap-3 p-4 text-sm  text-gray-700 dark:text-gray-300">
                                            <span class="flex items-center gap-2 min-w-0">
                                                <svg class="size-5 text-orange-500 flex-shrink-0" viewBox="0 0 24 24"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M7.25 6C7.25 3.37665 9.37665 1.25 12 1.25C14.6234 1.25 16.75 3.37665 16.75 6C16.75 8.62335 14.6234 10.75 12 10.75C9.37665 10.75 7.25 8.62335 7.25 6ZM12 2.75C10.2051 2.75 8.75 4.20507 8.75 6C8.75 7.79493 10.2051 9.25 12 9.25C13.7949 9.25 15.25 7.79493 15.25 6C15.25 4.20507 13.7949 2.75 12 2.75Z"
                                                          fill="CurrentColor"></path>
                                                    <path
                                                        d="M17.75 16.6667C17.75 16.2524 17.4142 15.9167 17 15.9167C16.5858 15.9167 16.25 16.2524 16.25 16.6667V17.25H15.6665C15.2523 17.25 14.9165 17.5858 14.9165 18C14.9165 18.4142 15.2523 18.75 15.6665 18.75H16.25V19.3333C16.25 19.7475 16.5858 20.0833 17 20.0833C17.4142 20.0833 17.75 19.7475 17.75 19.3333V18.75H18.3332C18.7474 18.75 19.0832 18.4142 19.0832 18C19.0832 17.5858 18.7474 17.25 18.3332 17.25H17.75V16.6667Z"
                                                        fill="CurrentColor"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M16.8117 13.2537C16.8742 13.2512 16.937 13.25 17 13.25C19.6234 13.25 21.75 15.3766 21.75 18C21.75 20.6234 19.6234 22.75 17 22.75C15.8204 22.75 14.7413 22.32 13.9107 21.6083C13.2991 21.7009 12.6587 21.75 12 21.75C9.96067 21.75 8.07752 21.2792 6.67815 20.4796C5.3 19.6921 4.25 18.4899 4.25 17C4.25 15.5101 5.3 14.3079 6.67815 13.5204C8.07752 12.7208 9.96067 12.25 12 12.25C13.8045 12.25 15.4825 12.6184 16.8117 13.2537ZM17 14.75C15.2051 14.75 13.75 16.2051 13.75 18C13.75 19.7949 15.2051 21.25 17 21.25C18.7949 21.25 20.25 19.7949 20.25 18C20.25 16.2051 18.7949 14.75 17 14.75ZM12.8009 20.2224C12.4492 19.5593 12.25 18.8029 12.25 18C12.25 16.3289 13.113 14.8593 14.4176 14.0127C13.6767 13.8444 12.8611 13.75 12 13.75C10.1733 13.75 8.55649 14.1747 7.42236 14.8228C6.26701 15.483 5.75 16.2807 5.75 17C5.75 17.7193 6.26701 18.517 7.42236 19.1772C8.55649 19.8253 10.1733 20.25 12 20.25C12.2715 20.25 12.5388 20.2406 12.8009 20.2224Z"
                                                          fill="CurrentColor"></path>
                                                </svg>
                                                <span class="truncate">@lang('user.invited_users')</span>
                                            </span>
                                <span class="text-xs font-semibold text-orange-600 dark:text-orange-400">
                                                {{ number_format($invitedUsersCount) }} @lang('user.person')
                                            </span>
                            </a>
                        @endif

                        @if($showRewardsCard)
                            <a href="{{ route('rewards') }}" wire:navigate
                               class="flex items-center justify-between gap-3 p-4 text-sm  text-gray-700 dark:text-gray-300">
                                            <span class="flex items-center gap-2 min-w-0">
                                                <svg class="size-5 text-yellow-500 dark:text-yellow-400 flex-shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M18.4834 16.7674C17.8471 16.9195 17.1829 17 16.5 17C11.8056 17 8 13.1944 8 8.50001C8 8.01653 8.04036 7.54249 8.11791 7.08105C8.08172 7.11586 8.04432 7.14792 8.00494 7.17781C7.72433 7.39083 7.37485 7.46991 6.67589 7.62806L6.03954 7.77204C3.57986 8.32856 2.35002 8.60682 2.05742 9.54774C1.76482 10.4887 2.60325 11.4691 4.2801 13.4299L4.71392 13.9372C5.19042 14.4944 5.42868 14.773 5.53586 15.1177C5.64305 15.4624 5.60703 15.8341 5.53498 16.5776L5.4694 17.2544C5.21588 19.8706 5.08912 21.1787 5.85515 21.7602C6.62117 22.3417 7.77267 21.8116 10.0757 20.7512L10.6715 20.4768C11.3259 20.1755 11.6531 20.0249 12 20.0249C12.3469 20.0249 12.6741 20.1755 13.3285 20.4768L13.9243 20.7512C16.2273 21.8116 17.3788 22.3417 18.1449 21.7602C18.9109 21.1787 18.7841 19.8706 18.5306 17.2544L18.4834 16.7674Z"
                                                            fill="currentColor"></path>
                                                        <path opacity="0.5"
                                                              d="M9.15302 5.40838L8.82532 5.99623C8.46538 6.64194 8.28541 6.96479 8.0048 7.17781C8.04418 7.14791 8.08158 7.11586 8.11777 7.08105C8.04022 7.54249 7.99986 8.01653 7.99986 8.50001C7.99986 13.1944 11.8054 17 16.4999 17C17.1828 17 17.8469 16.9195 18.4833 16.7674L18.4649 16.5776C18.3928 15.8341 18.3568 15.4624 18.464 15.1177C18.5712 14.773 18.8094 14.4944 19.2859 13.9372L19.7198 13.4299C21.3966 11.4691 22.235 10.4886 21.9424 9.54773C21.6498 8.60682 20.42 8.32856 17.9603 7.77203L17.324 7.62805C16.625 7.4699 16.2755 7.39083 15.9949 7.17781C15.7143 6.96479 15.5343 6.64194 15.1744 5.99624L14.8467 5.40837C13.58 3.13612 12.9467 2 11.9999 2C11.053 2 10.4197 3.13613 9.15302 5.40838Z"
                                                              fill="currentColor"></path>
                                                    </g>
                                                </svg>
                                                <span class="truncate">@lang('ui.your_score')</span>
                                            </span>
                                <span class="text-xs font-semibold text-yellow-600 dark:text-yellow-400">
                                                {{ number_format($userRewards) }}
                                            </span>
                            </a>
                        @endif
                    </div>
                </div>

                @if($showInviteCard)
                    <a href="{{ $isAuthenticated ? route('invite_friends') : route('login') }}" wire:navigate
                       class="hidden md:block p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <svg class="size-6 text-orange-500 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M7.25 6C7.25 3.37665 9.37665 1.25 12 1.25C14.6234 1.25 16.75 3.37665 16.75 6C16.75 8.62335 14.6234 10.75 12 10.75C9.37665 10.75 7.25 8.62335 7.25 6ZM12 2.75C10.2051 2.75 8.75 4.20507 8.75 6C8.75 7.79493 10.2051 9.25 12 9.25C13.7949 9.25 15.25 7.79493 15.25 6C15.25 4.20507 13.7949 2.75 12 2.75Z"
                                          fill="CurrentColor"></path>
                                    <path
                                        d="M17.75 16.6667C17.75 16.2524 17.4142 15.9167 17 15.9167C16.5858 15.9167 16.25 16.2524 16.25 16.6667V17.25H15.6665C15.2523 17.25 14.9165 17.5858 14.9165 18C14.9165 18.4142 15.2523 18.75 15.6665 18.75H16.25V19.3333C16.25 19.7475 16.5858 20.0833 17 20.0833C17.4142 20.0833 17.75 19.7475 17.75 19.3333V18.75H18.3332C18.7474 18.75 19.0832 18.4142 19.0832 18C19.0832 17.5858 18.7474 17.25 18.3332 17.25H17.75V16.6667Z"
                                        fill="CurrentColor"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M16.8117 13.2537C16.8742 13.2512 16.937 13.25 17 13.25C19.6234 13.25 21.75 15.3766 21.75 18C21.75 20.6234 19.6234 22.75 17 22.75C15.8204 22.75 14.7413 22.32 13.9107 21.6083C13.2991 21.7009 12.6587 21.75 12 21.75C9.96067 21.75 8.07752 21.2792 6.67815 20.4796C5.3 19.6921 4.25 18.4899 4.25 17C4.25 15.5101 5.3 14.3079 6.67815 13.5204C8.07752 12.7208 9.96067 12.25 12 12.25C13.8045 12.25 15.4825 12.6184 16.8117 13.2537ZM17 14.75C15.2051 14.75 13.75 16.2051 13.75 18C13.75 19.7949 15.2051 21.25 17 21.25C18.7949 21.25 20.25 19.7949 20.25 18C20.25 16.2051 18.7949 14.75 17 14.75ZM12.8009 20.2224C12.4492 19.5593 12.25 18.8029 12.25 18C12.25 16.3289 13.113 14.8593 14.4176 14.0127C13.6767 13.8444 12.8611 13.75 12 13.75C10.1733 13.75 8.55649 14.1747 7.42236 14.8228C6.26701 15.483 5.75 16.2807 5.75 17C5.75 17.7193 6.26701 18.517 7.42236 19.1772C8.55649 19.8253 10.1733 20.25 12 20.25C12.2715 20.25 12.5388 20.2406 12.8009 20.2224Z"
                                          fill="CurrentColor"></path>
                                </svg>
                                <div class="min-w-0">
                                    <div class="text-sm  text-gray-700 dark:text-gray-300">
                                        @lang('user.invited_users')
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        لینک دعوت شما در دسترس است
                                    </div>
                                </div>
                            </div>
                            <div class="text-xs font-semibold text-orange-600 dark:text-orange-400">
                                {{ number_format($invitedUsersCount) }} @lang('user.person')
                            </div>
                        </div>
                    </a>
                @endif
            @endif

            @if(\App\Helpers\Configs::get('allow_secure_payment' , 0))
                <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                    <div class="rounded-2xl divide-y divide-gray-100 dark:divide-slate-800">
                        <a href="{{ route('my_secure_payments') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-6" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg"
                                             stroke="CurrentColor">
                                            <path opacity="1"
                                                  d="M12.1605 10.87C12.0605 10.86 11.9405 10.86 11.8305 10.87C9.45055 10.79 7.56055 8.84 7.56055 6.44C7.56055 3.99 9.54055 2 12.0005 2C14.4505 2 16.4405 3.99 16.4405 6.44C16.4305 8.84 14.5405 10.79 12.1605 10.87Z"
                                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M7.1607 14.56C4.7407 16.18 4.7407 18.82 7.1607 20.43C9.9107 22.27 14.4207 22.27 17.1707 20.43C19.5907 18.81 19.5907 16.17 17.1707 14.56C14.4307 12.73 9.9207 12.73 7.1607 14.56Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                        @lang('ui.my_payment_requests')
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('secure_payments_to_me') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-6" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
                                             fill="CurrentColor" stroke="CurrentColor">
                                            <path fill="CurrentColor"
                                                  d="M864 409.6a192 192 0 0 1-37.888 349.44A256.064 256.064 0 0 1 576 960h-96a32 32 0 1 1 0-64h96a192.064 192.064 0 0 0 181.12-128H736a32 32 0 0 1-32-32V416a32 32 0 0 1 32-32h32c10.368 0 20.544.832 30.528 2.432a288 288 0 0 0-573.056 0A193.235 193.235 0 0 1 256 384h32a32 32 0 0 1 32 32v320a32 32 0 0 1-32 32h-32a192 192 0 0 1-96-358.4 352 352 0 0 1 704 0zM256 448a128 128 0 1 0 0 256V448zm640 128a128 128 0 0 0-128-128v256a128 128 0 0 0 128-128z"></path>
                                        </svg>
                                        @lang('ui.requests_to_me')
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif

            @if(!\App\Helpers\Tools::isMobile())
                <a href="{{ route('bookmarks') }}" wire:navigate.hover
                   class="p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900 flex items-center justify-between text-sm  text-gray-700 dark:text-gray-300 md:hidden">
                            <span class="flex items-center gap-2">
                                <svg class="inline-block size-6" viewBox=" 0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M9 5.25C8.58579 5.25 8.25 5.58579 8.25 6C8.25 6.41421 8.58579 6.75 9 6.75H15C15.4142 6.75 15.75 6.41421 15.75 6C15.75 5.58579 15.4142 5.25 15 5.25H9Z"
                                        fill="CurrentColor"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M11.9425 1.25C9.86994 1.24999 8.23716 1.24997 6.96128 1.42337C5.65122 1.60141 4.60609 1.97468 3.78484 2.80484C2.96469 3.63387 2.59692 4.68702 2.4213 6.00741C2.24998 7.29551 2.24999 8.94462 2.25 11.0411V16.139C2.24999 17.6466 2.24998 18.8402 2.34601 19.7388C2.44091 20.6269 2.64447 21.428 3.22584 21.9638C3.69226 22.3937 4.28211 22.6646 4.91165 22.7367C5.69912 22.8268 6.43439 22.4508 7.15868 21.9377C7.89163 21.4185 8.78075 20.6321 9.90254 19.6399L9.93905 19.6076C10.4591 19.1476 10.8112 18.8372 11.105 18.6224C11.3889 18.4148 11.5623 18.3397 11.7084 18.3103C11.9009 18.2715 12.0991 18.2715 12.2916 18.3103C12.4377 18.3397 12.6111 18.4148 12.895 18.6224C13.1888 18.8372 13.5409 19.1476 14.061 19.6076L14.0975 19.64C15.2193 20.6321 16.1084 21.4186 16.8413 21.9377C17.5656 22.4508 18.3009 22.8268 19.0883 22.7367C19.7179 22.6646 20.3077 22.3937 20.7742 21.9638C21.3555 21.428 21.5591 20.6269 21.654 19.7388C21.75 18.8402 21.75 17.6466 21.75 16.139V11.041C21.75 8.94462 21.75 7.2955 21.5787 6.00741C21.4031 4.68702 21.0353 3.63387 20.2152 2.80484C19.3939 1.97468 18.3488 1.60141 17.0387 1.42337C15.7628 1.24997 14.1301 1.24999 12.0575 1.25H11.9425ZM4.8512 3.85977C5.34797 3.35762 6.02251 3.06474 7.16328 2.90971C8.32645 2.75163 9.85725 2.75 12 2.75C14.1427 2.75 15.6736 2.75163 16.8367 2.90971C17.9775 3.06474 18.652 3.35762 19.1488 3.85977C19.6467 4.36303 19.9379 5.04819 20.0918 6.20518C20.2484 7.38292 20.25 8.93223 20.25 11.0975V16.0909C20.25 17.6572 20.249 18.7702 20.1625 19.5794C20.0739 20.4088 19.9104 20.72 19.7576 20.8608C19.5238 21.0763 19.2298 21.2107 18.9178 21.2464C18.7182 21.2692 18.3835 21.192 17.7083 20.7137C17.0497 20.2472 16.2211 19.5157 15.0547 18.484L15.0286 18.4609C14.5413 18.0299 14.1372 17.6725 13.7804 17.4116C13.4074 17.1388 13.0312 16.9292 12.5878 16.8398C12.1998 16.7617 11.8002 16.7617 11.4122 16.8398C10.9688 16.9292 10.5926 17.1388 10.2196 17.4116C9.86283 17.6725 9.45871 18.0299 8.97146 18.4609L8.94527 18.484C7.77887 19.5157 6.95026 20.2472 6.29165 20.7137C5.61646 21.192 5.28182 21.2692 5.08218 21.2464C4.77019 21.2107 4.47617 21.0763 4.24237 20.8608C4.08963 20.72 3.92614 20.4088 3.83752 19.5794C3.75104 18.7702 3.75 17.6572 3.75 16.0909V11.0975C3.75 8.93223 3.75156 7.38292 3.90821 6.20518C4.06209 5.04819 4.35333 4.36303 4.8512 3.85977Z"
                                          fill="CurrentColor"></path>
                                </g>
                            </svg>
                                @lang('messages.bookmarks_and_notes')
                            </span>
                    <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </a>
            @endif

            @if($isAuthenticated && $isDigitalFileSeller)
                <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                    <div class="rounded-2xl divide-y divide-gray-100 dark:divide-slate-800">
                        <a href="{{ route('ads.index') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg"
                                             stroke="CurrentColor">
                                            <path opacity="1"
                                                  d="M12.1605 10.87C12.0605 10.86 11.9405 10.86 11.8305 10.87C9.45055 10.79 7.56055 8.84 7.56055 6.44C7.56055 3.99 9.54055 2 12.0005 2C14.4505 2 16.4405 3.99 16.4405 6.44C16.4305 8.84 14.5405 10.79 12.1605 10.87Z"
                                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M7.1607 14.56C4.7407 16.18 4.7407 18.82 7.1607 20.43C9.9107 22.27 14.4207 22.27 17.1707 20.43C19.5907 18.81 19.5907 16.17 17.1707 14.56C14.4307 12.73 9.9207 12.73 7.1607 14.56Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                        @lang('ads.my_ads')
                                    </span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $userAdsCount }}</span>
                        </a>
                        <a href="{{ route('ads.index' , ['default_tab' => 'published']) }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" fill="CurrentColor" viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                  d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M12,4 C7.581722,4 4,7.581722 4,12 C4,16.418278 7.581722,20 12,20 C16.418278,20 20,16.418278 20,12 C20,7.581722 16.418278,4 12,4 Z M15.2928932,8.29289322 L10,13.5857864 L8.70710678,12.2928932 C8.31658249,11.9023689 7.68341751,11.9023689 7.29289322,12.2928932 C6.90236893,12.6834175 6.90236893,13.3165825 7.29289322,13.7071068 L9.29289322,15.7071068 C9.68341751,16.0976311 10.3165825,16.0976311 10.7071068,15.7071068 L16.7071068,9.70710678 C17.0976311,9.31658249 17.0976311,8.68341751 16.7071068,8.29289322 C16.3165825,7.90236893 15.6834175,7.90236893 15.2928932,8.29289322 Z"></path>
                                        </svg>
                                        @lang('ui.published')
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('ads.index') }}?default_tab=awaiting" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 7V12L9.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                                stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                        @lang('ui.awaiting_review')
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('ads.index' , ['default_tab' => 'rejected']) }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" fill="CurrentColor" viewBox="0 0 64 64"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.266,7.951c13.246,0 24,10.754 24,24c0,13.246 -10.754,24 -24,24c-13.246,0 -24,-10.754 -24,-24c0,-13.246 10.754,-24 24,-24Zm-15.616,11.465c-2.759,3.433 -4.411,7.792 -4.411,12.535c0,11.053 8.974,20.027 20.027,20.027c4.743,0 9.102,-1.652 12.534,-4.411l-28.15,-28.151Zm31.048,25.295c2.87,-3.466 4.596,-7.913 4.596,-12.76c0,-11.054 -8.974,-20.028 -20.028,-20.028c-4.847,0 -9.294,1.726 -12.76,4.596l28.192,28.192Z"></path>
                                        </svg>
                                        @lang('ui.rejected')
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('my_archived_ads') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg"
                                             stroke="CurrentColor">
                                            <path
                                                d="M15.5777 3.38197L17.5777 4.43152C19.7294 5.56066 20.8052 6.12523 21.4026 7.13974C22 8.15425 22 9.41667 22 11.9415V12.0585C22 14.5833 22 15.8458 21.4026 16.8603C20.8052 17.8748 19.7294 18.4393 17.5777 19.5685L15.5777 20.618C13.8221 21.5393 12.9443 22 12 22C11.0557 22 10.1779 21.5393 8.42229 20.618L6.42229 19.5685C4.27063 18.4393 3.19479 17.8748 2.5974 16.8603C2 15.8458 2 14.5833 2 12.0585V11.9415C2 9.41667 2 8.15425 2.5974 7.13974C3.19479 6.12523 4.27063 5.56066 6.42229 4.43152L8.42229 3.38197C10.1779 2.46066 11.0557 2 12 2C12.9443 2 13.8221 2.46066 15.5777 3.38197Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                            <path
                                                d="M21 7.5L17 9.5M12 12L3 7.5M12 12V21.5M12 12C12 12 14.7426 10.6287 16.5 9.75C16.6953 9.65237 17 9.5 17 9.5M17 9.5V13M17 9.5L7.5 4.5"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        </svg>
                                        @lang('ui.archived_deleted')
                                    </span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $deletedAdsCount }}</span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif

            @if(\App\Helpers\Configs::get('allowSubscriptions' , 0))
                <a href="{{ route('dashboard.pricing') }}" wire:navigate.hover
                   class="p-4 transition-shadow bg-white rounded-2xl dark:bg-slate-900 flex items-center justify-between text-sm  text-gray-700 dark:text-gray-300 md:hidden">
                            <span class="flex items-center gap-2">
                                <svg class="inline-block size-6" viewBox="0 0 24 24"
                                     fill="none"
                                     xmlns="http://www.w3.org/2000/svg"
                                     stroke="CurrentColor">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path opacity="0"
                                              d="M4.8057 5.70615C5.39093 4.87011 5.68354 4.45209 6.11769 4.22604C6.55184 4 7.0621 4 8.08262 4H12H15.9174C16.9379 4 17.4482 4 17.8823 4.22604C18.3165 4.45209 18.6091 4.87011 19.1943 5.70615L19.7915 6.55926C20.6145 7.73493 21.0259 8.32277 21.0064 8.98546C20.9869 9.64815 20.5415 10.2107 19.6507 11.3359L14.375 18C13.6417 18.9263 13.275 19.3895 12.8472 19.5895C12.3103 19.8406 11.6897 19.8406 11.1528 19.5895C10.725 19.3895 10.3583 18.9263 9.625 18L4.34927 11.3359C3.4585 10.2107 3.01312 9.64815 2.99359 8.98546C2.97407 8.32277 3.38555 7.73493 4.20852 6.55926L4.8057 5.70615Z"
                                              fill="CurrentColor"></path>
                                        <path
                                            d="M6.08591 6.26086L11.1786 19.6404C11.3854 20.1837 12.1546 20.1837 12.3614 19.6404L17.4541 6.26086"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M2.5 9.09729H21.04"
                                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        <path
                                            d="M4.8057 5.70615C5.39093 4.87011 5.68354 4.45209 6.11769 4.22604C6.55184 4 7.0621 4 8.08262 4H15.9174C16.9379 4 17.4482 4 17.8823 4.22604C18.3165 4.45209 18.6091 4.87011 19.1943 5.70615L19.7915 6.55926C20.6145 7.73493 21.0259 8.32277 21.0064 8.98546C20.9869 9.64815 20.5415 10.2107 19.6507 11.3359L14.375 18C13.6417 18.9263 13.275 19.3895 12.8472 19.5895C12.3103 19.8406 11.6897 19.8406 11.1528 19.5895C10.725 19.3895 10.3583 18.9263 9.625 18L4.34927 11.3359C3.4585 10.2107 3.01312 9.64815 2.99359 8.98546C2.97407 8.32277 3.38555 7.73493 4.20852 6.55926L4.8057 5.70615Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                    </g>
                                </svg>
                                @lang('ui.subscription')
                            </span>
                    <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </a>
            @endif

            <!-- Mobile Wallet Group -->
            <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                <div class="rounded-2xl divide-y divide-gray-100 dark:divide-slate-800">
                    <a href="{{ $isAuthenticated ? route('wallet') : route('login') }}" wire:navigate
                       class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                        <div class="flex items-center gap-2">
                            <svg class="size-6 text-gray-500 dark:text-gray-400" viewBox="-0.5 0 25 25" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <path
                                    d="M18 3.91992H6C3.79086 3.91992 2 5.71078 2 7.91992V17.9199C2 20.1291 3.79086 21.9199 6 21.9199H18C20.2091 21.9199 22 20.1291 22 17.9199V7.91992C22 5.71078 20.2091 3.91992 18 3.91992Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M2 9.96997H5.37006C6.16571 9.96997 6.92872 10.286 7.49133 10.8486C8.05394 11.4112 8.37006 12.1743 8.37006 12.97C8.37006 13.7656 8.05394 14.5287 7.49133 15.0913C6.92872 15.6539 6.16571 15.97 5.37006 15.97H2"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span>@lang('wallet.wallet')</span>
                        </div>
                        @if($isAuthenticated && $user->has_wallet())
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                        @if(in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', __('user.toman_currency')]))
                                    {{ number_format($user->wallet->balance) }}
                                @else
                                    {{ $user->wallet->balance + $user->wallet->gift_balance }}
                                @endif
                                    </span>
                        @else
                            <svg class="size-6 text-gray-400 dark:text-gray-500" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 3L21 21" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"></path>
                                <path
                                    d="M10.58 10.58C10.21 10.95 10 11.46 10 12C10 13.1 10.9 14 12 14C12.54 14 13.05 13.79 13.42 13.42"
                                    stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                <path
                                    d="M9.36 5.37C10.19 5.12 11.08 5 12 5C16.5 5 20.27 7.94 21.54 12C21.26 12.88 20.85 13.7 20.34 14.43M6.1 6.1C4.42 7.2 3.1 8.91 2.46 12C3.73 16.06 7.5 19 12 19C13.91 19 15.67 18.47 17.19 17.57"
                                    stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                            </svg>
                        @endif
                    </a>
                    @if($isDigitalFileSeller)
                        <a href="{{ $isAuthenticated ? route('wallet_withdrawal') : route('login') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                            <div class="flex items-center gap-2">
                                <svg class="size-6 text-gray-500 dark:text-gray-400" viewBox="-0.5 0 25 25" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 10.9199V2.91992" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M14.8008 6.11992L18.0008 2.91992L21.2008 6.11992" stroke="CurrentColor"
                                          stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path
                                        d="M10.58 3.96997H6C4.93913 3.96997 3.92178 4.39146 3.17163 5.1416C2.42149 5.89175 2 6.9091 2 7.96997V17.97C2 19.0308 2.42149 20.0482 3.17163 20.7983C3.92178 21.5485 4.93913 21.97 6 21.97H18C19.0609 21.97 20.0783 21.5485 20.8284 20.7983C21.5786 20.0482 22 19.0308 22 17.97V13.8999"
                                        stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path
                                        d="M2 9.96997H5.37006C6.16571 9.96997 6.92872 10.286 7.49133 10.8486C8.05394 11.4112 8.37006 12.1743 8.37006 12.97C8.37006 13.7656 8.05394 14.5287 7.49133 15.0913C6.92872 15.6539 6.16571 15.97 5.37006 15.97H2"
                                        stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                                <span>@lang('wallet.withdrawable_balance')</span>
                            </div>
                            @if($isAuthenticated)
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($incomes) }}</span>
                            @else
                                <svg class="size-6 text-gray-400 dark:text-gray-500" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 3L21 21" stroke="CurrentColor" stroke-width="1.8"
                                          stroke-linecap="round"></path>
                                    <path
                                        d="M10.58 10.58C10.21 10.95 10 11.46 10 12C10 13.1 10.9 14 12 14C12.54 14 13.05 13.79 13.42 13.42"
                                        stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                    <path
                                        d="M9.36 5.37C10.19 5.12 11.08 5 12 5C16.5 5 20.27 7.94 21.54 12C21.26 12.88 20.85 13.7 20.34 14.43M6.1 6.1C4.42 7.2 3.1 8.91 2.46 12C3.73 16.06 7.5 19 12 19C13.91 19 15.67 18.47 17.19 17.57"
                                        stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                </svg>
                            @endif
                        </a>
                    @endif
                    <a href="{{ $isAuthenticated ? route('wallet_top_up') : route('login') }}" wire:navigate
                       class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                        <div class="flex items-center gap-2">
                            <svg class="size-6 text-gray-500 dark:text-gray-400" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <path d="M14.2617 15.4385H9.26172" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M11.7617 12.998V17.998" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path
                                    d="M12.66 2.51814L12.63 2.58814L9.72996 9.31814H6.87996C6.19996 9.31814 5.54996 9.45814 4.95996 9.70814L6.70996 5.52814L6.74996 5.42814L6.81996 5.26814C6.83996 5.20814 6.85996 5.14814 6.88996 5.09814C8.19996 2.06814 9.67996 1.37814 12.66 2.51814Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M18.05 9.51807C17.6 9.37807 17.12 9.31807 16.64 9.31807H9.72998L12.63 2.58807L12.66 2.51807C12.81 2.56807 12.95 2.63807 13.1 2.69807L15.31 3.62807C16.54 4.13807 17.4 4.66807 17.92 5.30807C18.02 5.42807 18.1 5.53807 18.17 5.66807C18.26 5.80807 18.33 5.94807 18.37 6.09807C18.41 6.18807 18.44 6.27807 18.46 6.35807C18.73 7.19807 18.57 8.22807 18.05 9.51807Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M21.5217 14.1984V16.1484C21.5217 16.3484 21.5117 16.5484 21.5017 16.7484C21.3117 20.2384 19.3617 21.9984 15.6617 21.9984H7.86172C7.62172 21.9984 7.38172 21.9784 7.15172 21.9484C3.97172 21.7384 2.27172 20.0384 2.06172 16.8584C2.03172 16.6284 2.01172 16.3884 2.01172 16.1484V14.1984C2.01172 12.1884 3.23172 10.4584 4.97172 9.70836C5.57172 9.45836 6.21172 9.31836 6.89172 9.31836H16.6517C17.1417 9.31836 17.6217 9.38836 18.0617 9.51836C20.0517 10.1284 21.5217 11.9884 21.5217 14.1984Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M6.71 5.52808L4.96 9.70808C3.22 10.4581 2 12.1881 2 14.1981V11.2681C2 8.42808 4.02 6.05808 6.71 5.52808Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M21.5186 11.2677V14.1977C21.5186 11.9977 20.0586 10.1277 18.0586 9.52766C18.5786 8.22766 18.7286 7.20766 18.4786 6.35766C18.4586 6.26766 18.4286 6.17766 18.3886 6.09766C20.2486 7.05766 21.5186 9.02766 21.5186 11.2677Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span>@lang('wallet.wallet_top_up')</span>
                        </div>
                        <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                        </svg>
                    </a>
                </div>
            </div>

            @if(\App\Helpers\Configs::get('Tickets_module' , 0))
                <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                    <div class="rounded-2xl divide-y divide-gray-100 dark:divide-slate-800">
                        <a href="{{ route('tickets.index') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg"
                                             stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"/>
                                            </g>
                                        </svg>
                                        {{ __('tickets.my_tickets') }}
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('tickets.create') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                    <span class="flex items-center gap-2">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg"
                                             stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path d="M12 4v16m8-8H4" stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                        </svg>
                                        تیکت جدید
                                    </span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif

            @if(\App\Helpers\Configs::get('sidebar_links', 0) != 0)
                <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                    <div class="rounded-2xl divide-y divide-gray-100 dark:divide-slate-800">
                        @foreach(json_decode(\App\Helpers\Configs::get('sidebar_links') , true) as $link)
                            @php
                                $rel = $link['rel'] ?? null;
                                $rel = is_string($rel) ? trim($rel) : $rel;
                                $relCheck = is_string($rel) ? strtolower($rel) : $rel;
                            @endphp
                            <a href="{{ $link['link'] }}"
                               @if(!empty($rel) && $relCheck !== 'follow') rel="{{ $rel }}" @endif
                               target="{{ $link['target'] ?? '_self' }}"
                               class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                                            <span class="flex items-center gap-2">
                                                @if(!empty($link['icon']))
                                                    {!! str_replace('sidebar_custom_link', 'size-6 text-gray-500 dark:text-gray-400', $link['icon']) !!}
                                                @else
                                                    <svg class="size-6 text-gray-500 dark:text-gray-400"
                                                         viewBox="0 0 24 24"
                                                         fill="none" xmlns="http://www.w3.org/2000/svg"
                                                         stroke="CurrentColor">
                                                        <path
                                                            d="M12.7917 15.7991L14.2223 14.3676C16.5926 11.9959 16.5926 8.15054 14.2223 5.7788C11.8521 3.40707 8.0091 3.40707 5.63885 5.7788L2.77769 8.64174C0.407436 11.0135 0.407436 14.8588 2.77769 17.2306C3.87688 18.3304 5.29279 18.9202 6.73165 19"
                                                            stroke="CurrentColor" stroke-width="1.5"
                                                            stroke-linecap="round"></path>
                                                        <path
                                                            d="M11.2083 8.20092L9.77769 9.63239C7.40744 12.0041 7.40744 15.8495 9.77769 18.2212C12.1479 20.5929 15.9909 20.5929 18.3612 18.2212L21.2223 15.3583C23.5926 12.9865 23.5926 9.14118 21.2223 6.76945C20.1231 5.66957 18.7072 5.07976 17.2683 5"
                                                            stroke="CurrentColor" stroke-width="1.5"
                                                            stroke-linecap="round"></path>
                                                    </svg>
                                                @endif
                                                {{ $link['title'] }}
                                            </span>
                                <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if((\App\Helpers\Configs::get('show_marketer_panel' , 0) && (auth()->check() && (auth()->user()->role == 'marketer' || auth()->user()->is_admin()))) || \App\Helpers\Configs::get('show_marketer_panel') == 'everyone')
                <div class="bg-white rounded-2xl dark:bg-slate-900 md:hidden">
                    <div class="rounded-2xl divide-y divide-gray-100 dark:divide-slate-800">
                        <div class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                            <span>پنل بازاریاب</span>
                        </div>
                        <a href="{{ route('marketer.transactions') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                            <span>تراکنش‌ها</span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('marketer.create_user') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                            <span>ایجاد کاربر</span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('marketer.my_users') }}" wire:navigate
                           class="flex items-center justify-between p-4 text-sm  text-gray-700 dark:text-gray-300">
                            <span>کاربران من</span>
                            <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif

            @auth
                <a href="{{ route('logout') }}" wire:navigate
                   class="bg-white rounded-2xl dark:bg-slate-900 md:hidden flex items-center justify-between p-4 text-sm  text-rose-600 dark:text-rose-400">
                    <div class="flex items-center gap-2">
                        <svg class="size-6 text-rose-500 dark:text-rose-400" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5"
                                  d="M15.9998 2L14.9998 2C12.1714 2 10.7576 2.00023 9.87891 2.87891C9.00023 3.75759 9.00023 5.1718 9.00023 8.00023L9.00023 16.0002C9.00023 18.8287 9.00023 20.2429 9.87891 21.1215C10.7574 22 12.1706 22 14.9976 22L14.9998 22L15.9998 22C18.8282 22 20.2424 22 21.1211 21.1213C21.9998 20.2426 21.9998 18.8284 21.9998 16L21.9998 8L21.9998 7.99998C21.9998 5.17157 21.9998 3.75736 21.1211 2.87868C20.2424 2 18.8282 2 15.9998 2Z"
                                  fill="CurrentColor"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M15.75 12C15.75 11.5858 15.4142 11.25 15 11.25L4.02744 11.25L5.98809 9.56943C6.30259 9.29986 6.33901 8.82639 6.06944 8.51189C5.79988 8.1974 5.3264 8.16098 5.01191 8.43054L1.51191 11.4305C1.34567 11.573 1.25 11.781 1.25 12C1.25 12.2189 1.34567 12.4269 1.51191 12.5694L5.01191 15.5694C5.3264 15.839 5.79988 15.8026 6.06944 15.4881C6.33901 15.1736 6.30259 14.7001 5.98809 14.4305L4.02744 12.75L15 12.75C15.4142 12.75 15.75 12.4142 15.75 12Z"
                                  fill="CurrentColor"></path>
                        </svg>
                        <span>@lang('ui.logout')</span>
                    </div>
                    <svg class="size-6 rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L15 12L9 18" stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </svg>
                </a>
            @endauth

        </div>

        <div class="h-16">
        </div>

    </div>
