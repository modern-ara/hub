<head>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
    <title>Access denied !</title>
</head>
<body class="bg-slate-100 text-sm dark:bg-gray-800">
<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-800">
    <div
        class="px-6 py-4 bg-white dark:bg-slate-700 from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">
            <svg class="size-10 mx-auto mb-4 text-rose-500" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16Z"
                        stroke="CurrentColor" stroke-width="1.5"></path>
                    <circle opacity="0.5" cx="12" cy="16" r="2" stroke="CurrentColor" stroke-width="1.5"></circle>
                    <path opacity="0.5" d="M6 10V8C6 4.68629 8.68629 2 12 2C15.3137 2 18 4.68629 18 8V10"
                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </g>
            </svg>
            <span class="text-rose-500 dark:text-white">
                @lang('ui.403_error')
                </span>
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
