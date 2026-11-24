<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ in_array(app()->getLocale(), config('app.locales_rtl', [])) ? 'rtl' : 'ltr' }}">
<head>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
    <title>Server Error</title>
</head>

@php
    $is_admin = auth()->check() && auth()->user()->role == 'superuser';
@endphp

<body class="bg-slate-100 text-sm dark:bg-gray-800">
<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-800">
    <div
        class="px-6 py-4 bg-white dark:bg-slate-700 from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">
            <svg class="size-10 mx-auto mb-4 text-rose-500" fill="CurrentColor" viewBox="0 0 36 36" version="1.1"
                 preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg"
            >
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier"><title>terminal-outline-alerted</title>
                    <rect x="17" y="23" width="6" height="2"
                          class="clr-i-outline--alerted clr-i-outline-path-1--alerted"></rect>
                    <polygon points="7 24.11 16.6 19.7 16.6 17.89 7 13.48 7 15.68 13.79 18.8 7 21.91 7 24.11"
                             class="clr-i-outline--alerted clr-i-outline-path-2--alerted"></polygon>
                    <path
                        d="M33.68,15.4H32V29H4V10.8H18.68A3.66,3.66,0,0,1,19,9.89l.4-.69H4V7H20.71l1.15-2H4A2,2,0,0,0,2,7V29a2,2,0,0,0,2,2H32a2,2,0,0,0,2-2V15.38Z"
                        class="clr-i-outline--alerted clr-i-outline-path-3--alerted"></path>
                    <path
                        d="M26.85,1.14,21.13,11A1.28,1.28,0,0,0,22.23,13H33.68A1.28,1.28,0,0,0,34.78,11L29.06,1.14A1.28,1.28,0,0,0,26.85,1.14Z"
                        class="clr-i-outline--alerted clr-i-outline-path-4--alerted clr-i-alert"></path>
                    <rect x="0" y="0" width="36" height="36" fill-opacity="0"></rect>
                </g>
            </svg>

            <span class="text-rose-500 dark:text-white">
                @lang('ui.500_error')
                </span>

            @php

                \Illuminate\Support\Facades\Artisan::call('cache:clear');
                \Illuminate\Support\Facades\Artisan::call('config:clear');
                \Illuminate\Support\Facades\Artisan::call('view:clear');
                \Illuminate\Support\Facades\Artisan::call('route:clear');

                    $current_version = Config::get('env.APP_VERSION');
                    try {
                        $api = Cache::remember('latest_version', '600', function () {
                            try {
                                return file_get_contents('https://raw.githubusercontent.com/Farzad6058/asanyab_script/refs/heads/main/main.json');
                            } catch (\Exception $e) {
                                return file_get_contents('https://asan-yab.ir/storage/updates/');
                            }
                        });


                        $result = json_decode($api, true);
                        $new_version = $result['stable_version'];

                    } catch (\Exception $exception) {
                        $new_version = '0';
                    }

                    $update_available = ($current_version != $new_version);

            @endphp

            @if($is_admin)
                <hr class="my-4 w-[80%] mx-auto opacity-10">
                <span class="text-rose-500 dark:text-white">
                @lang('settings.debug_mode_note')
                </span>
            @endif

            <hr class="my-4 w-[80%] mx-auto opacity-10">
            <div class="flex flex-col xl:flex-row gap-2 w-full items-center align-middle flex-wrap justify-center">
                <a href="/" class="text-sm text-blue-500 w-auto bg-blue-500/20 p-2 rounded-lg text-center block w-full">
                    @lang('ui.home')
                </a>
                @if($is_admin)
                    <a target="_blank" href="/system/logs"
                       class="text-sm text-blue-500 w-auto bg-blue-500/20 p-2 rounded-lg text-center block w-full">
                        @lang('settings.view_logs')
                    </a>
                    <a target="_blank" href="{{ route('artisan' , ['command' => 'app:enable_debug']) }}"
                       class="text-sm text-blue-500 w-auto bg-blue-500/20 p-2 rounded-lg text-center block w-full">
                        @lang('settings.artisan_commands')
                    </a>

                    @if($update_available)
                        <a target="_blank" href="{{ route('check_update') }}"
                           class="text-sm text-blue-500 w-auto bg-blue-500/20 p-2 rounded-lg text-center block w-full">
                            بررسی برای بروزرسانی
                        </a>
                    @endif

                    <a target="_blank" href="{{ route('force_update') }}"
                       class="text-sm text-blue-500 w-auto bg-blue-500/20 p-2 rounded-lg text-center block w-full">
                        نصب آخرین نسخه
                    </a>

                    <a target="_blank" href="/system/helth"
                       class="text-sm text-blue-500 w-auto bg-blue-500/20 p-2 rounded-lg text-center block w-full">
                        بررسی پیش نیاز ها
                    </a>
                @endif
            </div>
        </div>
        <script>
            switch_theme();
        </script>
    </div>
</div>

</html>
