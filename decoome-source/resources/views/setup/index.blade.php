@extends('layout')
@section('dashboard_content')
    @push('scripts')
        {{--<script src="/assets/js/chart.js?v={{ \App\Helpers\Configs::get('ASSETS_VERSION', uniqid()) }}"></script>--}}
    @endpush

    <div class="container mx-auto">

        @if(\App\Helpers\Configs::get('Scraper_module', 0))
            @livewire('scraper::settings.dashboard')
        @endif

        @if($maintain_mode)
            <div
                class="relative p-4 mb-4 overflow-hidden border-2 shadow-sm md:mb-6 rounded-2xl border-rose-300 bg-rose-50/80 dark:bg-rose-500/10 dark:border-rose-500/50">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center mt-0.5 text-rose-700 bg-rose-50 ring-1 ring-rose-200/70 rounded-2xl size-11 dark:bg-rose-500/10 dark:text-rose-200 dark:ring-rose-400/30">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 9V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 17H12.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path
                                    d="M10.2902 3.86002L1.82019 18C1.64511 18.3024 1.54972 18.6443 1.54315 18.9937C1.53658 19.3431 1.61904 19.6884 1.78264 19.9972C1.94624 20.306 2.18557 20.5681 2.47817 20.7596C2.77077 20.9512 3.10706 21.066 3.45519 21.093H20.5452C20.8933 21.066 21.2296 20.9512 21.5222 20.7596C21.8148 20.5681 22.0541 20.306 22.2177 19.9972C22.3813 19.6884 22.4638 19.3431 22.4572 18.9937C22.4507 18.6443 22.3553 18.3024 22.1802 18L13.7102 3.86002C13.5095 3.578 13.2443 3.34795 12.9367 3.18943C12.6291 3.03091 12.2881 2.94849 11.942 2.94849C11.5959 2.94849 11.2549 3.03091 10.9473 3.18943C10.6397 3.34795 10.3745 3.578 10.1738 3.86002H10.2902Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                @lang('settings.maintenance_mode')
                            </div>
                            <div class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">
                                @lang('settings.maintenance_mode_active')
                            </div>
                        </div>
                    </div>
                    <span
                        class="block w-full px-3 py-2 text-xs font-medium text-left text-emerald-200 rounded-lg bg-slate-900/95 md:w-auto"
                        style="font-family: Arial,serif;direction:ltr;line-break:anywhere">{{ $access_url }}</span>
                </div>
            </div>
        @endif

        @if($public_message && app()->getLocale() == 'fa' && auth()->user()->id == 1)

            <div
                class="relative p-4 mb-4 overflow-hidden border-2 border-amber-300 bg-gradient-to-r from-amber-50/90 to-white dark:from-amber-500/10 dark:to-slate-900 dark:border-amber-500/50 rounded-2xl shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div>
                            <div class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                {{ $public_message }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if((App\Helpers\Configs::get('trial_mode', false) || app()->isLocal()) && app()->getLocale() == 'fa' && auth()->user()->id == 1)
            <div
                class="relative p-4 mb-4 overflow-hidden border-2 border-amber-300 bg-gradient-to-r from-amber-50/90 to-white dark:from-amber-500/10 dark:to-slate-900 dark:border-amber-500/50 rounded-2xl shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center text-amber-700 bg-amber-50 ring-1 ring-amber-200/70 rounded-2xl size-11 dark:bg-amber-500/10 dark:text-amber-200 dark:ring-amber-400/30">
                            <svg class="size-6" viewBox="0 0 24 24" id="Layer_1" data-name="Layer 1"
                                 xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <defs>
                                        <style>.cls-1 {
                                                fill: none;
                                                stroke: CurrentColor;
                                                stroke-miterlimit: 10;
                                                stroke-width: 1.91px;
                                            }</style>
                                    </defs>
                                    <path class="cls-1"
                                          d="M21.07,6.75,17.25,2.93,10.59,9.59a6.68,6.68,0,1,0,3.82,3.82Z"></path>
                                    <line class="cls-1" x1="15.82" y1="1.5" x2="22.5" y2="8.18"></line>
                                    <line class="cls-1" x1="1.5" y1="14.86" x2="14.86" y2="14.86"></line>
                                    <line class="cls-1" x1="5.32" y1="18.68" x2="7.23" y2="18.68"></line>
                                    <line class="cls-1" x1="10.09" y1="17.73" x2="12" y2="17.73"></line>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                @lang('settings.trial_notice_title')
                            </div>
                            <div class="text-xs text-slate-600 dark:text-slate-400">
                                @lang('settings.trial_notice_description')
                            </div>
                        </div>
                    </div>
                    <a class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white transition rounded-lg shadow-sm bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-400"
                       href="https://www.zhaket.com/web/asanyab-script" target="_blank" rel="noopener">
                        @lang('settings.trial_purchase_cta')
                    </a>
                </div>
            </div>
        @endif

        @php
            $cronjobTime = \App\Helpers\Configs::get('cronjob_executed_at', 0, 'true');
            $cronjobWarning = false;

            if ($cronjobTime && $cronjobTime != 0) {
                try {
                    $lastExecution = \Carbon\Carbon::parse($cronjobTime);
                    $minutesAgo = $lastExecution->diffInMinutes(now());

                    if ($minutesAgo > 15) {
                        $cronjobWarning = true;
                    }
                } catch (\Exception $e) {
                    $cronjobWarning = true;
                }
            } else {
                $cronjobWarning = true;
            }
        @endphp

        @if($cronjobWarning)
            <div
                class="relative p-4 mb-4 overflow-hidden border-2 border-amber-300 bg-gradient-to-r from-amber-50/90 to-white dark:from-amber-500/10 dark:to-slate-900 dark:border-amber-500/50 rounded-2xl shadow-sm">
                <div
                    class="relative flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center mt-0.5 text-amber-700 bg-amber-50 ring-1 ring-amber-200/70 rounded-2xl size-11 dark:bg-amber-500/10 dark:text-amber-200 dark:ring-amber-400/30">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 9V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 17H12.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path
                                    d="M10.2902 3.86002L1.82019 18C1.64511 18.3024 1.54972 18.6443 1.54315 18.9937C1.53658 19.3431 1.61904 19.6884 1.78264 19.9972C1.94624 20.306 2.18557 20.5681 2.47817 20.7596C2.77077 20.9512 3.10706 21.066 3.45519 21.093H20.5452C20.8933 21.066 21.2296 20.9512 21.5222 20.7596C21.8148 20.5681 22.0541 20.306 22.2177 19.9972C22.3813 19.6884 22.4638 19.3431 22.4572 18.9937C22.4507 18.6443 22.3553 18.3024 22.1802 18L13.7102 3.86002C13.5095 3.578 13.2443 3.34795 12.9367 3.18943C12.6291 3.03091 12.2881 2.94849 11.942 2.94849C11.5959 2.94849 11.2549 3.03091 10.9473 3.18943C10.6397 3.34795 10.3745 3.578 10.1738 3.86002H10.2902Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                @lang('settings.cronjob_recent_warning')
                            </div>
                            <div class="text-xs text-slate-600 dark:text-slate-400">برای برخورداری از آخرین امکانات و
                                در صورت تنظیم نبودن کرون جاب برخی از ویژگی های سایت ممکن است به درستی کار نکنند.
                            </div>
                        </div>
                    </div>
                    <a class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white transition rounded-lg shadow-sm bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-400"
                       href="{{ route('queue') }}">
                        @lang('settings.cronjob_setup_guide')
                    </a>
                </div>
            </div>
        @endif

        @if(app()->environment() == 'update')
            <div
                class="relative p-4 mb-4 overflow-hidden border-2 border-amber-300 bg-gradient-to-r from-amber-50/90 to-white dark:from-amber-500/10 dark:to-slate-900 dark:border-amber-500/50 rounded-2xl shadow-sm">
                <div class="relative flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center text-amber-700 bg-amber-50 ring-1 ring-amber-200/70 rounded-2xl size-11 dark:bg-amber-500/10 dark:text-amber-200 dark:ring-amber-400/30">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 9V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 17H12.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path
                                    d="M10.2902 3.86002L1.82019 18C1.64511 18.3024 1.54972 18.6443 1.54315 18.9937C1.53658 19.3431 1.61904 19.6884 1.78264 19.9972C1.94624 20.306 2.18557 20.5681 2.47817 20.7596C2.77077 20.9512 3.10706 21.066 3.45519 21.093H20.5452C20.8933 21.066 21.2296 20.9512 21.5222 20.7596C21.8148 20.5681 22.0541 20.306 22.2177 19.9972C22.3813 19.6884 22.4638 19.3431 22.4572 18.9937C22.4507 18.6443 22.3553 18.3024 22.1802 18L13.7102 3.86002C13.5095 3.578 13.2443 3.34795 12.9367 3.18943C12.6291 3.03091 12.2881 2.94849 11.942 2.94849C11.5959 2.94849 11.2549 3.03091 10.9473 3.18943C10.6397 3.34795 10.3745 3.578 10.1738 3.86002H10.2902Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="text-sm font-semibold text-amber-800 dark:text-amber-200">
                            @lang('settings.update_warning')
                        </div>
                    </div>
                    <a class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white transition rounded-lg shadow-sm bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-400"
                       href="{{ route('optimize') }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                            <path d="M12 4L20 12L12 20" stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        @lang('settings.complete_update')
                    </a>
                </div>
            </div>
        @endif

        @if($payment_gateway_error || app()->isLocal())
            <div
                class="relative p-4 mb-4 overflow-hidden border-2 border-amber-300 bg-gradient-to-r from-amber-50/90 to-white dark:from-amber-500/10 dark:to-slate-900 dark:border-amber-500/50 rounded-2xl shadow-sm">
                <div class="relative flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center mt-0.5 text-amber-700 bg-amber-50 ring-1 ring-amber-200/70 rounded-2xl size-11 dark:bg-amber-500/10 dark:text-amber-200 dark:ring-amber-400/30">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 9V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 17H12.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path
                                    d="M10.2902 3.86002L1.82019 18C1.64511 18.3024 1.54972 18.6443 1.54315 18.9937C1.53658 19.3431 1.61904 19.6884 1.78264 19.9972C1.94624 20.306 2.18557 20.5681 2.47817 20.7596C2.77077 20.9512 3.10706 21.066 3.45519 21.093H20.5452C20.8933 21.066 21.2296 20.9512 21.5222 20.7596C21.8148 20.5681 22.0541 20.306 22.2177 19.9972C22.3813 19.6884 22.4638 19.3431 22.4572 18.9937C22.4507 18.6443 22.3553 18.3024 22.1802 18L13.7102 3.86002C13.5095 3.578 13.2443 3.34795 12.9367 3.18943C12.6291 3.03091 12.2881 2.94849 11.942 2.94849C11.5959 2.94849 11.2549 3.03091 10.9473 3.18943C10.6397 3.34795 10.3745 3.578 10.1738 3.86002H10.2902Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                @lang('wallet.gateway_not_configured')
                            </div>
                            <div class="text-xs text-slate-600 dark:text-slate-400">
                                برای فعال‌سازی پرداخت آنلاین، لطفا درگاه پرداخت را تنظیم کنید.
                            </div>
                        </div>
                    </div>
                    <a class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white transition rounded-lg shadow-sm bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-400"
                       href="{{ route('payment_gateways') }}">
                        @lang('wallet.configure_payment_gateway')
                    </a>
                </div>
            </div>
        @endif

        <livewire:settings.stats-widget lazy="on-load"/>

        <div
            class="block p-2 pt-0 my-2 text-sm font-light rounded-lg bg-slate-100/30 dark:bg-gray-800/30 text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
            @lang('settings.delay_note')
        </div>

        @if(!\App\Helpers\Configs::get('sms_panel') && auth()->id() == '1' && env('APP_ENV' != 'production'))
            <div
                class="p-4 mb-4 text-sm font-semibold text-center bg-white border-2 border-rose-500 dark:bg-slate-900 md:mb-6 rounded-2xl text-rose-600 dark:text-rose-500">
                @lang('settings.emergency_access_link')
                <br>
                @lang('settings.emergency_access_warning')
                <span class="block px-2 py-1 mt-2 text-sm text-left text-green-300 bg-gray-800 rounded ms-auto"
                      style="font-family: Arial,serif;direction: ltr;line-break:anywhere">{{ $emergency_route }}</span>
            </div>
        @endif
    </div>

@endsection
