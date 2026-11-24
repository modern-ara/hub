<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! SEO::generate() !!}
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
    {!! \App\Helpers\Configs::get('custom_head_content') !!}
</head>
<body
    class="dark:bg-gradient-to-br dark:from-[#1e293b] dark:via-[#24415d] dark:to-[#1e293b] bg-[linear-gradient(80deg,_rgba(241,245,249,1)_0%,_rgba(241,245,249,1)_24%,_rgba(248,248,255,1)_29%,_rgba(232,240,255,1)_56%,_rgba(241,245,249,1)_70%,_rgba(241,245,249,1)_83%,_rgba(241,245,249,1)_100%)]">
@yield('dashboard_content')
<div class="container mx-auto">
    {{ $slot }}
    @livewireScripts
</div>
<script>
    switch_theme();
</script>
</body>
