<head>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
    <title>@lang('ui.page_not_found')</title>
</head>
<body class="bg-slate-100 text-sm dark:bg-gray-800">
<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-800">
    <div
        class="px-6 py-4 bg-white dark:bg-slate-700 from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">
            <svg class="size-10 mx-auto mb-4 text-blue-500" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path d="M2 8L8 10" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M6 4L8 7" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5"
                          d="M11 6.56252L14.7001 2.93755C16.1597 1.50753 18.7629 1.73938 20.5145 3.4554C22.266 5.17142 22.5027 7.72176 21.043 9.15178L18.1358 12"
                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path opacity="0.5"
                          d="M15 15.5866L10.9653 20.001C9.57254 21.5247 7.0887 21.2777 5.41744 19.4492C3.74618 17.6207 3.52038 14.9032 4.91309 13.3795L6.17395 12"
                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </g>
            </svg>
            <span class="text-neutral-700 dark:text-white">
                @lang('ui.page_not_found')
                </span>

            @if(auth()->check() && auth()->user()->is_admin)
                <hr class="my-4 w-[80%] mx-auto opacity-50">
                <span class="font-mono text-xs text-rose-500">{{ url()->current() }}</span>
            @endif
            <hr class="my-4 w-[80%] mx-auto opacity-50">

            <a href="/" class="text-sm text-blue-500 block bg-blue-500/20 py-2 rounded-lg text-center">
                @lang('ui.home')
            </a>
        </div>
        <script>
            switch_theme();
        </script>
    </div>
</div>
