<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ in_array(app()->getLocale(), config('app.locales_rtl', [])) ? 'rtl' : 'ltr' }}">
<head>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles

    @if(\App\Helpers\Configs::get('theme_color' , '#ffffff') != '#ffffff')
        @include('layouts.styles')
    @endif

    {!! \App\Helpers\Configs::get('custom_head_content') !!}
</head>
<body x-data="{ShowMobileBottomBar: true , ShowMobileTopBar: true}"
      class="bg-white dark:bg-slate-900 md:pt-0 pt-14 w-full overflow-x-hidden dark:text-white text-neutral-900 min-h-[100vh]">
<div id="over_layer" onclick="hide_side_menu()"

     style="z-index: 49; position: fixed; top: 0; left: 0; width: 100%; height: 100%; cursor: pointer;" class="hidden bg-slate-900/25 animate__animated animate__faster"></div>
<div
     x-data="{ show_profile: false , show_search: false , show_searchBar: false , grid: $persist(true) , localeSwitcher: false , modalOpen: false}"

     x-transition class="flex w-full max-w-full flex-row items-start align-middle overflow-x-hidden font-light">
    <div id="sidebar" style="z-index: 50"
         class="fixed flex-col hidden md:w-64 w-72 lg:w-72 xl:w-80 h-full px-3 shadow-2xl dark:bg-[#1e293bba] md:flex dark:text-white dark:shadow-gray-800 md:shadow-none md:bg-white z-50 print:hidden animate__animated animate__faster bg-white dark:bg-slate-900 scrollbar-hide"
    >
        <div class="md:h-[4.5rem] z-50">
            @include('layouts.site_logo')
        </div>

        @if(\App\Helpers\Configs::get('Multilingual_module' , 0) && \App\Helpers\Tools::isMobile())
            @include('multilingual::livewire.multilingual_switch_btn')
        @endif

        @livewire('listing::widgets.sidebar')

    </div>
    <div

        id="sidebar_container"
         class="min-w-0 flex-1 rtl:md:pr-64 ltr:md:pl-64 ltr:md:pl-64 rtl:lg:pr-72 ltr:lg:pl-72 ltr:lg:pl-72 rtl:xl:pr-80 ltr:xl:pl-80 ltr:xl:pl-80 align-middle items-center dark:bg-slate-900 dark:bg-slate-900">
        <div id="nav-bar" style="z-index: 60" x-show="ShowMobileTopBar === true"
             class="dark:bg-gray-800/80 bg-white/80 backdrop-blur-xl px-2
             md:backdrop-blur-none
             md:bg-white md:dark:bg-slate-900
             flex w-full max-w-full flex-row items-center align-middle content-center bg-white top-0 fixed md:relative shadow-lg md:shadow-none animate__animated animate__faster justify-around py-2 isolate">
            <p id="userName" class="text-md dark:text-neutral-600 hidden text-neutral-400 me-2"
               x-transition
            >
                {{ \App\Helpers\Configs::get('site_name' , 'YourSiteName') }}
            </p>

            <label class="swap swap-rotate md:ms-0 me-auto pr-0 z-50 dark:text-white text-neutral-700 right-0"
                   :class="show_searchBar ? 'hidden' : ''"
            >
                <input id="burger" type="checkbox" class="hidden"/>
                <svg class="w-10 h-10 me-1 ms-auto fill-current swap-off dark:text-white md:hidden" viewBox="0 0 24 24"
                     fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCurrentColorarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCurrentColorarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCurrentColorarrier">
                        <path d="M5 9H13H19M5 15H19" stroke="CurrentColor" stroke-width="1"
                              stroke-linecap="round"></path>
                    </g>
                </svg>
                <svg class="w-10 h-10 me-1 ms-auto fill-current swap-on dark:text-white md:hidden" viewBox="0 0 24 24"
                     fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <rect width="24" height="24" fill="none"></rect>
                        <path d="M7 17L16.8995 7.10051" stroke="CurrentColor" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                        <path d="M7 7.00001L16.8995 16.8995" stroke="CurrentColor" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </label>

            <div class="min-w-0 flex-auto md:flex-1 "
                 :class="show_searchBar ? '' : 'md:block'">
                @livewire('listing::widgets.search-widget')
            </div>

            @include('listing::layouts.header_items')

            <div class="ms-auto hidden md:block"
                 :class="show_searchBar ? 'hidden' : ''" x-transition>
                @livewire('widgets.profile_widget')
            </div>
        </div>

        <script>
            switch_theme();
        </script>

        <div id="real_body"

             style="max-width: 100%"
              class="bg-slate-100 relative w-full max-w-full overflow-x-hidden dark:bg-slate-900 rtl:rounded-tr-2xl ltr:rounded-tl-2xl container dark:text-neutral-900 dark:bg-slate-900 font-light">

            <div x-show="show_profile === true || show_search === true || localeSwitcher === true || modalOpen === true"
                 class="dark:bg-slate-900/50 bg-slate-900/25 rtl:rounded-tr-2xl ltr:rounded-tl-2xl backdrop-blur-md"
                 @click="show_search = false , show_searchBar = false, modalOpen = false"
                 style="z-index: 15; position: absolute; top: 0; left: 0; width: 100%; height: 100%; cursor: pointer; display: none"></div>

            <div class="min-h-16">
                <div id="main_container"
                     class="min-w-0 w-full max-w-full rtl:rounded-tr-2xl ltr:rounded-tl-2xl sm:rounded-tr-3xl md:rounded-tr-2xl p-4 md:p-6 min-h-[calc(100vh-64px)] dark:text-white dark:bg-slate-800"
                     wire:ignore.self>

                    @include('listing::components.errors')

                    <div class="min-w-0 max-w-full overflow-x-hidden" id="dashboard_body">
                        @yield('dashboard_content') {{ $slot ?? null }}
                    </div>

                    @include('components.copyrights')

                    @include('components.footer_social_links')

                    @include('components.footer_licenses')

                    @if(\App\Helpers\Configs::get('show_stats_in_footer' , 0))
                        @livewire('listing::widgets.visit-stats-widget')
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>


@include('layouts.mobileBars')


@persist('footer')
<div class="h-14 md:hidden"></div>

@endpersist

@include('layout.scripts')

@include('widgets.android_app_download')

<script>
    window.addEventListener('info', event => {
        Swal.fire({
            scrollbarPadding: false,
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            icon: 'info',
            text: event.detail.message,
            customClass: {
                popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                confirmButton: "bg-blue-500",
            },
            confirmButtonText: '@lang('ui.confirm')',
            showCloseButton: true
        })
    });

    window.addEventListener('success', event => {
        Swal.fire({
            showConfirmButton: false,
            scrollbarPadding: false,
            timer: 3000,
            timerProgressBar: true,
            icon: 'success',
            text: event.detail.message,
            customClass: {
                popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                confirmButton: "bg-blue-500",
            },
            confirmButtonText: '@lang('ui.confirm')',
            showCloseButton: true
        })
    });

    function modal_search() {
        var text = document.getElementById("modal_search").value;
        var modal_items = document.querySelectorAll("#modal_items button");
        for (var i = 0; i < modal_items.length; i++) {
            var link = modal_items[i];
            if (link.textContent.toLowerCase().includes(text.toLowerCase())) {
                link.style.display = "block";
            } else {
                link.style.display = "none";
            }
        }
    }

</script>

<script>
    document.addEventListener('livewire:navigated', () => {
        if (typeof recognition !== 'undefined' && recognition) {
            recognition.stop();
        }
    });
</script>

@if(!\App\Helpers\Configs::get('allow_like' , 1))
    <style>
        .like_btn {
            display: none !important;
        }
    </style>
@endif


@if(\App\Helpers\Configs::get('OpeningHours_module') && \App\Helpers\Configs::get('OpeningHours_label' , 1))
    <style>
        #home_items_box .archive_ad_price {
            margin-right: 0.2rem;
        }
    </style>
@endif

@include('layouts.global_footer_codes')

</body>
</html>
