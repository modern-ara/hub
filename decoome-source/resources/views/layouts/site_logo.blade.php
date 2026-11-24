@persist('logo')
<a href="{{ route('home') }}" wire:navigate.hover>
    @if(\App\Helpers\Configs::get('has_dark_logo' ,0))

        <img alt="website-logo"
             src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
             class="logo-desktop hidden my-auto max-w-60 mx-auto mt-5 md:block mb-5 dark:hidden"
             style="max-height:45px;"
             wire:ignore>

        <img id="logo-desktop" alt="website-logo"
             src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
             class="logo-desktop hidden my-auto max-w-60 mx-auto mt-5 dark:md:block mb-5"
             style="max-height:45px;"
             wire:ignore>

    @else
        <img id="logo-desktop" alt="website-logo"
             src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
             class="logo-desktop hidden my-auto max-w-60 mx-auto mt-5 md:block mb-5"
             style="max-height:45px;"
             wire:ignore>
    @endif
</a>
@endpersist
