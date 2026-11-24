<div>
    <style>
        .stats-widget-icon {
            background: linear-gradient(135deg, rgb(240 253 244), rgb(220 252 231 / 0.6)) !important;
            color: rgb(5 150 105) !important;
            box-shadow: inset 0 0 0 1px rgb(167 243 208 / 0.8) !important;
        }

        .dark .stats-widget-icon {
            background: linear-gradient(135deg, rgb(16 185 129 / 0.2), rgb(16 185 129 / 0.05)) !important;
            color: rgb(167 243 208) !important;
            box-shadow: inset 0 0 0 1px rgb(16 185 129 / 0.3) !important;
        }

        .border-rose-500 .stats-widget-icon {
            background: linear-gradient(135deg, rgb(255 241 242), rgb(255 228 230 / 0.7)) !important;
            color: rgb(225 29 72) !important;
            box-shadow: inset 0 0 0 1px rgb(254 205 211 / 0.9) !important;
        }

        .dark .border-rose-500 .stats-widget-icon {
            background: linear-gradient(135deg, rgb(225 29 72 / 0.2), rgb(225 29 72 / 0.05)) !important;
            color: rgb(253 164 175) !important;
            box-shadow: inset 0 0 0 1px rgb(225 29 72 / 0.3) !important;
        }
    </style>
    <livewire:settings.check-updates lazy="on-load"/>
    <div>
        @php
            $reviewCardBase = 'group relative h-full overflow-hidden rounded-xl border border-slate-200 bg-white p-3.5 text-slate-600 shadow-sm transition-colors duration-200 hover:border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-slate-600';
            $reviewAlertState = 'border-rose-500 bg-rose-50/40 dark:border-rose-500 dark:bg-rose-950/20';
            $reviewWarningState = 'border-rose-500 bg-rose-50/40 dark:border-rose-500 dark:bg-rose-950/20';
            $reviewSuccessState = 'border-slate-200 dark:border-slate-700';
            $reviewIconBase = "stats-widget-icon relative flex size-9 items-center justify-center rounded-xl ring-1 ring-inset transition-colors after:absolute after:-end-1 after:-top-1 after:size-2 after:rounded-full after:bg-rose-500 after:opacity-0 after:content-[''] group-[.border-rose-500]:after:opacity-100 group-[.border-rose-500]:after:animate-ping";
            $reviewBodyBase = 'mt-2.5 border-t border-slate-200 pt-2.5 text-[12.5px] leading-5 dark:border-slate-700';
            $statsCardBase = $reviewCardBase;
            $statsIconBase = $reviewIconBase;
        @endphp
        <div
            class="relative mb-4 overflow-hidden rounded-xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-700 dark:bg-slate-900"
            wire:transition>
            <h2 class="ps-2 mb-2 text-sm font-bold tracking-tight text-slate-900 dark:text-white">@lang('settings.items_for_review')</h2>
            <div
                class="grid grid-cols-1 gap-2.5 font-medium items-stretch md:grid-cols-2 md:gap-3 lg:grid-cols-3 2xl:grid-cols-4">
                <a class="block h-full" wire:navigate href="{{ route('manage_withdrawal') }}">
                    <div @class([
                                $reviewCardBase,
                                $reviewAlertState => $withdrawal_requests,
                                $reviewSuccessState => !$withdrawal_requests
                                ])>
                        <div class="flex items-center gap-3">
                            <div @class([
                            $reviewIconBase,
                            'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => $withdrawal_requests,
                            'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !$withdrawal_requests
                        ])>
                                <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path d="M19 20V14M19 14L21 16M19 14L17 16" stroke="CurrentColor"
                                              stroke-width="1.5"
                                              stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M22 12C22 8.22876 22 6.34315 20.8284 5.17157C19.6569 4 17.7712 4 14 4H10C6.22876 4 4.34315 4 3.17157 5.17157C2 6.34315 2 8.22876 2 12C2 15.7712 2 17.6569 3.17157 18.8284C4.34315 20 6.22876 20 10 20H14"
                                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        <path opacity="0.4" d="M10 16H6" stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.4" d="M13 16H12.5" stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.4" d="M2 10L22 10" stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                    </g>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('settings.withdrawal_requests')</p>
                            </div>
                        </div>
                        <div
                            @class([
                                $reviewBodyBase,
                                'font-medium',
                                'animate-pulse' => $withdrawal_requests
                                ])
                        >
                            @if($withdrawal_requests)
                                <span
                                    class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $withdrawal_requests }}</span>
                                @lang('settings.requests_awaiting_payment')
                            @else
                                @lang('settings.all_requests_completed_successfully')
                            @endif
                        </div>
                    </div>
                </a>

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" wire:navigate href="{{ route('disputed_secure_payments') }}">
                        <div
                            @class([
                                        $reviewCardBase,
                                        $reviewAlertState => $disputedSecurePayments,
                                        $reviewSuccessState => !$disputedSecurePayments
                                        ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                            $reviewIconBase,
                            'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => $disputedSecurePayments,
                            'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !$disputedSecurePayments
                        ])>
                                    <svg class="size-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                         fill="CurrentColor">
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
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('settings.secure_payment_review')</p>
                                </div>
                            </div>
                            <div
                                @class([
                                    $reviewBodyBase,
                                    'font-medium',
                                    'animate-pulse' => $disputedSecurePayments
                                    ])
                            >
                                @if($disputedSecurePayments)
                                    <span
                                        class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $disputedSecurePayments }}</span>
                                    @lang('settings.active_complaints')
                                @else
                                    @lang('settings.no_complaints')
                                @endif
                            </div>
                        </div>
                    </a>

                    <a class="block h-full" wire:navigate href="{{ route('listing.transactions.monitor') }}">
                        <div @class([$reviewCardBase, $reviewSuccessState])>
                            <div class="flex items-center gap-3">
                                <div
                                    class="{{ $reviewIconBase }}">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"
                                         stroke="CurrentColor">
                                        <path d="M3 9H21M7 3V5M17 3V5M6 13H8M11 13H13M16 13H18M6 17H8M11 17H13M16 17H18"
                                              stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.07989 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z"
                                            stroke-width="1.5" stroke-linecap="round"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">رصد
                                        تراکنش‌ها</p>
                                </div>
                            </div>
                            <div class="{{ $reviewBodyBase }} font-medium">
                                مشاهده‌ی لیست کامل تراکنش‌ها
                            </div>
                        </div>
                    </a>

                    {{-- duplicate pinned ads count widget removed; shown in the management widget below --}}
                    {{-- <a class="block h-full" href="{{ route('listing.pinned_ads.manage') }}">
                        <div @class([$statsCardBase, $reviewSuccessState])>
                            <div class="flex items-center gap-3">
                                <div class="{{ $statsIconBase }}">
                                    <svg class="size-5" viewBox="-2 -2 24.00 24.00" xmlns="http://www.w3.org/2000/svg"
                                         fill="CurrentColor">
                                        <path
                                            d="M382,7764 C382,7764.552 381.552,7765 381,7765 L378,7765 C376.896,7765 376,7765.895 376,7767 L376,7770 C376,7770.552 375.552,7771 375,7771 L372,7771 C370.896,7771 370,7771.895 370,7773 L370,7776 C370,7776.552 369.552,7777 369,7777 L367,7777 C366.448,7777 366,7776.552 366,7776 L366,7762 C366,7761.448 366.448,7761 367,7761 L381,7761 C381.552,7761 382,7761.448 382,7762 L382,7764 Z M382,7759 L366,7759 C364.896,7759 364,7759.895 364,7761 L364,7777 C364,7778.105 364.896,7779 366,7779 L370,7779 C371.104,7779 372,7778.105 372,7777.002 L372,7773.999 C372,7773.447 372.447,7773 372.999,7773 L376,7773 C377.105,7773 378,7772.105 378,7771 L378,7767.999 C378,7767.447 378.447,7767 378.999,7767 L382,7767 C383.105,7767 384,7766.105 384,7765 L384,7761 C384,7759.895 383.105,7759 382,7759 L382,7759 Z"
                                            transform="translate(-364,-7759)"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.pinned_ads')</p>
                            </div>
                            <div
                                class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                                <span
                                    class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($pinned_ads_count) }}</span>
                                <span
                                    class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('statistics.active_pinned_ads')</span>
                            </div>
                        </div>
                    </a> --}}

                @endif

                @if(\App\Helpers\Configs::get('allow_to_charge_using_receipt' , 0))
                    <a class="block h-full" wire:navigate href="{{ route('top-up-requests') }}">
                        <div
                            @class([
                                    $reviewCardBase,
                                    $reviewAlertState => $unreviewed_transactions,
                                    $reviewSuccessState => !$unreviewed_transactions
                                    ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                                $reviewIconBase,
                                'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => $unreviewed_transactions,
                                'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !$unreviewed_transactions
                            ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path opacity="0.4"
                                                  d="M12 14.5C13.3807 14.5 14.5 13.3807 14.5 12C14.5 10.6193 13.3807 9.5 12 9.5C10.6193 9.5 9.5 10.6193 9.5 12C9.5 13.3807 10.6193 14.5 12 14.5Z"
                                                  stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path opacity="0.4" d="M18.5 9.5V14.5" stroke="CurrentColor"
                                                  stroke-width="1.5"
                                                  stroke-miterlimit="10" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M5 22C7.20914 22 9 20.2091 9 18C9 15.7909 7.20914 14 5 14C2.79086 14 1 15.7909 1 18C1 20.2091 2.79086 22 5 22Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M5.25 16.75V17.68C5.25 18.03 5.07001 18.36 4.76001 18.54L4 19"
                                                  stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M2 15.2V9C2 5.5 4 4 7 4H17C20 4 22 5.5 22 9V15C22 18.5 20 20 17 20H8.5"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('settings.pending_transactions')</p>
                                </div>
                            </div>
                            <div
                                @class([
                                    $reviewBodyBase,
                                    'font-medium',
                                    'animate-pulse' => $unreviewed_transactions
                                    ])
                            >
                                @if($unreviewed_transactions)
                                    <span
                                        class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $unreviewed_transactions }}</span>
                                    @lang('settings.new_transactions_for_review')
                                @else
                                    @lang('settings.all_transactions_reviewed')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" wire:navigate href="{{ route('reports') }}">
                        <div
                            @class([
                                        $reviewCardBase,
                                        $reviewAlertState => \App\Helpers\Configs::get('alert_admin_for_report' , 0),
                                        $reviewSuccessState => !\App\Helpers\Configs::get('alert_admin_for_report' , 0)
                                        ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                            $reviewIconBase,
                            'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => \App\Helpers\Configs::get('alert_admin_for_report' , 0),
                            'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !\App\Helpers\Configs::get('alert_admin_for_report' , 0)
                        ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path opacity="0.4"
                                                  d="M20.9099 11.1198C20.9099 16.0098 17.3599 20.5898 12.5099 21.9298C12.1799 22.0198 11.8198 22.0198 11.4898 21.9298C6.63984 20.5898 3.08984 16.0098 3.08984 11.1198V6.72979C3.08984 5.90979 3.70986 4.97979 4.47986 4.66979L10.0498 2.38982C11.2998 1.87982 12.7098 1.87982 13.9598 2.38982L19.5298 4.66979C20.2898 4.97979 20.9199 5.90979 20.9199 6.72979L20.9099 11.1198Z"
                                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M10.0399 2.38982C11.2899 1.87982 12.6999 1.87982 13.9499 2.38982L19.5198 4.66979C20.2798 4.97979 20.9099 5.90979 20.9099 6.72979V11.1198C20.9099 16.0098 17.3599 20.5898 12.5099 21.9298C12.1799 22.0198 11.8198 22.0198 11.4898 21.9298C6.63984 20.5898 3.08984 16.0098 3.08984 11.1198"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('messages.reports')</p>
                                </div>
                            </div>
                            <div class="{{ $reviewBodyBase }} font-medium">
                                @if(\App\Helpers\Configs::get('alert_admin_for_report' , 0))
                                    @lang('statistics.new_reports_available')
                                @else
                                    @lang('statistics.all_reports_reviewed')
                                @endif
                            </div>
                        </div>
                    </a>

                    <a class="block h-full" wire:navigate href="{{ route('reports', ['conversation' => 1]) }}">
                        <div @class([
                            $reviewCardBase,
                            $reviewAlertState => $pendingConversationReports,
                            $reviewSuccessState => !$pendingConversationReports,
                        ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                                    $reviewIconBase,
                                    'bg-rose-50 text-rose-600 ring-rose-200/80 dark:bg-rose-500/20 dark:text-rose-300 dark:ring-rose-500/30' => $pendingConversationReports,
                                    'bg-emerald-50 text-emerald-600 ring-emerald-200/80 dark:bg-emerald-500/20 dark:text-emerald-300 dark:ring-emerald-500/30' => !$pendingConversationReports,
                                ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <path
                                            d="M7 9H17M7 13H13M20 12C20 16.4183 16.4183 20 12 20C10.5346 20 9.16127 19.6062 7.98 18.918L4 20L5.082 16.02C4.39379 14.8387 4 13.4654 4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12Z"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">
                                        گزارش‌های گفتگو</p>
                                </div>
                            </div>
                            <div @class([$reviewBodyBase, 'font-medium', 'animate-pulse' => $pendingConversationReports])>
                                @if($pendingConversationReports)
                                    {{ number_format($pendingConversationReports) }}
                                    گزارش در انتظار بررسی
                                @else
                                    گزارشی برای بررسی وجود ندارد
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('AdComment_module' , 0))
                    <a class="block h-full" wire:navigate href="{{ route('comment_manager') }}">
                        <div
                            @class([
                                    $reviewCardBase,
                                    $reviewAlertState => \App\Helpers\Configs::get('awaiting_comments' , 0 , true),
                                    $reviewSuccessState => !\App\Helpers\Configs::get('awaiting_comments' , 0 , true)
                                    ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                                $reviewIconBase,
                                'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => \App\Helpers\Configs::get('awaiting_comments' , 0 , true),
                                'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !\App\Helpers\Configs::get('awaiting_comments' , 0 , true)
                            ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M8 18L10.29 20.29C10.514 20.5156 10.7804 20.6946 11.0739 20.8168C11.3674 20.9389 11.6821 21.0018 12 21.0018C12.3179 21.0018 12.6326 20.9389 12.9261 20.8168C13.2196 20.6946 13.486 20.5156 13.71 20.29L16 18H18C19.0609 18 20.0783 17.5786 20.8284 16.8285C21.5786 16.0783 22 15.0609 22 14V7C22 5.93913 21.5786 4.92178 20.8284 4.17163C20.0783 3.42149 19.0609 3 18 3H6C4.93913 3 3.92172 3.42149 3.17157 4.17163C2.42142 4.92178 2 5.93913 2 7V14C2 15.0609 2.42142 16.0783 3.17157 16.8285C3.92172 17.5786 4.93913 18 6 18H8Z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M17 9H7" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path d="M13 12H7" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">
                                        @lang('messages.comments')
                                        @if(\App\Helpers\Configs::get('awaiting_comments' , 0 , true))
                                            <span
                                                class="inline-block p-2 rounded-full bg-rose-500 ms-2 size-1 animate-ping"></span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="{{ $reviewBodyBase }} font-medium">
                                @if(\App\Helpers\Configs::get('awaiting_comments' , 0 , true))
                                    @lang('statistics.new_comments_available')
                                @else
                                    @lang('statistics.all_comments_reviewed')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if($blogCommentsAvailable)
                    <a class="block h-full" wire:navigate href="{{ route('blog.comment_manager') }}">
                        <div @class([
                            $reviewCardBase,
                            $reviewAlertState => $pendingBlogComments,
                            $reviewSuccessState => !$pendingBlogComments,
                        ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                                    $reviewIconBase,
                                    'bg-rose-50 text-rose-600 ring-rose-200/80 dark:bg-rose-500/20 dark:text-rose-300 dark:ring-rose-500/30' => $pendingBlogComments,
                                    'bg-emerald-50 text-emerald-600 ring-emerald-200/80 dark:bg-emerald-500/20 dark:text-emerald-300 dark:ring-emerald-500/30' => !$pendingBlogComments,
                                ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <path d="M8 18L10.29 20.29C10.514 20.5156 10.7804 20.6946 11.0739 20.8168C11.3674 20.9389 11.6821 21.0018 12 21.0018C12.3179 21.0018 12.6326 20.9389 12.9261 20.8168C13.2196 20.6946 13.486 20.5156 13.71 20.29L16 18H18C20.2091 18 22 16.2091 22 14V7C22 4.79086 20.2091 3 18 3H6C3.79086 3 2 4.79086 2 7V14C2 16.2091 3.79086 18 6 18H8Z" stroke-width="1.5" stroke-linejoin="round"/>
                                        <path d="M7 9H17M7 13H13" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('blog.comments')</p>
                                </div>
                            </div>
                            <div @class([$reviewBodyBase, 'font-medium', 'animate-pulse' => $pendingBlogComments])>
                                @if($pendingBlogComments)
                                    <span class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($pendingBlogComments) }}</span>
                                    @lang('blog.pending_comments')
                                @else
                                    @lang('blog.no_pending_comments')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Shahkar_module'))
                    @php
                        $awaiting_verify_requests = \Illuminate\Support\Facades\DB::table('shahkar_verify_requests')->whereIn('status' , ['pending' , 'awaiting'])->count();
                    @endphp

                    <a class="block h-full" wire:navigate href="{{ route('manage_shahkar_requests') }}">
                        <div
                            @class([
                                    $reviewCardBase,
                                    $reviewAlertState => $awaiting_verify_requests,
                                    $reviewSuccessState => !$awaiting_verify_requests
                                    ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                                $reviewIconBase,
                                'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => $awaiting_verify_requests,
                                'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !$awaiting_verify_requests
                            ])>
                                    <svg class="size-5" viewBox="0 0 24 24"
                                         fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M13.8179 4.54512L13.6275 4.27845C12.8298 3.16176 11.1702 3.16176 10.3725 4.27845L10.1821 4.54512C9.76092 5.13471 9.05384 5.45043 8.33373 5.37041L7.48471 5.27608C6.21088 5.13454 5.13454 6.21088 5.27608 7.48471L5.37041 8.33373C5.45043 9.05384 5.13471 9.76092 4.54512 10.1821L4.27845 10.3725C3.16176 11.1702 3.16176 12.8298 4.27845 13.6275L4.54512 13.8179C5.13471 14.2391 5.45043 14.9462 5.37041 15.6663L5.27608 16.5153C5.13454 17.7891 6.21088 18.8655 7.48471 18.7239L8.33373 18.6296C9.05384 18.5496 9.76092 18.8653 10.1821 19.4549L10.3725 19.7215C11.1702 20.8382 12.8298 20.8382 13.6275 19.7215L13.8179 19.4549C14.2391 18.8653 14.9462 18.5496 15.6663 18.6296L16.5153 18.7239C17.7891 18.8655 18.8655 17.7891 18.7239 16.5153L18.6296 15.6663C18.5496 14.9462 18.8653 14.2391 19.4549 13.8179L19.7215 13.6275C20.8382 12.8298 20.8382 11.1702 19.7215 10.3725L19.4549 10.1821C18.8653 9.76092 18.5496 9.05384 18.6296 8.33373L18.7239 7.48471C18.8655 6.21088 17.7891 5.13454 16.5153 5.27608L15.6663 5.37041C14.9462 5.45043 14.2391 5.13471 13.8179 4.54512Z"
                                                stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M9 12L10.8189 13.8189V13.8189C10.9189 13.9189 11.0811 13.9189 11.1811 13.8189V13.8189L15 10"
                                                stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.verification_requests')</p>
                                </div>
                            </div>
                            <div @class([
                                $reviewBodyBase,
                                'font-medium',
                                'animate-pulse' => $awaiting_verify_requests
                                    ])>
                                @if($awaiting_verify_requests)
                                    <span
                                        class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $awaiting_verify_requests }}</span>
                                    @lang('statistics.requests_need_review')
                                @else
                                    @lang('statistics.all_requests_reviewed')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" wire:navigate href="{{ route('abandoned_Ads') }}">
                        <div
                            @class([
                                    $reviewCardBase,
                                    $reviewWarningState => $abandoned_ads_count,
                                    $reviewSuccessState => !$abandoned_ads_count
                                    ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                            $reviewIconBase,
                            'bg-gradient-to-br from-amber-50 to-amber-100/60 ring-amber-200/80 dark:from-amber-500/20 dark:to-amber-500/5 dark:ring-amber-500/30' => $abandoned_ads_count,
                            'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !$abandoned_ads_count
                        ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                            <path d="M12 2v6a1 1 0 001 1h6M9 15l3-3 3 3"
                                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round" opacity="0.5"/>
                                        </g>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('مدیریت آگهی های رها شده')</p>
                                </div>
                            </div>
                            <div
                                @class([
                                    $reviewBodyBase,
                                    'font-medium',
                                    'animate-pulse' => $abandoned_ads_count
                                    ])
                            >
                                @if($abandoned_ads_count)
                                    <span
                                        class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $abandoned_ads_count }}</span>
                                    @lang('آگهی رها شده')
                                @else
                                    @lang('هیچ آگهی رها شده‌ای وجود ندارد')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" href="{{ route('listing.pinned_ads.manage') }}">
                        <div
                            @class([
                                    $reviewCardBase,
                                    $reviewWarningState => $pinned_ads_expiring_count,
                                    $reviewSuccessState => !$pinned_ads_expiring_count
                                    ])>
                            <div class="flex items-center gap-3">
                                <div class="{{ $reviewIconBase }}">
                                    <svg class="size-5" viewBox="-2 -2 24.00 24.00"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="currentColor">
                                        <path
                                            d="M382,7764 C382,7764.552 381.552,7765 381,7765 L378,7765 C376.896,7765 376,7765.895 376,7767 L376,7770 C376,7770.552 375.552,7771 375,7771 L372,7771 C370.896,7771 370,7771.895 370,7773 L370,7776 C370,7776.552 369.552,7777 369,7777 L367,7777 C366.448,7777 366,7776.552 366,7776 L366,7762 C366,7761.448 366.448,7761 367,7761 L381,7761 C381.552,7761 382,7761.448 382,7762 L382,7764 Z M382,7759 L366,7759 C364.896,7759 364,7759.895 364,7761 L364,7777 C364,7778.105 364.896,7779 366,7779 L370,7779 C371.104,7779 372,7778.105 372,7777.002 L372,7773.999 C372,7773.447 372.447,7773 372.999,7773 L376,7773 C377.105,7773 378,7772.105 378,7771 L378,7767.999 C378,7767.447 378.447,7767 378.999,7767 L382,7767 C383.105,7767 384,7766.105 384,7765 L384,7761 C384,7759.895 383.105,7759 382,7759 L382,7759 Z"
                                            transform="translate(-364,-7759)"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('ads.manage_pinned_ads')</p>
                                </div>
                            </div>
                            <div
                                @class([
                                    $reviewBodyBase,
                                    'font-medium',
                                    'animate-pulse' => $pinned_ads_expiring_count
                                    ])
                            >
                                @if($pinned_ads_count)
                                    <span
                                        class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($pinned_ads_count) }}</span>
                                    @lang('statistics.active_pinned_ads')
                                    @if($pinned_ads_expiring_count)
                                        <span
                                            class="mt-1 block text-xs text-amber-600 dark:text-amber-400">{{ number_format($pinned_ads_expiring_count) }} @lang('statistics.expiring_soon')</span>
                                    @endif
                                @else
                                    @lang('statistics.no_active_pinned_ads')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" wire:navigate href="{{ route('listing.special_ads.manage') }}">
                        <div @class([
                            $reviewCardBase,
                            $reviewWarningState => $special_ads_expiring_count,
                            $reviewSuccessState => !$special_ads_expiring_count,
                        ])>
                            <div class="flex items-center gap-3">
                                <div class="{{ $reviewIconBase }}">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.8-5.4 2.8 1-6.1L3.2 9.4l6.1-.9L12 3Z" stroke-linejoin="round"/></svg>
                                </div>
                                <div class="min-w-0 flex-1"><p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('ads.manage_special_ads')</p></div>
                            </div>
                            <div @class([$reviewBodyBase, 'font-medium', 'animate-pulse' => $special_ads_expiring_count])>
                                @if($special_ads_count)
                                    <span class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($special_ads_count) }}</span>
                                    @lang('statistics.active_special_ads')
                                    @if($special_ads_expiring_count)<span class="mt-1 block text-xs text-amber-600 dark:text-amber-400">{{ number_format($special_ads_expiring_count) }} @lang('statistics.expiring_soon')</span>@endif
                                @else
                                    @lang('statistics.no_active_special_ads')
                                @endif
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" wire:navigate href="{{ route('conversation_manager') }}">
                        <div
                            class="{{ $reviewCardBase }} border-slate-200/80 text-slate-600 dark:border-slate-700/80 dark:text-slate-300">
                            <div class="flex items-center gap-3">
                                <div
                                    class="{{ $reviewIconBase }}">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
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
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('messages.chats')</p>
                                </div>
                            </div>
                            <div class="{{ $reviewBodyBase }} font-medium text-slate-500 dark:text-slate-400">
                                @lang('statistics.chat_management')
                            </div>
                        </div>
                    </a>
                @endif

                @if(\App\Helpers\Configs::get('Tickets_module', 0))
                    @php
                        $pending_tickets = \Modules\Tickets\App\Models\Ticket::whereIn('status', ['open', 'waiting'])->count();
                    @endphp

                    <a class="block h-full" wire:navigate href="{{ route('admin.tickets.index') }}">
                        <div
                            @class([
                                        $reviewCardBase,
                                        $reviewAlertState => $pending_tickets,
                                        $reviewSuccessState => !$pending_tickets
                                        ])>
                            <div class="flex items-center gap-3">
                                <div @class([
                                $reviewIconBase,
                                'bg-gradient-to-br from-rose-50 to-rose-100/60 ring-rose-200/80 dark:from-rose-500/20 dark:to-rose-500/5 dark:ring-rose-500/30' => $pending_tickets,
                                'bg-gradient-to-br from-emerald-50 to-emerald-100/60 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:ring-emerald-500/30' => !$pending_tickets
                            ])>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">
                                        {{ __('tickets.manage_tickets') }}
                                        @if($pending_tickets)
                                            <span
                                                class="inline-block p-2 rounded-full bg-rose-500 ms-2 size-1 animate-ping"></span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div
                                @class([
                                    $reviewBodyBase,
                                    'font-medium',
                                    'animate-pulse' => $pending_tickets
                                    ])
                            >
                                @if($pending_tickets)
                                    <span
                                        class="mb-1 block text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $pending_tickets }}</span>
                                    {{ __('tickets.tickets_awaiting_response') }}
                                @else
                                    {{ __('tickets.all_tickets_answered') }}
                                @endif
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>

        <div
            class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <h2 class="ps-2 mb-2 text-sm font-bold tracking-tight text-slate-900 dark:text-white">@lang('statistics.statistics_and_numbers')</h2>
            <p class="ps-2 mb-3 text-xs text-slate-500 dark:text-slate-400">
                آمار بازدید هر ۱ ساعت بروزرسانی می‌شود و از کش نمایش داده می‌شود.
            </p>
            <div
                class="grid grid-cols-1 gap-2.5 text-sm font-medium items-stretch md:grid-cols-2 md:gap-3 lg:grid-cols-3 2xl:grid-cols-4">

                @if($listingModuleEnabled)
                    <div
                        @class([$statsCardBase, $reviewSuccessState])>
                        <div class="flex items-center gap-3">
                            <div
                                class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                                <svg class="size-5" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
                                     fill="none">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="CurrentColor"
                                              d="M9 17a1 1 0 102 0H9zm2-14a1 1 0 10-2 0h2zM3 17a1 1 0 102 0H3zm2-7a1 1 0 00-2 0h2zm10 7a1 1 0 102 0h-2zm2-10a1 1 0 10-2 0h2zm-6 10V3H9v14h2zm-6 0v-7H3v7h2zm12 0V7h-2v10h2z"></path>
                                    </g>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.today_ad_views')</p>
                        </div>
                        <div
                            class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                        <span
                            class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($todayViews) }}</span>
                            <span
                                class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('ui.views')</span>
                        </div>
                    </div>

                    <div
                        @class([$statsCardBase, $reviewSuccessState])>
                        <div class="flex items-center gap-3">
                            <div
                                class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                                <svg class="size-5" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
                                     fill="none">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="CurrentColor"
                                              d="M9 17a1 1 0 102 0H9zm2-14a1 1 0 10-2 0h2zM3 17a1 1 0 102 0H3zm2-7a1 1 0 00-2 0h2zm10 7a1 1 0 102 0h-2zm2-10a1 1 0 10-2 0h2zm-6 10V3H9v14h2zm-6 0v-7H3v7h2zm12 0V7h-2v10h2z"></path>
                                    </g>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.last_7_days_ad_views')</p>
                        </div>
                        <div
                            class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                        <span
                            class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($weekViews) }}</span>
                            <span
                                class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('ui.views')</span>
                        </div>
                    </div>
                    <div
                        @class([$statsCardBase, $reviewSuccessState])>
                        <div class="flex items-center gap-3">
                            <div
                                class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                                <svg class="size-5" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
                                     fill="none">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="CurrentColor"
                                              d="M9 17a1 1 0 102 0H9zm2-14a1 1 0 10-2 0h2zM3 17a1 1 0 102 0H3zm2-7a1 1 0 00-2 0h2zm10 7a1 1 0 102 0h-2zm2-10a1 1 0 10-2 0h2zm-6 10V3H9v14h2zm-6 0v-7H3v7h2zm12 0V7h-2v10h2z"></path>
                                    </g>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.last_30_days_ad_views')</p>
                        </div>
                        <div
                            class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                        <span
                            class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($monthViews) }}</span>
                            <span
                                class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('ui.views')</span>
                        </div>
                    </div>
                @endif

                <div
                    @class([$statsCardBase, $reviewSuccessState])
                    x-tooltip="'@lang('statistics.net_wallet_balance_increase')'">
                    <div class="flex items-center gap-3">
                        <div
                            class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                            <svg class="text-green-500 size-5" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path opacity="0.4"
                                          d="M12 14.5C13.3807 14.5 14.5 13.3807 14.5 12C14.5 10.6193 13.3807 9.5 12 9.5C10.6193 9.5 9.5 10.6193 9.5 12C9.5 13.3807 10.6193 14.5 12 14.5Z"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path opacity="0.4" d="M18.5 9.5V14.5" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path
                                        d="M9 18C9 18.75 8.79001 19.46 8.42001 20.06C7.73001 21.22 6.46 22 5 22C3.54 22 2.26999 21.22 1.57999 20.06C1.20999 19.46 1 18.75 1 18C1 15.79 2.79 14 5 14C7.21 14 9 15.79 9 18Z"
                                        stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path d="M6.48975 17.98H3.50977" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M5 16.52V19.51" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-miterlimit="10"
                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M2 15.3V9C2 5.5 4 4 7 4H17C20 4 22 5.5 22 9V15C22 18.5 20 20 17 20H8.5"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.today_balance_increases')</p>
                    </div>
                    <div
                        class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                        <span
                            class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $today_top_ups }}</span>
                        <span
                            class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>

                <div
                    @class([$statsCardBase, $reviewSuccessState])
                    x-tooltip="'@lang('statistics.total_wallet_withdrawals')'">
                    <div class="flex items-center gap-3">
                        <div
                            class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path opacity="0.4"
                                          d="M12 14.5C13.3807 14.5 14.5 13.3807 14.5 12C14.5 10.6193 13.3807 9.5 12 9.5C10.6193 9.5 9.5 10.6193 9.5 12C9.5 13.3807 10.6193 14.5 12 14.5Z"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path opacity="0.4" d="M18.5 9.5V14.5" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path
                                        d="M9 18C9 18.75 8.79001 19.46 8.42001 20.06C7.73001 21.22 6.46 22 5 22C3.54 22 2.26999 21.22 1.57999 20.06C1.20999 19.46 1 18.75 1 18C1 15.79 2.79 14 5 14C7.21 14 9 15.79 9 18Z"
                                        stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path d="M6.48975 17.98H3.50977" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M5 16.52V19.51" stroke="CurrentColor" stroke-width="1.5"
                                          stroke-miterlimit="10"
                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M2 15.3V9C2 5.5 4 4 7 4H17C20 4 22 5.5 22 9V15C22 18.5 20 20 17 20H8.5"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.successful_wallet_transactions_today')</p>
                    </div>
                    <div
                        class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                        <span
                            class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ $today_transactions }}</span>
                        <span
                            class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>

                @if(\App\Helpers\Configs::get('Listing_module',1))
                    <a class="block h-full" href="{{ route('admin.ads.list') }}" wire:navigate>
                        <div
                            @class([$statsCardBase, $reviewSuccessState])>
                            <div class="flex items-center gap-3">
                                <div
                                    class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor" class="size-5">
                                        <path
                                            d="M21.9348 15.6583L18.6383 3.37924C18.2799 2.0442 16.6391 1.55235 15.603 2.46935L13.5253 4.30818C11.2132 6.35446 8.45556 7.83537 5.47068 8.63362C2.97216 9.30181 1.49142 11.8725 2.16089 14.3662C2.83037 16.8599 5.40053 18.3472 7.89906 17.679C10.8839 16.8807 14.014 16.787 17.0415 17.4054L19.762 17.961C21.1187 18.2381 22.2932 16.9933 21.9348 15.6583Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"/>
                                        <path d="M7.71747 8L11.5 22" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.total_ads_count')</p>
                            </div>
                            <div
                                class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                            <span
                                class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format(\Modules\Listing\App\Models\Ad::count()) }}</span>
                                <span
                                    class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('statistics.ads_until_now') ( @lang('statistics.including_drafts') )</span>
                            </div>
                        </div>
                    </a>
                @endif

                @if($users_count)
                    <a class="block h-full" href="{{ route('users.index') }}" wire:navigate>
                        <div
                            @class([$statsCardBase, $reviewSuccessState])>
                            <div class="flex items-center gap-3">
                                <div
                                    class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.5"
                                         stroke="currentColor">
                                        <path opacity="0.1"
                                              d="M17 8C17 10.7614 14.7614 13 12 13C9.23858 13 7 10.7614 7 8C7 5.23858 9.23858 3 12 3C14.7614 3 17 5.23858 17 8Z"
                                              fill="#FFFFFF"/>
                                        <path
                                            d="M17 8C17 10.7614 14.7614 13 12 13C9.23858 13 7 10.7614 7 8C7 5.23858 9.23858 3 12 3C14.7614 3 17 5.23858 17 8Z"
                                            stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M3 21C3.95728 17.9237 6.41998 17 12 17C17.58 17 20.0427 17.9237 21 21"
                                              stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('statistics.total_member_users')</p>
                            </div>
                            <div
                                class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                                <span
                                    class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($users_count) }}</span>
                                <span
                                    class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('statistics.registered_users_until_now')</span>
                            </div>
                        </div>
                    </a>

                    <a class="block h-full" href="{{ route('users.index') }}" wire:navigate>
                        <div
                            @class([$statsCardBase, $reviewSuccessState])>
                            <div class="flex items-center gap-3">
                                <div
                                    class="{{ $statsIconBase }} bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-emerald-600 ring-emerald-200/80 dark:from-emerald-500/20 dark:to-emerald-500/5 dark:text-emerald-300 dark:ring-emerald-500/30">
                                    <svg class="text-emerald-500 size-5" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M16 3V7" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 3V7" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path
                                            d="M3.5 10.09H20.5M21 9.5V16C21 19 19.5 21 16 21H8C4.5 21 3 19 3 16V9.5C3 6.5 4.5 4.5 8 4.5H16C19.5 4.5 21 6.5 21 9.5Z"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 14V17" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 15.5H15" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold tracking-tight text-slate-900 dark:text-white">@lang('user.registered_today')</p>
                            </div>
                            <div
                                class="{{ $reviewBodyBase }} flex items-baseline gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                                <span
                                    class="flex-none text-lg font-semibold leading-none text-slate-900 dark:text-white">{{ number_format($today_registered_users) }}</span>
                                <span
                                    class="min-w-0 truncate whitespace-nowrap text-[11px] font-normal text-slate-500 dark:text-slate-400">@lang('user.users')</span>
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>

    </div>

</div>
