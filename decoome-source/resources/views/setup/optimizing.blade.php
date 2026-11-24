<head>
    <title>
        please wait ...
    </title>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
</head>
<body class="bg-slate-100 text-sm dark:bg-gray-800">
<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-800">
    <div
        class="px-6 py-4 bg-white dark:bg-slate-700 from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">
            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                 class="hds-flight-icon--animation-loading size-10 animate-spin mx-auto mb-8 text-green-500">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <g fill="CurrentColor" fill-rule="evenodd" clip-rule="evenodd">
                        <path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                              opacity=".2"></path>
                        <path
                            d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                    </g>
                </g>
            </svg>
            <span class="text-neutral-700 dark:text-white">
            لطفا صبر کنید
            </span>
        </div>

        <script>
            switch_theme();
        </script>

        <script>
            setTimeout(function () {
                window.location.href = '{{ $route ?? 'settings' }}';
            }, 1000);
        </script>
    </div>
</div>