<meta charset="UTF-8">
{!! SEOMeta::generate() !!}
{!! OpenGraph::generate() !!}
{!! Twitter::generate() !!}
{!! JsonLd::generate() !!}
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
<meta name="color-scheme" content="light dark">
<meta name="google" content="notranslate"/>
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="{{ \App\Helpers\Configs::get('site_name') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.json">
@if(app()->getLocale() == 'fa' || app()->getLocale() == 'ar')
    <link href="/assets/css/fonts.css?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}" rel="stylesheet"
          type="text/css">
    <style>
        * {
            font-family: YekanBakh, iransans, iranyekan, IRANYekanX, IRANSansX, serif !important;
            -moz-font-feature-settings: "ss02";
            -webkit-font-feature-settings: "ss02";
            font-feature-settings: "ss02";
        }


    </style>
@else
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.fontcdn.ir/css/Vazirmatn.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Vazirmatn', 'Roboto', sans-serif;
        }
    </style>
@endif
<meta name="msapplication-TileImage"
      content="/storage/photos/pwa/16x16.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"/>
<link rel="icon" href="/storage/photos/pwa/32x32.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"
      sizes="32x32"/>
<link rel="icon" href="/storage/photos/pwa/192x192.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"
      sizes="192x192"/>
<link rel="apple-touch-icon"
      href="/storage/photos/pwa/180x180.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"/>

<meta name="theme-color" media="(prefers-color-scheme: light)"
      content="{{ \App\Helpers\Configs::get('theme_color_dark_light' , '#FFFFFF') }}">

<meta name="theme-color" media="(prefers-color-scheme: dark)"
      content="{{ \App\Helpers\Configs::get('theme_color_dark' , '#0F172A') }}">
<meta name="mobile-web-app-capable" content="yes">
@php \App\Helpers\Configs::get('custom_head_content' , '') @endphp
{!! \App\Helpers\Configs::get('google_verify_meta_tag' , '') !!}
@vite(['resources/css/vendor.css', 'resources/css/components.css', 'resources/css/app.css'])
<link href="/assets/css/custom.css?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"
      rel="stylesheet" type="text/css">
<script>
    function switch_theme() {
        document.documentElement.classList.toggle(
            "dark",
            localStorage.currentTheme === "dark" ||
            (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches),
        );
    }

    // Detect Safari ( i hate safari ... O_o )
    var isSafari = navigator.vendor && navigator.vendor.indexOf('Apple') > -1 &&
        navigator.userAgent &&
        navigator.userAgent.indexOf('CriOS') == -1 &&
        navigator.userAgent.indexOf('FxiOS') == -1;

    // Service worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/assets/js/service-worker.js?v={{ \App\Helpers\Configs::get('ASSETS_VERSION') }}');
        });
    }

</script>

@if(\App\Helpers\Configs::get('darkMode' , 'light') == 'light')
    <script>
        if (!localStorage.getItem('_x_ui_theme') && !localStorage.getItem('theme') && !localStorage.getItem('currentTheme')) {
            localStorage.setItem('_x_ui_theme', '"light"');
            localStorage.theme = "light";
            localStorage.currentTheme = "light";
        }
    </script>
@elseif(\App\Helpers\Configs::get('darkMode') == 'dark')
    <script>
        if (!localStorage.getItem('_x_ui_theme') && !localStorage.getItem('theme') && !localStorage.getItem('currentTheme')) {
            localStorage.setItem('_x_ui_theme', '"dark"');
            localStorage.theme = "dark";
            localStorage.currentTheme = "dark";
        }
    </script>
@endif


<script src="/assets/js/sweetalert2@11.js"></script>
<style>
    #nprogress .bar {
        position: fixed !important;
    }

    .nprogress-custom-parent {
        overflow: visible !important;
    }


    .light-skeleton {
        animation: light-skeleton-loading 1s linear infinite alternate;
    }

    @keyframes light-skeleton-loading {
        0% {
            background-color: rgb(255, 255, 255);
        }
        100% {
            background-color: rgba(255, 255, 255, 0.5);
        }
    }

    .dark-skeleton {
        animation: dark-skeleton-loading 1s linear infinite alternate;
    }

    @keyframes dark-skeleton-loading {
        0% {
            background-color: #1e293b;
        }
        100% {
            background-color: #0F172A;
        }
    }

    html, body {
        overflow-x: hidden !important;
    }

    #main_container,
    #dashboard_body,
    .container {
        overflow-x: hidden !important;
    }

    body {
        width: 100%;
        position: relative;
    }

    svg {
        max-height: 300px;
    }

</style>

@stack('scripts')
