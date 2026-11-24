@if(\App\Helpers\Configs::get('has_dark_logo'))
    <a href="{{ route('home') }}" wire:navigate.hover>
        <img
            src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
            :class="show_searchBar ? 'hidden' : ''"
            class="mx-auto block dark:hidden md:hidden md:dark:hidden max-h-14 flex-1 logo-mobile"
            style="max-width: 70%"
            alt="LOGO">
    </a>

    <a href="{{ route('home') }}" wire:navigate.hover>
        <img
            src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
            :class="show_searchBar ? 'hidden md:hidden' : 'dark:block'"
            class="mx-auto hidden  md:hidden md:dark:hidden max-h-14 flex-1 logo-mobile-dark"
            style="max-width: 70%"
            alt="LOGO">
    </a>

@else
    <a href="{{ route('home') }}" wire:navigate.hover><img
            src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
            :class="show_searchBar ? 'hidden' : ''"
            class="mx-auto md:hidden max-h-14 flex-1 logo-mobile" style="max-width: 70%"
            alt="LOGO"></a>
@endif
