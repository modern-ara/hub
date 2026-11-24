<head>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
</head>
<body class="text-sm bg-slate-900">

<div
    class="relative flex justify-center items-center min-h-screen bg-gradient-to-b from-slate-900 to-black">
    <div
        class="px-6 py-4 bg-gray-800 from-gray-700/50 via-transparent rounded-lg shadow-lg shadow-slate-600/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">
            @if(\App\Helpers\Configs::get('has_custom_logo') || (\App\Helpers\Configs::get('websiteLifetime') ?? 1) > 20)
                <div class="mb-6">
                    @if(\App\Helpers\Configs::get('has_dark_logo' ,0))

                        <img alt="website-logo"
                             src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                             class="logo-desktop my-auto max-w-60 mx-auto mt-5 block mb-5 dark:hidden"
                             style="max-height:45px;"
                             wire:ignore>

                        <img id="logo-desktop" alt="website-logo"
                             src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                             class="logo-desktop hidden my-auto max-w-60 mx-auto mt-5 dark:block mb-5"
                             style="max-height:45px;"
                             wire:ignore>

                    @else
                        <img id="logo-desktop" alt="website-logo"
                             src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                             class="logo-desktop hidden my-auto max-w-60 mx-auto mt-5 block mb-5"
                             style="max-height:45px;"
                             wire:ignore>
                    @endif
                </div>
            @endif
        </div>

        <div class="text-white/80 md:text-md md:font-medium block">
            @lang('settings.site_is_in_maintenance_mode_return_back_later')
        </div>

    </div>
    <script>
        document.documentElement.classList.toggle(
            "dark",
            localStorage.currentTheme === "dark" ||
            (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches),
        );
    </script>
</div>
