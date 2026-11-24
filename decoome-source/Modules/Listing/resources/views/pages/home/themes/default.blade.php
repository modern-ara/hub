@php
    $defaultHomepageOrder = [
        'hero',
        'categories',
        'stories',
        'sliders',
        'special_ads',
        'auctions',
        'listings',
        'home_content',
        'latest_posts',
        'faq',
    ];
    $savedHomepageOrder = json_decode(
        \App\Helpers\Configs::get('homepage_items_order', '[]'),
        true
    );
    $savedHomepageOrder = is_array($savedHomepageOrder)
        ? array_values(array_unique(array_intersect($savedHomepageOrder, $defaultHomepageOrder)))
        : [];
    $homepageOrder = array_flip(array_merge(
        $savedHomepageOrder,
        array_diff($defaultHomepageOrder, $savedHomepageOrder)
    ));
@endphp

<div>
    <div class="flex flex-col gap-4"
         x-data="{ show_categories : false , search : false, show_searchBar : false }">
        <style>
            select, option {
                font: -moz-pull-down-menu;
            }
        </style>

        <div class="rounded-2xl bg-center bg-cover dark:text-white container mx-auto"
             style="order: {{ $homepageOrder['hero'] }}"
             wire:ignore.self>
            @if(file_exists(base_path('resources/views/custom/hero.blade.php')))
                @include('custom.hero')
                @if(\App\Helpers\Tools::isMobile())
                    @if(\App\Helpers\Configs::get('mobile_home_slides_count' , 0))
                        @livewire('sliders.home-slider')
                    @endif
                @else
                    @if(\App\Helpers\Configs::get('home_slides_count' , 0))
                        @livewire('sliders.home-slider')
                    @endif
                @endif
            @else
                <div class="rounded-2xl bg-opacity-25">

                    @include('layouts.site_logo_mobile')

                    <h1 id="site_name"
                        class="font-semibold text-center text-2xl md:text-3xl lg:text-xl mb-4 hidden md:block">
                        @configs('site_name')
                        @if($this->city_name)
                            - {{ $this->city_name }}
                        @endif
                    </h1>
                    <h2 id="site_slogan"
                        class="text-center text-lg md:text-lg mb-4 ">{{ App\Helpers\Configs::get('site_slogan') }}</h2>
                    <div class=" font-medium mx-auto text-neutral-950 mt-2">
                    </div>
                </div>
            @endif
        </div>

        @php
            $featureBoxItems = json_decode(\App\Helpers\Configs::get('homepage_feature_box', '[]'), true);
        @endphp

        <div style="order: {{ $homepageOrder['categories'] }}">
            @if(file_exists(base_path('resources/views/custom/featureBox.blade.php')))
                @include('custom.featureBox')
            @elseif(count($featureBoxItems))
                @include('components.featureBoxItems')
            @else
                @if(((!\App\Helpers\Tools::isMobile() || \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image') && (!\App\Helpers\Configs::get('categories_in_side_bar' , 0))) || (\App\Helpers\Tools::isMobile() && \App\Helpers\Configs::get('homeScreen_Categories_style' , 'horizontal') == 'grid'))
                    <div id="category_buttons"
                         @class([
                                    'p-1 gap-4 font-medium dark:text-neutral-200 text-center container mx-auto items-stretch justify-center align-middle text-xs scrollbar-hide',
                                    'grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10' => \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'svg',
                                    'flex items-center flex-row align-center justify-center flex-wrap' => \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image'
                                    ])
                         x-show="show_categories !== true">

                        @php
                            if (\App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'svg'){
                                $box_styles = 'size-16 p-4 dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white/70 hover:bg-white duration-100 ';
                            } else{
                                $box_styles = 'size-24 p-1';
                            }
                        @endphp

                        @foreach($main_cats as $main_cat)
                            <a href="{{ route('showMainCategoryCountry' , ['MainCategory' => $main_cat]) }}"
                               wire:navigate
                               x-data="{ categoryVisible: false }"
                               x-init="$nextTick(() => setTimeout(() => categoryVisible = true, {{ min($loop->index, 11) * 35 }}))"
                               :class="categoryVisible ? 'opacity-100' : 'opacity-0'"
                               class="transition-opacity duration-150">
                                <div
                                    class="mb-2 {{ $box_styles }} rounded-2xl mx-auto block hover:font-semibold">
                                    @if($main_cat->image_link && \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image')
                                        <img src="{{ '/storage/' . ($main_cat->image_link) }}"
                                             class="size-24 mx-auto max-w-24">
                                    @elseif($main_cat->svg)
                                        {!! str_replace(['size-8' , 'my-2' , ' opacity-50'] , '' , $main_cat->svg) !!}
                                    @else
                                        <svg class="mx-auto block opacity-50" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M5.5 15.5C5.5 14.5572 5.5 14.0858 5.79289 13.7929C6.08579 13.5 6.55719 13.5 7.5 13.5H8.5C9.44281 13.5 9.91421 13.5 10.2071 13.7929C10.5 14.0858 10.5 14.5572 10.5 15.5V16.5C10.5 17.4428 10.5 17.9142 10.2071 18.2071C9.91421 18.5 9.44281 18.5 8.5 18.5C7.08579 18.5 6.37868 18.5 5.93934 18.0607C5.5 17.6213 5.5 16.9142 5.5 15.5Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path
                                                    d="M5.5 8.5C5.5 7.08579 5.5 6.37868 5.93934 5.93934C6.37868 5.5 7.08579 5.5 8.5 5.5C9.44281 5.5 9.91421 5.5 10.2071 5.79289C10.5 6.08579 10.5 6.55719 10.5 7.5V8.5C10.5 9.44281 10.5 9.91421 10.2071 10.2071C9.91421 10.5 9.44281 10.5 8.5 10.5H7.5C6.55719 10.5 6.08579 10.5 5.79289 10.2071C5.5 9.91421 5.5 9.44281 5.5 8.5Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path
                                                    d="M13.5 15.5C13.5 14.5572 13.5 14.0858 13.7929 13.7929C14.0858 13.5 14.5572 13.5 15.5 13.5H16.5C17.4428 13.5 17.9142 13.5 18.2071 13.7929C18.5 14.0858 18.5 14.5572 18.5 15.5C18.5 16.9142 18.5 17.6213 18.0607 18.0607C17.6213 18.5 16.9142 18.5 15.5 18.5C14.5572 18.5 14.0858 18.5 13.7929 18.2071C13.5 17.9142 13.5 17.4428 13.5 16.5V15.5Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path
                                                    d="M13.5 7.5C13.5 6.55719 13.5 6.08579 13.7929 5.79289C14.0858 5.5 14.5572 5.5 15.5 5.5C16.9142 5.5 17.6213 5.5 18.0607 5.93934C18.5 6.37868 18.5 7.08579 18.5 8.5C18.5 9.44281 18.5 9.91421 18.2071 10.2071C17.9142 10.5 17.4428 10.5 16.5 10.5H15.5C14.5572 10.5 14.0858 10.5 13.7929 10.2071C13.5 9.91421 13.5 9.44281 13.5 8.5V7.5Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <path opacity="0.5"
                                                      d="M22 14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22"
                                                      stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round"></path>
                                                <path opacity="0.5"
                                                      d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14"
                                                      stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round"></path>
                                                <path opacity="0.5"
                                                      d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2 4.34315 2 6.22876 2 10"
                                                      stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round"></path>
                                                <path opacity="0.5"
                                                      d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 6.22876 22 10"
                                                      stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round"></path>
                                            </g>
                                        </svg>
                                    @endif
                                </div>
                                {{ $main_cat->name  }}
                            </a>
                        @endforeach
                    </div>
                @elseif(\App\Helpers\Tools::isMobile())
                    <div class="relative overflow-x-scroll max-w-full w-full block scrollbar-hide my-2"
                         x-show="show_categories !== true">
                        <div
                            class="max-w-full mx-auto shadow-xl min-w-0 dark:highlight-white/5 w-full grid overflow-y-hidden scrollbar-hide">
                            <div
                                class="overflow-x-auto flex w-full flex-row overflow-y-hidden gap-4 justify-start scrollbar-hide">
                                @foreach($main_cats as $main_cat)
                                    <a class="dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white py-2 hover:bg-white duration-100 w-auto shrink-0 px-4 rounded-full flex flex-row align-middle justify-center items-center transition-opacity duration-150"
                                       href="{{ route('showMainCategoryCountry' , ['MainCategory' => $main_cat]) }}"
                                       wire:navigate
                                       x-data="{ categoryVisible: false }"
                                       x-init="$nextTick(() => setTimeout(() => categoryVisible = true, {{ min($loop->index, 11) * 35 }}))"
                                       :class="categoryVisible ? 'opacity-100' : 'opacity-0'">

                                        @if($main_cat->image_link)
                                            <img src="{{ '/storage/' . ($main_cat->image_link) }}"
                                                 class="size-6 me-2">
                                        @elseif($main_cat->svg)
                                            {!! str_replace(['size-8 mx-auto block my-2 opacity-50'] , 'inline size-6 me-2' , $main_cat->svg) !!}
                                        @else
                                            <svg class="inline opacity-50 size-6 me-2" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M5.5 15.5C5.5 14.5572 5.5 14.0858 5.79289 13.7929C6.08579 13.5 6.55719 13.5 7.5 13.5H8.5C9.44281 13.5 9.91421 13.5 10.2071 13.7929C10.5 14.0858 10.5 14.5572 10.5 15.5V16.5C10.5 17.4428 10.5 17.9142 10.2071 18.2071C9.91421 18.5 9.44281 18.5 8.5 18.5C7.08579 18.5 6.37868 18.5 5.93934 18.0607C5.5 17.6213 5.5 16.9142 5.5 15.5Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M5.5 8.5C5.5 7.08579 5.5 6.37868 5.93934 5.93934C6.37868 5.5 7.08579 5.5 8.5 5.5C9.44281 5.5 9.91421 5.5 10.2071 5.79289C10.5 6.08579 10.5 6.55719 10.5 7.5V8.5C10.5 9.44281 10.5 9.91421 10.2071 10.2071C9.91421 10.5 9.44281 10.5 8.5 10.5H7.5C6.55719 10.5 6.08579 10.5 5.79289 10.2071C5.5 9.91421 5.5 9.44281 5.5 8.5Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M13.5 15.5C13.5 14.5572 13.5 14.0858 13.7929 13.7929C14.0858 13.5 14.5572 13.5 15.5 13.5H16.5C17.4428 13.5 17.9142 13.5 18.2071 13.7929C18.5 14.0858 18.5 14.5572 18.5 15.5C18.5 16.9142 18.5 17.6213 18.0607 18.0607C17.6213 18.5 16.9142 18.5 15.5 18.5C14.5572 18.5 14.0858 18.5 13.7929 18.2071C13.5 17.9142 13.5 17.4428 13.5 16.5V15.5Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M13.5 7.5C13.5 6.55719 13.5 6.08579 13.7929 5.79289C14.0858 5.5 14.5572 5.5 15.5 5.5C16.9142 5.5 17.6213 5.5 18.0607 5.93934C18.5 6.37868 18.5 7.08579 18.5 8.5C18.5 9.44281 18.5 9.91421 18.2071 10.2071C17.9142 10.5 17.4428 10.5 16.5 10.5H15.5C14.5572 10.5 14.0858 10.5 13.7929 10.2071C13.5 9.91421 13.5 9.44281 13.5 8.5V7.5Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path opacity="0.5"
                                                          d="M22 14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22"
                                                          stroke="CurrentColor" stroke-width="1.5"
                                                          stroke-linecap="round"></path>
                                                    <path opacity="0.5"
                                                          d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14"
                                                          stroke="CurrentColor" stroke-width="1.5"
                                                          stroke-linecap="round"></path>
                                                    <path opacity="0.5"
                                                          d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2 4.34315 2 6.22876 2 10"
                                                          stroke="CurrentColor" stroke-width="1.5"
                                                          stroke-linecap="round"></path>
                                                    <path opacity="0.5"
                                                          d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 6.22876 22 10"
                                                          stroke="CurrentColor" stroke-width="1.5"
                                                          stroke-linecap="round"></path>
                                                </g>
                                            </svg>
                                        @endif
                                        {{ $main_cat->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        @if(\App\Helpers\Configs::get('stories_count' , 0))
            <div x-show="search !== true"
                 style="order: {{ $homepageOrder['stories'] }}">
                @livewire('widgets.stories')
            </div>
        @endif

        <div style="order: {{ $homepageOrder['sliders'] }}">
            @if(\App\Helpers\Tools::isMobile())
                @if(\App\Helpers\Configs::get('mobile_home_slides_count' , 0))
                    @livewire('sliders.home-slider')
                @endif
            @else
                @if(\App\Helpers\Configs::get('home_slides_count' , 0))
                    @livewire('sliders.home-slider')
                @endif
            @endif
        </div>


        @if(\App\Helpers\Configs::get('allow_special_ads' , 1) && \App\Helpers\Configs::get('show_special_ads_widget' , 1) && \App\Helpers\Configs::get('special_ads_count' , 0))
            <div style="order: {{ $homepageOrder['special_ads'] }}">
                @livewire('listing::widgets.SpecialAdsWidget')
            </div>
        @endif


        @if(\App\Helpers\Configs::get('Auction_module' , 0))
            <div style="order: {{ $homepageOrder['auctions'] }}">
                <livewire:auction::widgets.auction-ads-widget lazy="on-load"/>
            </div>
        @endif

        <div class="container mx-auto" style="order: {{ $homepageOrder['listings'] }}">
            <div>
                <div>
                    @if(false)
                        <div class="mx-auto mb-2 gap-4 items-center justify-center flex flex-row"
                             x-show="search !== true">
                            <button x-tooltip="'@lang('ui.list_view')'"
                                    :class="!grid ? 'text-blue-700 dark:text-blue-500' : 'text-neutral-400 dark:text-neutral-600'"
                                    x-on:click="grid = false">
                                <svg class="size-6 xl:inline-block shadow-none hidden" viewBox="0 0 24 24"
                                     fill="none"
                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M3 6.5C3 8.05556 3.5 9.41667 4 9.61111C4.5 9.80556 8 10 12 10C16 10 19.5 9.80555 20 9.61111C20.5 9.41667 21 8.05556 21 6.5C21 4.94444 20.5 3.58333 20 3.38889C19.5 3.19444 16 3 12 3C8 3 4.5 3.19444 4 3.38889C3.5 3.58333 3 4.94444 3 6.5Z"
                                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path
                                            d="M3 17.5C3 19.0556 3.5 20.4167 4 20.6111C4.5 20.8056 8 21 12 21C16 21 19.5 20.8056 20 20.6111C20.5 20.4167 21 19.0556 21 17.5C21 15.9444 20.5 14.5833 20 14.3889C19.5 14.1944 16 14 12 14C8 14 4.5 14.1944 4 14.3889C3.5 14.5833 3 15.9444 3 17.5Z"
                                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                            </button>
                            <button x-tooltip="'@lang('ui.grid_view')'"
                                    :class="grid ? 'text-blue-700 dark:text-blue-500' : 'text-neutral-400 dark:text-neutral-600'"
                                    x-on:click="grid = true">
                                <svg class="size-6 xl:inline-block shadow-none hidden" viewBox="0 0 24 24"
                                     fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                              d="M5.3783 2C5.3905 2 5.40273 2 5.415 2L7.62171 2C8.01734 1.99998 8.37336 1.99996 8.66942 2.02454C8.98657 2.05088 9.32336 2.11052 9.65244 2.28147C10.109 2.51866 10.4813 2.89096 10.7185 3.34757C10.8895 3.67665 10.9491 4.01343 10.9755 4.33059C11 4.62664 11 4.98265 11 5.37828V7.62172C11 8.01735 11 8.37337 10.9755 8.66942C10.9491 8.98657 10.8895 9.32336 10.7185 9.65244C10.4813 10.109 10.109 10.4813 9.65244 10.7185C9.32336 10.8895 8.98657 10.9491 8.66942 10.9755C8.37337 11 8.01735 11 7.62172 11H5.37828C4.98265 11 4.62664 11 4.33059 10.9755C4.01343 10.9491 3.67665 10.8895 3.34757 10.7185C2.89096 10.4813 2.51866 10.109 2.28147 9.65244C2.11052 9.32336 2.05088 8.98657 2.02454 8.66942C1.99996 8.37336 1.99998 8.01734 2 7.62171L2 5.415C2 5.40273 2 5.3905 2 5.3783C1.99998 4.98266 1.99996 4.62664 2.02454 4.33059C2.05088 4.01343 2.11052 3.67665 2.28147 3.34757C2.51866 2.89096 2.89096 2.51866 3.34757 2.28147C3.67665 2.11052 4.01343 2.05088 4.33059 2.02454C4.62664 1.99996 4.98266 1.99998 5.3783 2ZM4.27752 4.05297C4.27226 4.05488 4.27001 4.05604 4.26952 4.0563C4.17819 4.10373 4.10373 4.17819 4.0563 4.26952C4.05604 4.27001 4.05488 4.27226 4.05297 4.27752C4.05098 4.28299 4.04767 4.29312 4.04372 4.30961C4.03541 4.34427 4.02554 4.40145 4.01768 4.49611C4.00081 4.69932 4 4.9711 4 5.415V7.585C4 8.02891 4.00081 8.30068 4.01768 8.5039C4.02554 8.59855 4.03541 8.65574 4.04372 8.6904C4.04767 8.70688 4.05098 8.71701 4.05297 8.72249C4.05488 8.72775 4.05604 8.72999 4.0563 8.73049C4.10373 8.82181 4.17819 8.89627 4.26952 8.94371C4.27001 8.94397 4.27226 8.94513 4.27752 8.94704C4.28299 8.94903 4.29312 8.95234 4.30961 8.95629C4.34427 8.96459 4.40145 8.97446 4.49611 8.98232C4.69932 8.9992 4.9711 9 5.415 9H7.585C8.02891 9 8.30068 8.9992 8.5039 8.98232C8.59855 8.97446 8.65574 8.96459 8.6904 8.95629C8.70688 8.95234 8.71701 8.94903 8.72249 8.94704C8.72775 8.94513 8.72999 8.94397 8.73049 8.94371C8.82181 8.89627 8.89627 8.82181 8.94371 8.73049C8.94397 8.72999 8.94513 8.72775 8.94704 8.72249C8.94903 8.71701 8.95234 8.70688 8.95629 8.6904C8.96459 8.65574 8.97446 8.59855 8.98232 8.5039C8.9992 8.30068 9 8.02891 9 7.585V5.415C9 4.9711 8.9992 4.69932 8.98232 4.49611C8.97446 4.40145 8.96459 4.34427 8.95629 4.30961C8.95234 4.29312 8.94903 4.28299 8.94704 4.27752C8.94513 4.27226 8.94397 4.27001 8.94371 4.26952C8.89627 4.17819 8.82181 4.10373 8.73049 4.0563C8.72999 4.05604 8.72775 4.05488 8.72249 4.05297C8.71701 4.05098 8.70688 4.04767 8.6904 4.04372C8.65574 4.03541 8.59855 4.02554 8.5039 4.01768C8.30068 4.00081 8.02891 4 7.585 4H5.415C4.9711 4 4.69932 4.00081 4.49611 4.01768C4.40145 4.02554 4.34427 4.03541 4.30961 4.04372C4.29312 4.04767 4.28299 4.05098 4.27752 4.05297ZM16.3783 2H18.6217C19.0173 1.99998 19.3734 1.99996 19.6694 2.02454C19.9866 2.05088 20.3234 2.11052 20.6524 2.28147C21.109 2.51866 21.4813 2.89096 21.7185 3.34757C21.8895 3.67665 21.9491 4.01343 21.9755 4.33059C22 4.62665 22 4.98267 22 5.37832V7.62168C22 8.01733 22 8.37336 21.9755 8.66942C21.9491 8.98657 21.8895 9.32336 21.7185 9.65244C21.4813 10.109 21.109 10.4813 20.6524 10.7185C20.3234 10.8895 19.9866 10.9491 19.6694 10.9755C19.3734 11 19.0174 11 18.6217 11H16.3783C15.9827 11 15.6266 11 15.3306 10.9755C15.0134 10.9491 14.6766 10.8895 14.3476 10.7185C13.891 10.4813 13.5187 10.109 13.2815 9.65244C13.1105 9.32336 13.0509 8.98657 13.0245 8.66942C13 8.37337 13 8.01735 13 7.62172V5.37828C13 4.98265 13 4.62664 13.0245 4.33059C13.0509 4.01344 13.1105 3.67665 13.2815 3.34757C13.5187 2.89096 13.891 2.51866 14.3476 2.28147C14.6766 2.11052 15.0134 2.05088 15.3306 2.02454C15.6266 1.99996 15.9827 1.99998 16.3783 2ZM15.2775 4.05297C15.2723 4.05488 15.27 4.05604 15.2695 4.0563C15.1782 4.10373 15.1037 4.17819 15.0563 4.26952C15.056 4.27001 15.0549 4.27226 15.053 4.27752C15.051 4.28299 15.0477 4.29312 15.0437 4.30961C15.0354 4.34427 15.0255 4.40145 15.0177 4.49611C15.0008 4.69932 15 4.9711 15 5.415V7.585C15 8.02891 15.0008 8.30068 15.0177 8.5039C15.0255 8.59855 15.0354 8.65574 15.0437 8.6904C15.0477 8.70688 15.051 8.71701 15.053 8.72249C15.0549 8.72775 15.056 8.72999 15.0563 8.73049C15.1037 8.82181 15.1782 8.89627 15.2695 8.94371C15.27 8.94397 15.2723 8.94513 15.2775 8.94704C15.283 8.94903 15.2931 8.95234 15.3096 8.95629C15.3443 8.96459 15.4015 8.97446 15.4961 8.98232C15.6993 8.9992 15.9711 9 16.415 9H18.585C19.0289 9 19.3007 8.9992 19.5039 8.98232C19.5986 8.97446 19.6557 8.96459 19.6904 8.95629C19.7069 8.95234 19.717 8.94903 19.7225 8.94704C19.7277 8.94513 19.73 8.94397 19.7305 8.94371C19.8218 8.89627 19.8963 8.82181 19.9437 8.73049C19.944 8.72999 19.9451 8.72775 19.947 8.72249C19.949 8.71701 19.9523 8.70688 19.9563 8.6904C19.9646 8.65573 19.9745 8.59855 19.9823 8.5039C19.9992 8.30068 20 8.02891 20 7.585V5.415C20 4.9711 19.9992 4.69932 19.9823 4.49611C19.9745 4.40145 19.9646 4.34427 19.9563 4.30961C19.9523 4.29312 19.949 4.28299 19.947 4.27752C19.9451 4.27226 19.944 4.27001 19.9437 4.26952C19.8963 4.17819 19.8218 4.10373 19.7305 4.0563C19.73 4.05604 19.7277 4.05488 19.7225 4.05297C19.717 4.05098 19.7069 4.04767 19.6904 4.04372C19.6557 4.03541 19.5986 4.02554 19.5039 4.01768C19.3007 4.00081 19.0289 4 18.585 4H16.415C15.9711 4 15.6993 4.00081 15.4961 4.01768C15.4015 4.02554 15.3443 4.03541 15.3096 4.04372C15.2931 4.04767 15.283 4.05098 15.2775 4.05297ZM5.37828 13H7.62172C8.01735 13 8.37337 13 8.66942 13.0245C8.98657 13.0509 9.32336 13.1105 9.65244 13.2815C10.109 13.5187 10.4813 13.891 10.7185 14.3476C10.8895 14.6766 10.9491 15.0134 10.9755 15.3306C11 15.6266 11 15.9827 11 16.3783V18.6217C11 19.0174 11 19.3734 10.9755 19.6694C10.9491 19.9866 10.8895 20.3234 10.7185 20.6524C10.4813 21.109 10.109 21.4813 9.65244 21.7185C9.32336 21.8895 8.98657 21.9491 8.66942 21.9755C8.37336 22 8.01733 22 7.62168 22H5.37832C4.98267 22 4.62665 22 4.33059 21.9755C4.01343 21.9491 3.67665 21.8895 3.34757 21.7185C2.89096 21.4813 2.51866 21.109 2.28147 20.6524C2.11052 20.3234 2.05088 19.9866 2.02454 19.6694C1.99996 19.3734 1.99998 19.0173 2 18.6217V16.3783C1.99998 15.9827 1.99996 15.6266 2.02454 15.3306C2.05088 15.0134 2.11052 14.6766 2.28147 14.3476C2.51866 13.891 2.89096 13.5187 3.34757 13.2815C3.67665 13.1105 4.01344 13.0509 4.33059 13.0245C4.62664 13 4.98265 13 5.37828 13ZM4.27752 15.053C4.27226 15.0549 4.27001 15.056 4.26952 15.0563C4.17819 15.1037 4.10373 15.1782 4.0563 15.2695C4.05604 15.27 4.05488 15.2723 4.05297 15.2775C4.05098 15.283 4.04767 15.2931 4.04372 15.3096C4.03541 15.3443 4.02554 15.4015 4.01768 15.4961C4.00081 15.6993 4 15.9711 4 16.415V18.585C4 19.0289 4.00081 19.3007 4.01768 19.5039C4.02554 19.5986 4.03541 19.6557 4.04372 19.6904C4.04767 19.7069 4.05098 19.717 4.05297 19.7225C4.05488 19.7277 4.05604 19.73 4.0563 19.7305C4.10373 19.8218 4.17819 19.8963 4.26952 19.9437C4.27001 19.944 4.27226 19.9451 4.27752 19.947C4.28299 19.949 4.29312 19.9523 4.30961 19.9563C4.34427 19.9646 4.40145 19.9745 4.49611 19.9823C4.69932 19.9992 4.9711 20 5.415 20H7.585C8.02891 20 8.30068 19.9992 8.5039 19.9823C8.59855 19.9745 8.65573 19.9646 8.6904 19.9563C8.70688 19.9523 8.71701 19.949 8.72249 19.947C8.72775 19.9451 8.72999 19.944 8.73049 19.9437C8.82181 19.8963 8.89627 19.8218 8.94371 19.7305C8.94397 19.73 8.94513 19.7277 8.94704 19.7225C8.94903 19.717 8.95234 19.7069 8.95629 19.6904C8.96459 19.6557 8.97446 19.5986 8.98232 19.5039C8.9992 19.3007 9 19.0289 9 18.585V16.415C9 15.9711 8.9992 15.6993 8.98232 15.4961C8.97446 15.4015 8.96459 15.3443 8.95629 15.3096C8.95234 15.2931 8.94903 15.283 8.94704 15.2775C8.94513 15.2723 8.94397 15.27 8.94371 15.2695C8.89627 15.1782 8.82181 15.1037 8.73049 15.0563C8.73026 15.0562 8.72968 15.0559 8.72861 15.0554C8.72733 15.0548 8.72536 15.054 8.72249 15.053C8.71701 15.051 8.70688 15.0477 8.6904 15.0437C8.65574 15.0354 8.59855 15.0255 8.5039 15.0177C8.30068 15.0008 8.02891 15 7.585 15H5.415C4.9711 15 4.69932 15.0008 4.49611 15.0177C4.40145 15.0255 4.34427 15.0354 4.30961 15.0437C4.29312 15.0477 4.28299 15.051 4.27752 15.053ZM16.3783 13H18.6217C19.0174 13 19.3734 13 19.6694 13.0245C19.9866 13.0509 20.3234 13.1105 20.6524 13.2815C21.109 13.5187 21.4813 13.891 21.7185 14.3476C21.8895 14.6766 21.9491 15.0134 21.9755 15.3306C22 15.6266 22 15.9827 22 16.3783V18.6217C22 19.0173 22 19.3734 21.9755 19.6694C21.9491 19.9866 21.8895 20.3234 21.7185 20.6524C21.4813 21.109 21.109 21.4813 20.6524 21.7185C20.3234 21.8895 19.9866 21.9491 19.6694 21.9755C19.3734 22 19.0173 22 18.6217 22H16.3783C15.9827 22 15.6266 22 15.3306 21.9755C15.0134 21.9491 14.6766 21.8895 14.3476 21.7185C13.891 21.4813 13.5187 21.109 13.2815 20.6524C13.1105 20.3234 13.0509 19.9866 13.0245 19.6694C13 19.3734 13 19.0174 13 18.6217V16.3783C13 15.9827 13 15.6266 13.0245 15.3306C13.0509 15.0134 13.1105 14.6766 13.2815 14.3476C13.5187 13.891 13.891 13.5187 14.3476 13.2815C14.6766 13.1105 15.0134 13.0509 15.3306 13.0245C15.6266 13 15.9827 13 16.3783 13ZM15.2775 15.053C15.2723 15.0549 15.27 15.056 15.2695 15.0563C15.1782 15.1037 15.1037 15.1782 15.0563 15.2695C15.056 15.27 15.0549 15.2723 15.053 15.2775C15.051 15.283 15.0477 15.2931 15.0437 15.3096C15.0354 15.3443 15.0255 15.4015 15.0177 15.4961C15.0008 15.6993 15 15.9711 15 16.415V18.585C15 19.0289 15.0008 19.3007 15.0177 19.5039C15.0255 19.5986 15.0354 19.6557 15.0437 19.6904C15.0477 19.7069 15.051 19.717 15.053 19.7225C15.0549 19.7277 15.056 19.73 15.0563 19.7305C15.1037 19.8218 15.1782 19.8963 15.2695 19.9437C15.27 19.944 15.2723 19.9451 15.2775 19.947C15.283 19.949 15.2931 19.9523 15.3096 19.9563C15.3443 19.9646 15.4015 19.9745 15.4961 19.9823C15.6993 19.9992 15.9711 20 16.415 20H18.585C19.0289 20 19.3007 19.9992 19.5039 19.9823C19.5986 19.9745 19.6557 19.9646 19.6904 19.9563C19.7069 19.9523 19.717 19.949 19.7225 19.947C19.7277 19.9451 19.73 19.944 19.7305 19.9437C19.8218 19.8963 19.8963 19.8218 19.9437 19.7305C19.944 19.73 19.9451 19.7277 19.947 19.7225C19.949 19.717 19.9523 19.7069 19.9563 19.6904C19.9646 19.6557 19.9745 19.5986 19.9823 19.5039C19.9992 19.3007 20 19.0289 20 18.585V16.415C20 15.9711 19.9992 15.6993 19.9823 15.4961C19.9745 15.4015 19.9646 15.3443 19.9563 15.3096C19.9523 15.2931 19.949 15.283 19.947 15.2775C19.9463 15.2756 19.9458 15.2741 19.9453 15.2729C19.9444 15.2709 19.9439 15.2698 19.9437 15.2695C19.8963 15.1782 19.8218 15.1037 19.7305 15.0563C19.73 15.056 19.7277 15.0549 19.7225 15.053C19.717 15.051 19.7069 15.0477 19.6904 15.0437C19.6557 15.0354 19.5986 15.0255 19.5039 15.0177C19.3007 15.0008 19.0289 15 18.585 15H16.415C15.9711 15 15.6993 15.0008 15.4961 15.0177C15.4015 15.0255 15.3443 15.0354 15.3096 15.0437C15.2931 15.0477 15.283 15.051 15.2775 15.053Z"
                                              fill="CurrentColor"></path>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    @endif
                    @php($useVerticalCard = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN))
                    @php($archiveGridColsClass = $useVerticalCard ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-1 md:gap-1' : 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-2 md:gap-4')
                    <div id="home_items_box"
                         class="grid grid-cols-1 md:grid-cols-1 mx-auto container {{ $archiveGridColsClass }}"
                         wire:loading.class="blur-sm"
                         wire:target="get_ads">
                        @include('listing::livewire.components.archive' , [$ads])
                    </div>
                    @if(count($ads) == 0)
                        <div class="text-neutral-400 mt-10">
                            <p class="text-center text-lg font-semibold">@lang('forms.no_search_results')</p>
                            <svg id="notFoundIcon" class="w-60 mx-auto mt-10" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                   stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863"
                                        stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round"></path>
                                    <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5"
                                             transform="rotate(-15 14.5094 9.77405)"
                                             fill="currentColor"></ellipse>
                                    <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5"
                                             transform="rotate(-15 8.71402 11.3278)"
                                             fill="currentColor"></ellipse>
                                    <path
                                        d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061"
                                        stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round"></path>
                                    <path
                                        d="M13 16.0004L13.478 16.9742C13.8393 17.7104 14.7249 18.0198 15.4661 17.6689C16.2223 17.311 16.5394 16.4035 16.1708 15.6524L15.7115 14.7168"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                </g>
                            </svg>
                        </div>
                    @endif
                    <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                         class="hds-flight-icon--animation-loading mx-auto mt-10 w-12 h-12 animate-spin text-neutral-500 hidden my-16"
                         wire:target="loadMore" wire:loading.class.remove="hidden">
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
                    @if($loadMoreButton)
                        @if ($endReached)
                            <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2">
                                @lang('forms.all_ads_loaded')</p>
                        @elseif(count($ads) < 50)
                            <button
                                class="dark:bg-slate-900 bg-white text-center w-full p-4 rounded-2xl mt-4 bordered dark:border-slate-700 border-slate-300 border-2"
                                wire:click="loadMore()">
                                @lang('forms.show_more') ...
                            </button>
                        @else
                            <div x-intersect:enter="$wire.loadMore"></div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        @if(count($ads) < 50 && !$city && \App\Helpers\Configs::get('HomePageContent'))
            <div class="container mx-auto" style="order: {{ $homepageOrder['home_content'] }}">
                <div>
                    <div id="main_content"
                         class="bg-white rounded-2xl p-4 dark:bg-slate-900 mx-auto text-sm max-h-48 overflow-hidden relative duration-300">
                        <div class="container mx-auto text-neutral-700 dark:text-neutral-200 relative"
                             style="padding: 1px">
                            {!! \App\Helpers\Configs::get('HomePageContent') !!}
                            <div id="page_content_gradient_1"
                                 class="bg-gradient from-white bg-gradient-to-t h-16 absolute top-32 w-full dark:from-slate-900">
                            </div>
                            <div id="page_content_gradient_2"
                                 class="bg-gradient from-white bg-gradient-to-t h-16 absolute top-32 w-full dark:from-slate-900">
                            </div>
                            <div id="page_content_gradient_3"
                                 class="bg-gradient from-white bg-gradient-to-t h-16 absolute top-32 w-full dark:from-slate-900">
                            </div>
                        </div>
                    </div>
                    <div
                        class="mx-auto block rounded-b-full w-auto max-w-[80%] md:max-w-[50%] cursor-pointer z-20 text-center py-2"
                        onclick="document.querySelector('#main_content').classList.remove('max-h-48');this.style.display = 'none';document.querySelector('#page_content_gradient_1').style.display = 'none';document.querySelector('#page_content_gradient_2').style.display = 'none';document.querySelector('#page_content_gradient_3').style.display = 'none';"
                    >
                        <span class="text-sm">
                            @lang('forms.show_more')
                        </span>
                        <svg class="size-6 mx-auto inline"
                             viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M6 7L12 13L18 7" stroke="CurrentColor" stroke-width="2"></path>
                                <path d="M17 18L7 18" stroke="CurrentColor" stroke-width="2"></path>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        @if(\App\Helpers\Configs::get('Blog_module' , 0) && \App\Helpers\Configs::get('show_latest_posts_in_home' , 0))
            <div style="order: {{ $homepageOrder['latest_posts'] }}">
                <livewire:listing::widgets.latest-blog-posts lazy="on-load"/>
            </div>
        @endif

        @if(count($ads) < 50 && \App\Helpers\Configs::get('home_faq', 0) != 0)
            <div class="container mx-auto" style="order: {{ $homepageOrder['faq'] }}">
                <div class="dark:bg-slate-900 bg-white rounded-2xl p-2 md:p-4">
                    <div class="max-w-5xl mx-auto">
                        <div class="w-full px-2 mx-auto py-12 dark:bg-transparent dark:text-neutral-200">
                            <h3 class="mt-3 lg:px-4 text-xl font-medium md:text-2xl dark:text-neutral-100 text-blue-500">
                                @lang('forms.faq')
                            </h3>
                            <div class="grid mx-auto mt-6 divide-y divide-gray-200 dark:divide-gray-700">

                                @foreach(json_decode(\App\Helpers\Configs::get('home_faq') , true) as $faq)
                                    <details class="group py-4">
                                        <summary
                                            class="flex items-center justify-between font-medium list-none cursor-pointer">
                                <span>
                                    {{ $faq['title'] }}
                                </span>
                                            <span class="transition group-open:rotate-180">
                        <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24"
                             width="24" class="dark:stroke-gray-400">
                            <path d="M6 9l6 6 6-6"></path>
                        </svg>
                    </span>
                                        </summary>
                                        <p class="mt-3 text-neutral-600 group-open:animate-fadeIn dark:text-neutral-300">
                                            {!! nl2br($faq['answer']) !!}
                                        </p>
                                    </details>

                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <style>
            html {
                scroll-behavior: auto !important;
            }
        </style>
    </div>

    <div id="ios-install-overlay"
         class="hidden fixed inset-0 z-[2147483647] bg-white dark:bg-slate-950 overflow-y-auto">
        <div class="min-h-screen max-w-md mx-auto px-4 text-slate-900 dark:text-slate-100 flex flex-col"
             style="padding-top: max(1.4rem, env(safe-area-inset-top)); padding-bottom: max(1.4rem, env(safe-area-inset-bottom));">
            <div class="mt-2">
                @if(\App\Helpers\Configs::get('has_dark_logo'))
                    <a href="{{ route('home') }}" wire:navigate.hover>
                        <img
                            src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                            :class="show_searchBar ? 'hidden' : ''"
                            class="mx-auto block dark:hidden md:hidden md:dark:hidden max-h-14 flex-1 logo-mobile"
                            style="max-width: 68%"
                            alt="LOGO">
                    </a>

                    <a href="{{ route('home') }}" wire:navigate.hover>
                        <img
                            src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                            :class="show_searchBar ? 'hidden md:hidden' : 'dark:block'"
                            class="mx-auto hidden md:hidden md:dark:hidden max-h-14 flex-1 logo-mobile-dark"
                            style="max-width: 68%"
                            alt="LOGO">
                    </a>
                @else
                    <a href="{{ route('home') }}" wire:navigate.hover><img
                            src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                            :class="show_searchBar ? 'hidden' : ''"
                            class="mx-auto md:hidden max-h-14 flex-1 logo-mobile" style="max-width: 68%"
                            alt="LOGO"></a>
                @endif
            </div>

            <h3 class="text-center text-[22px] leading-[1.6] font-semibold tracking-tight mt-7">
                @lang('install_prompt.title_line_1')
                <br>
                @lang('install_prompt.title_line_2')
            </h3>

            <div
                class="mt-8 rounded-3xl border border-slate-300 dark:border-slate-700 overflow-hidden bg-slate-50 dark:bg-slate-900/85 shadow-sm">
                <div class="px-4 py-4 flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                            <path d="M12 15.5V4.5" stroke-width="2" stroke-linecap="round"></path>
                            <path d="M8.5 8L12 4.5L15.5 8" stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                            <path d="M6 13V17C6 18.1046 6.89543 19 8 19H16C17.1046 19 18 18.1046 18 17V13"
                                  stroke-width="2" stroke-linecap="round"></path>
                        </svg>
                    </div>
                    <p class="text-[16px] leading-[1.9] font-medium">
                        @lang('install_prompt.step_1')
                    </p>
                </div>

                <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-4 flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0 text-3xl leading-none font-medium">
                        +
                    </div>
                    <p class="text-[16px] leading-[1.9] font-medium">
                        @lang('install_prompt.step_2')
                    </p>
                </div>

                <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-4 flex items-center gap-3">
                    <div
                        class="min-w-[56px] h-10 px-2 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0 text-[18px] leading-none font-semibold">
                        @lang('install_prompt.add')
                    </div>
                    <p class="text-[16px] leading-[1.9] font-medium">
                        @lang('install_prompt.step_3')
                    </p>
                </div>
            </div>

            <button id="ios-install-prompt-close"
                    data-ios-install-dismiss
                    type="button"
                    class="mt-8 w-full rounded-2xl py-3.5 text-[17px] font-medium bg-slate-800 border border-slate-800 text-white hover:bg-slate-900 dark:bg-slate-100 dark:border-slate-100 dark:text-slate-900 dark:hover:bg-white">
                @lang('install_prompt.dismiss')
            </button>
        </div>
    </div>

    <script>
        function getViewedAds() {
            const viewedAds = JSON.parse(localStorage.getItem('viewed_ads')) || [];

            viewedAds.forEach(function (slug) {
                const el = document.querySelector(`#ad-${slug} .viewed-label`);
                if (el) {
                    el.style.display = 'inline';
                }
            });
        }

        function setIosInstallPromptVisible(show) {
            const overlayEl = document.getElementById('ios-install-overlay');
            if (!overlayEl) {
                return;
            }
            if (show) {
                overlayEl.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                document.documentElement.classList.add('overflow-hidden');
            } else {
                overlayEl.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                document.documentElement.classList.remove('overflow-hidden');
            }
        }

        function initIosInstallPrompt() {
            const overlayEl = document.getElementById('ios-install-overlay');
            const closeButtons = document.querySelectorAll('[data-ios-install-dismiss]');
            if (!overlayEl || closeButtons.length === 0) {
                return;
            }

            const dismissKey = 'ios_install_prompt_dismissed_at';
            const dismissForDays = 7;
            const ua = navigator.userAgent || '';
            const isIPhone = /iPhone/i.test(ua);
            const isStandalone = ((window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true);

            // Keep overlay at document root so no local stacking context can render above it.
            if (overlayEl.parentElement !== document.body) {
                document.body.appendChild(overlayEl);
            }

            let recentlyDismissed = false;
            try {
                const dismissedAt = parseInt(localStorage.getItem(dismissKey) || '0', 10);
                const daysSinceDismiss = (Date.now() - dismissedAt) / (1000 * 60 * 60 * 24);
                recentlyDismissed = dismissedAt > 0 && daysSinceDismiss < dismissForDays;
            } catch (e) {
                recentlyDismissed = false;
            }

            setIosInstallPromptVisible(isIPhone && !isStandalone && !recentlyDismissed);

            if (overlayEl.dataset.bound !== '1') {
                overlayEl.dataset.bound = '1';
                closeButtons.forEach(function (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        setIosInstallPromptVisible(false);
                        try {
                            localStorage.setItem(dismissKey, Date.now().toString());
                        } catch (e) {
                        }
                    });
                });
            }
        }

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') {
                initIosInstallPrompt();
            }
        });

        window.addEventListener('pageshow', function () {
            initIosInstallPrompt();
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                initIosInstallPrompt();
                setTimeout(initIosInstallPrompt, 250);
            }, {once: true});
        } else {
            initIosInstallPrompt();
            setTimeout(initIosInstallPrompt, 250);
        }

        document.addEventListener('livewire:navigated', function () {
            initIosInstallPrompt();
            setTimeout(initIosInstallPrompt, 100);
        });
    </script>
</div>


