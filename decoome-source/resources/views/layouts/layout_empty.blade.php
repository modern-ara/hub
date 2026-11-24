<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! SEO::generate() !!}
    @include('layouts.default_meta_tags')
    @yield('head')
</head>
<body>
@yield('content')
<div class="h-10  md:hidden"></div>
<script src="/assets/js/scripts.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
@livewireScripts
</body>