<div>

    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
    @endphp

    <div x-data="{ show_categories : false , search : false }">
        <style>
            select, option {
                font: -moz-pull-down-menu;
            }
        </style>

        <div class="container mx-auto mb-2 bg-center bg-cover rounded-2xl dark:text-white" wire:ignore.self>
            <div class="bg-opacity-25 rounded-2xl">
                <h1 id="site_name"
                    class="mb-4 text-2xl font-semibold text-center md:text-3xl lg:text-3xl">
                    {{ App\Helpers\Configs::get('site_name') }}
                    @if($this->city_name)
                        - {{ $this->city_name }}
                    @endif
                </h1>
                <h2 id="site_slogan"
                    class="mb-4 text-lg text-center md:text-xl ">{{ App\Helpers\Configs::get('site_slogan') }}</h2>
                <div class="mx-auto mt-2 font-medium text-neutral-950">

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
            </div>
        </div>

        @php
            $featureBoxItems = json_decode(\App\Helpers\Configs::get('homepage_feature_box', '[]'), true);
        @endphp

        @if(count($featureBoxItems))
            @if(file_exists(base_path('resources/views/custom/featureBox.blade.php')))
                @include('custom.featureBox')
            @elseif(count($featureBoxItems))
                @include('components.featureBoxItems')
            @endif
        @else

            @if((!\App\Helpers\Tools::isMobile() && (!\App\Helpers\Configs::get('categories_in_side_bar' , 0))) || (\App\Helpers\Tools::isMobile() && \App\Helpers\Configs::get('homeScreen_Categories_style' , 'horizontal') == 'grid'))
                <div id="category_buttons"
                     class="p-1 container grid items-stretch justify-center grid-cols-4 gap-4 mx-auto mt-4 mb-8 text-xs font-medium text-center align-middle md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10 dark:text-neutral-200 scrollbar-hide"
                     x-show="show_categories !== true">
                    @foreach($main_cats as $main_cat)
                        <a href="{{ route('showMainCategoryCountry' , ['MainCategory' => $main_cat]) }}" wire:navigate>
                            <div
                                class="block p-4 mx-auto mb-2 duration-100 dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white/70 hover:bg-white size-16 rounded-2xl hover:font-semibold">
                                @if($main_cat->svg)
                                    {!! str_replace(['size-8' , 'my-2' , 'opacity-50'] , '' , $main_cat->svg) !!}
                                @else
                                    <svg class="block mx-auto opacity-50" viewBox="0 0 24 24" fill="none"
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
                <div class="relative block w-full max-w-full my-2 overflow-x-scroll scrollbar-hide"
                     x-show="show_categories !== true">
                    <div
                        class="grid w-full max-w-full min-w-0 mx-auto overflow-y-hidden shadow-xl dark:highlight-white/5 scrollbar-hide">
                        <div
                            class="flex flex-row justify-start w-full gap-4 overflow-x-auto overflow-y-hidden scrollbar-hide">
                            @foreach($main_cats as $main_cat)
                                <a class="flex flex-row items-center justify-center w-auto px-4 py-2 align-middle duration-100 bg-white rounded-full dark:bg-slate-900/50 hover:dark:bg-slate-900 hover:bg-white shrink-0"
                                   href="{{ route('showMainCategoryCountry' , ['MainCategory' => $main_cat]) }}"
                                   wire:navigate>
                                    @if($main_cat->svg)
                                        {!! str_replace(['size-8 mx-auto block my-2 opacity-50'] , 'inline opacity-50 size-6 me-2' , $main_cat->svg) !!}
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

        @if(\App\Helpers\Configs::get('stories_count' , 0))
            <div x-show="search !== true">
                @livewire('widgets.stories')
            </div>
        @endif

        @if(\App\Helpers\Configs::get('allow_special_ads' , 1) && \App\Helpers\Configs::get('show_special_ads_widget' , 1) && \App\Helpers\Configs::get('special_ads_count' , 0))
            <div>
                @livewire('listing::widgets.SpecialAdsWidget')
            </div>
        @endif

        <div class="container mx-auto">
            <div>
                <div class="mt-2">
                    <div
                        id="home_items_box"
                        class="container grid grid-cols-2 gap-2 mx-auto sm:grid-cols-2 md:grid-cols-3 md:gap-4 xl:grid-cols-4 2xl:grid-cols-5"
                        wire:loading.class="blur-sm"
                        wire:target="get_ads">
                        @foreach($ads as $ad)
                            <a class="relative h-full" onclick="saveScrollPosition()"
                               href="{{ route('ad.view', ['ad' => $ad]) }}"
                               wire:navigate>
                                <div

                                    class="relative h-full px-2 py-2 pb-8 duration-200 bg-white shadow rounded-2xl hover:shadow-md hover:shadow-gray-300 hover:dark:shadow-gray-800 dark:text-white skeleton dark:bg-slate-900">

                                    <div class="relative" style="padding-top: 100%;">
                                        <img alt="{{$ad->title}}"
                                             class="absolute top-0 left-0 object-cover w-full h-full border-2 rounded-lg border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-gray-800"
                                             class=""
                                             src="{{$base_url}}{{ $ad->thumb ? '/storage/uploads/' . $ad->slug . '/thumb.webp' . '?v=' . $ad->thumb : '/storage/photos/default_image.png' }}"
                                             loading="lazy">
                                    </div>

                                    @if(($loop->index < $pinned_counts) && $ad->badges && in_array('pinned' , json_decode($ad->badges, true)))
                                        <span
                                            class="absolute px-2 py-1 text-xs font-medium text-white bg-gray-500 rounded-md me-2 dark:bg-slate-700 left-2 top-4 opacity-70">
                                                        <svg class="inline size-4" viewBox="-2 -2 24.00 24.00"
                                                             version="1.1"
                                                             xmlns="http://www.w3.org/2000/svg"
                                                             fill="CurrentColor" transform="rotate(270)"
                                                             stroke="CurrentColor"><g id="SVGRepo_bgCarrier"
                                                                                      stroke-width="0"></g><g
                                                                id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                stroke-linejoin="round"></g><g
                                                                id="SVGRepo_iconCarrier"> <title>stairs [#59]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g
                                                                    id="Page-1" stroke="none" stroke-width="1"
                                                                    fill="none" fill-rule="evenodd"> <g
                                                                        id="Dribbble-Light-Preview"
                                                                        transform="translate(-420.000000, -7919.000000)"
                                                                        fill="CurrentColor"> <g id="icons"
                                                                                                transform="translate(56.000000, 160.000000)"> <path
                                                                                d="M382,7764 C382,7764.552 381.552,7765 381,7765 L378,7765 C376.896,7765 376,7765.895 376,7767 L376,7770 C376,7770.552 375.552,7771 375,7771 L372,7771 C370.896,7771 370,7771.895 370,7773 L370,7776 C370,7776.552 369.552,7777 369,7777 L367,7777 C366.448,7777 366,7776.552 366,7776 L366,7762 C366,7761.448 366.448,7761 367,7761 L381,7761 C381.552,7761 382,7761.448 382,7762 L382,7764 Z M382,7759 L366,7759 C364.896,7759 364,7759.895 364,7761 L364,7777 C364,7778.105 364.896,7779 366,7779 L370,7779 C371.104,7779 372,7778.105 372,7777.002 L372,7773.999 C372,7773.447 372.447,7773 372.999,7773 L376,7773 C377.105,7773 378,7772.105 378,7771 L378,7767.999 C378,7767.447 378.447,7767 378.999,7767 L382,7767 C383.105,7767 384,7766.105 384,7765 L384,7761 C384,7759.895 383.105,7759 382,7759 L382,7759 Z"
                                                                                id="stairs-[#59]"> </path> </g> </g> </g> </g></svg>
                                                        @lang('ui.step')
                                                    </span>
                                    @endif

                                    @if($ad->badges && in_array('special' , json_decode($ad->badges, true)))
                                        <span
                                            class="text-xs text-white px-2 me-2 py-1 rounded-md bg-[#E51542] font-medium absolute right-4 top-2 mt-2">
                                                    <svg class="inline-block size-4" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                d="M12 3L14.0357 8.16153C14.2236 8.63799 14.3175 8.87622 14.4614 9.0771C14.5889 9.25516 14.7448 9.41106 14.9229 9.53859C15.1238 9.68245 15.362 9.77641 15.8385 9.96432L21 12L15.8385 14.0357C15.362 14.2236 15.1238 14.3175 14.9229 14.4614C14.7448 14.5889 14.5889 14.7448 14.4614 14.9229C14.3175 15.1238 14.2236 15.362 14.0357 15.8385L12 21L9.96432 15.8385C9.77641 15.362 9.68245 15.1238 9.53859 14.9229C9.41106 14.7448 9.25516 14.5889 9.0771 14.4614C8.87622 14.3175 8.63799 14.2236 8.16153 14.0357L3 12L8.16153 9.96432C8.63799 9.77641 8.87622 9.68245 9.0771 9.53859C9.25516 9.41106 9.41106 9.25516 9.53859 9.0771C9.68245 8.87622 9.77641 8.63799 9.96432 8.16153L12 3Z"
                                                                stroke="#fdd408" stroke-width="2"
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"></path> </g></svg>
                                                    @lang('ads.special')
                                                    </span>
                                    @endif

                                    <div class="relative flex flex-row ">
                                        @if($ad->aparat_video)
                                            <svg
                                                class="absolute z-10 p-1 bg-white rounded-full left-2 bottom-2 me-auto dark:text-white size-6 dark:bg-slate-900/50"
                                                viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M16 10L18.5768 8.45392C19.3699 7.97803 19.7665 7.74009 20.0928 7.77051C20.3773 7.79703 20.6369 7.944 20.806 8.17433C21 8.43848 21 8.90095 21 9.8259V14.1741C21 15.099 21 15.5615 20.806 15.8257C20.6369 16.056 20.3773 16.203 20.0928 16.2295C19.7665 16.2599 19.3699 16.022 18.5768 15.5461L16 14M6.2 18H12.8C13.9201 18 14.4802 18 14.908 17.782C15.2843 17.5903 15.5903 17.2843 15.782 16.908C16 16.4802 16 15.9201 16 14.8V9.2C16 8.0799 16 7.51984 15.782 7.09202C15.5903 6.71569 15.2843 6.40973 14.908 6.21799C14.4802 6 13.9201 6 12.8 6H6.2C5.0799 6 4.51984 6 4.09202 6.21799C3.71569 6.40973 3.40973 6.71569 3.21799 7.09202C3 7.51984 3 8.07989 3 9.2V14.8C3 15.9201 3 16.4802 3.21799 16.908C3.40973 17.2843 3.71569 17.5903 4.09202 17.782C4.51984 18 5.07989 18 6.2 18Z"
                                                        stroke="CurrentColor" stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"></path>
                                                </g>
                                            </svg>
                                        @endif

                                        @if($ad->badges && in_array('shop' , json_decode($ad->badges, true)))
                                            <svg
                                                class="absolute p-1 bg-white rounded-full right-2 top-3 me-auto dark:text-white size-6 dark:bg-slate-900/50"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M3.5 11V14C3.5 17.7712 3.5 19.6569 4.67157 20.8284C5.84315 22 7.72876 22 11.5 22H12.5C16.2712 22 18.1569 22 19.3284 20.8284C20.5 19.6569 20.5 17.7712 20.5 14V11"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M9.4998 2H14.4998L15.1515 8.51737C15.338 10.382 13.8737 12 11.9998 12C10.1259 12 8.6616 10.382 8.84806 8.51737L9.4998 2Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M3.32975 5.35133C3.50783 4.46093 3.59687 4.01573 3.77791 3.65484C4.15938 2.89439 4.84579 2.33168 5.66628 2.10675C6.05567 2 6.50969 2 7.41771 2H9.50002L8.77549 9.24527C8.61911 10.8091 7.30318 12 5.73155 12C3.8011 12 2.35324 10.2339 2.73183 8.34093L3.32975 5.35133Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M20.6703 5.35133C20.4922 4.46093 20.4031 4.01573 20.2221 3.65484C19.8406 2.89439 19.1542 2.33168 18.3337 2.10675C17.9443 2 17.4903 2 16.5823 2H14.5L15.2245 9.24527C15.3809 10.8091 16.6968 12 18.2685 12C20.1989 12 21.6468 10.2339 21.2682 8.34093L20.6703 5.35133Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M9.5 21.5V18.5C9.5 17.5654 9.5 17.0981 9.70096 16.75C9.83261 16.522 10.022 16.3326 10.25 16.201C10.5981 16 11.0654 16 12 16C12.9346 16 13.4019 16 13.75 16.201C13.978 16.3326 14.1674 16.522 14.299 16.75C14.5 17.0981 14.5 17.5654 14.5 18.5V21.5"
                                                        stroke="CurrentColor" stroke-width="1.5"
                                                        stroke-linecap="round"></path>
                                                </g>
                                            </svg>
                                        @endif

                                        <div class="p-3">
                                            <h2 style="word-break: break-word"

                                                class="text-sm z-10 inline-block text-sm font-medium text-neutral-800 dark:text-white md:text-base">{{ str($ad->title)->words('11') }}</h2>
                                            <br>
                                            <div class="absolute left-2 bottom-2">
                                            </div>
                                        </div>

                                    </div>

                                    <div
                                        class="absolute flex items-center w-auto text-sm text-neutral-500 dark:text-sky-100 bottom-2 left-2">
                                        <div
                                            class="inline me-2">
                                        </div>

                                        @if($ad->likes_count)
                                            <div
                                                class="flex flex-row items-center px-1 py-1 pr-2 text-xs rounded-full me-auto dark:text-neutral-400 text-rose-500 like_btn">
                                                <svg class="inline-block h-4 me-1"
                                                     fill="CurrentColor" version="1.1"
                                                     baseProfile="tiny" id="Layer_1"
                                                     xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="-0.5 0.5 42 42" xml:space="preserve"><g
                                                        id="SVGRepo_bgCarrier"
                                                        stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier"
                                                       stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M20.938,10.725C14.51,0.796,1.5,6.205,1.5,17.021c0,8.122,17.836,20.827,19.438,22.479 C22.551,37.848,39.5,25.143,39.5,17.021C39.5,6.287,27.378,0.796,20.938,10.725z"></path>
                                                    </g></svg>
                                                <span class="inline-block">{{ $ad->likes_count }}</span>
                                            </div>
                                        @endif

                                        @if(!is_null($ad->price))
                                            <div
                                                class="inline text-xs archive_ad_price ms-auto">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24"
                                                     stroke-width="1.5"
                                                     stroke="currentColor" class="inline w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                                </svg>
                                                {{ $ad->numericPrice() }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    @if(count($ads) == 0)
                        <div class="mt-10 text-neutral-400">
                            <p class="text-lg font-semibold text-center">@lang('ui.no_search_results')</p>
                            <svg id="notFoundIcon" class="mx-auto mt-10 w-60" viewBox="0 0 24 24" fill="none"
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
                         class="hidden w-12 h-12 mx-auto my-16 mt-10 hds-flight-icon--animation-loading animate-spin text-neutral-500"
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
                            <p class="py-2 mt-4 text-center text-green-700 bg-green-200 dark:bg-green-300 dark:text-green-800 rounded-2xl">
                                @lang('ui.all_ads_loaded')</p>
                        @elseif(count($ads) < 50)
                            <button
                                class="w-full p-4 mt-4 text-center bg-white border-2 dark:bg-slate-900 rounded-2xl bordered dark:border-slate-700 border-slate-300"
                                wire:click="loadMore()">
                                @lang('ui.more_items')
                            </button>
                        @else
                            <div x-intersect:enter="$wire.loadMore"></div>
                        @endif
                    @endif
                </div>

                @if(!$city && \App\Helpers\Configs::get('HomePageContent'))
                    <div id="main_content"
                         class="relative p-4 mx-auto mt-4 overflow-hidden text-sm duration-300 bg-white rounded-2xl dark:bg-slate-900 max-h-48">
                        <div class="container relative mx-auto text-neutral-700 dark:text-neutral-200">
                            {!! \App\Helpers\Configs::get('HomePageContent') !!}
                            <div id="page_content_gradient_1"
                                 class="absolute w-full h-16 bg-gradient from-white bg-gradient-to-t top-32 dark:from-slate-900">
                            </div>
                            <div id="page_content_gradient_2"
                                 class="absolute w-full h-16 bg-gradient from-white bg-gradient-to-t top-32 dark:from-slate-900">
                            </div>
                            <div id="page_content_gradient_3"
                                 class="absolute w-full h-16 bg-gradient from-white bg-gradient-to-t top-32 dark:from-slate-900">
                            </div>
                        </div>
                    </div>
                    <div
                        class="mx-auto block rounded-b-full w-auto max-w-[80%] md:max-w-[50%] cursor-pointer z-20 text-center py-2"
                        onclick="document.querySelector('#main_content').classList.remove('max-h-48');this.style.display = 'none';document.querySelector('#page_content_gradient_1').style.display = 'none';document.querySelector('#page_content_gradient_2').style.display = 'none';document.querySelector('#page_content_gradient_3').style.display = 'none';"
                    >
                        <span class="text-sm">
                            @lang('ui.show_more')
                        </span>
                        <svg class="inline mx-auto size-6"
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
                @endif

                @if(\App\Helpers\Configs::get('home_faq', 0) != 0)
                    <div class="p-2 mt-4 bg-white dark:bg-slate-900 rounded-2xl md:p-4">
                        <div class="max-w-5xl mx-auto">
                            <div class="w-full px-2 py-12 mx-auto dark:bg-transparent dark:text-neutral-200">
                                <h3 class="mt-3 text-xl font-medium text-blue-500 lg:px-4 md:text-2xl dark:text-neutral-100">
                                    @lang('ui.faq')
                                </h3>
                                <div class="grid mx-auto mt-6 divide-y divide-gray-200 dark:divide-gray-700">

                                    @foreach(json_decode(\App\Helpers\Configs::get('home_faq') , true) as $faq)
                                        <details class="py-4 group">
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
                                                {{ $faq['answer'] }}
                                            </p>
                                        </details>

                                    @endforeach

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
        </div>
    </div>

    @include('components.ad_to_home_screen')

</div>
