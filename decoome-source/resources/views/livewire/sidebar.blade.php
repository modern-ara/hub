<div style="position:relative;overflow:hidden;width:100%;height:100%"
     :class="show_search === true ? 'blur-md opacity-50' : ''">
    <div
        style="position: absolute;inset: 0px;overflow: scroll;margin-left: -17px;margin-bottom: -17px;padding-left: 17px"
        style="z-index: 99 !important;"
       
         class="z-50 text-sm font-light dark:text-neutral-100 text-neutral-700 scrollbar-hide font-light text-sm">
        <div class="mt-4 md:mt-0"></div>
        @auth
            @if(auth()->user()->is_admin())
                @php
                    $awaiting_ads_count = \Modules\Listing\App\Models\Ad::where('status' , 'awaiting')->count();
                @endphp
            @endif
        @endauth

        <a id="side_home"
           class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('home') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} hidden md:flex flex-row duration-100 items-center gap-2"
           href="{{ route('home') }}" wire:navigate.hover>
            <svg class="inline-block size-6 " viewBox="0 0 24 24"
                 fill="none" xmlns="http://www.w3.org/2000/svg"
                 stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M2.36407 12.9579C1.98463 10.3208 1.79491 9.00229 2.33537 7.87495C2.87583 6.7476 4.02619 6.06234 6.32691 4.69181L7.71175 3.86687C9.80104 2.62229 10.8457 2 12 2C13.1543 2 14.199 2.62229 16.2882 3.86687L17.6731 4.69181C19.9738 6.06234 21.1242 6.7476 21.6646 7.87495C22.2051 9.00229 22.0154 10.3208 21.6359 12.9579L21.3572 14.8952C20.8697 18.2827 20.626 19.9764 19.451 20.9882C18.2759 22 16.5526 22 13.1061 22H10.8939C7.44737 22 5.72409 22 4.54903 20.9882C3.37396 19.9764 3.13025 18.2827 2.64284 14.8952L2.36407 12.9579Z"
                        stroke="CurrentColor" stroke-width="1.8"></path>
                    <path d="M15 18H9" stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                </g>
            </svg>
            <span>
                @lang('ui.home')
            </span>
        </a>

        @if(\App\Helpers\Configs::get('Brands_module') && \App\Helpers\Configs::get('show_brands_in_side_bar'))
            <a id="side_brands"
               class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('brands') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} md:block duration-100"
               href="{{ route('brands') }}" wire:navigate.hover>
                <svg class="inline-block size-6 " viewBox="0 0 24 24"
                     fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M11.1459 7.02251C11.5259 6.34084 11.7159 6 12 6C12.2841 6 12.4741 6.34084 12.8541 7.02251L12.9524 7.19887C13.0603 7.39258 13.1143 7.48944 13.1985 7.55334C13.2827 7.61725 13.3875 7.64097 13.5972 7.68841L13.7881 7.73161C14.526 7.89857 14.895 7.98205 14.9828 8.26432C15.0706 8.54659 14.819 8.84072 14.316 9.42898L14.1858 9.58117C14.0429 9.74833 13.9714 9.83191 13.9392 9.93531C13.9071 10.0387 13.9179 10.1502 13.9395 10.3733L13.9592 10.5763C14.0352 11.3612 14.0733 11.7536 13.8435 11.9281C13.6136 12.1025 13.2682 11.9435 12.5773 11.6254L12.3986 11.5431C12.2022 11.4527 12.1041 11.4075 12 11.4075C11.8959 11.4075 11.7978 11.4527 11.6014 11.5431L11.4227 11.6254C10.7318 11.9435 10.3864 12.1025 10.1565 11.9281C9.92674 11.7536 9.96476 11.3612 10.0408 10.5763L10.0605 10.3733C10.0821 10.1502 10.0929 10.0387 10.0608 9.93531C10.0286 9.83191 9.95713 9.74833 9.81418 9.58117L9.68403 9.42898C9.18097 8.84072 8.92945 8.54659 9.01723 8.26432C9.10501 7.98205 9.47396 7.89857 10.2119 7.73161L10.4028 7.68841C10.6125 7.64097 10.7173 7.61725 10.8015 7.55334C10.8857 7.48944 10.9397 7.39258 11.0476 7.19887L11.1459 7.02251Z"
                              stroke="CurrentColor" stroke-width="1.8"></path>
                        <path
                            d="M19 9C19 12.866 15.866 16 12 16C8.13401 16 5 12.866 5 9C5 5.13401 8.13401 2 12 2C15.866 2 19 5.13401 19 9Z"
                            stroke="CurrentColor" stroke-width="1.8"></path>
                        <path opacity="0.5"
                              d="M7.35111 15L6.71424 17.323C6.0859 19.6148 5.77173 20.7607 6.19097 21.3881C6.3379 21.6079 6.535 21.7844 6.76372 21.9008C7.41635 22.2331 8.42401 21.7081 10.4393 20.658C11.1099 20.3086 11.4452 20.1339 11.8014 20.0959C11.9335 20.0818 12.0665 20.0818 12.1986 20.0959C12.5548 20.1339 12.8901 20.3086 13.5607 20.658C15.576 21.7081 16.5837 22.2331 17.2363 21.9008C17.465 21.7844 17.6621 21.6079 17.809 21.3881C18.2283 20.7607 17.9141 19.6148 17.2858 17.323L16.6489 15"
                              stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                    </g>
                </svg>
                {{ App\Helpers\Configs::get('brands_title' , __('ui.brands')) }}
            </a>
        @endif

        {{--
        <a id="side_current_category" class="hidden inline-block w-full px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200 md:block"
           href="{{ route('home') }}" wire:navigate>
            <svg class="size-6 inline-block text-[#6574b3]"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
             @lang('ui.city') : {{ $city }}
        </a>

        <a id="side_new"
           class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('ad.create') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }}"
           href="{{ route('ad.create') }}" wire:navigate.hover>
            <svg class="inline-block size-6"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            @text('ads.new_ad')
        </a>
        --}}

        @auth
            <a id="side_adslist"
               class="items-center hidden w-full gap-2 px-3 py-2 my-1 duration-100 rounded-full md:flex md:flex-row dark:hover:bg-gray-800 hover:bg-slate-200"
               href="{{ route('dashboard') }}" wire:navigate>
                <svg class="inline-block size-6 "
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                     stroke="currentColor">
                    <circle cx="12" cy="6" r="4" stroke-width="1.8"/>
                    <path
                        d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18"
                        stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span>@lang('user.user_panel')</span>
                <svg class="inline-block opacity-50 ms-auto size-6 ltr:rotate-180" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M10.5303 5.46967C10.8232 5.76256 10.8232 6.23744 10.5303 6.53033L5.81066 11.25H20C20.4142 11.25 20.75 11.5858 20.75 12C20.75 12.4142 20.4142 12.75 20 12.75H5.81066L10.5303 17.4697C10.8232 17.7626 10.8232 18.2374 10.5303 18.5303C10.2374 18.8232 9.76256 18.8232 9.46967 18.5303L3.46967 12.5303C3.17678 12.2374 3.17678 11.7626 3.46967 11.4697L9.46967 5.46967C9.76256 5.17678 10.2374 5.17678 10.5303 5.46967Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
            </a>

            @if(!\App\Helpers\Tools::isMobile())
                <a id="side_saved_ads"
                   class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('bookmarks') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
                   href="{{ route('bookmarks') }}" wire:navigate.hover>
                    <svg class="inline-block size-6 "
                         viewBox="0 0 24 24"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M12.5303 17.5303C12.3897 17.671 12.1989 17.75 12 17.75C11.8011 17.75 11.6103 17.671 11.4697 17.5303L8.96967 15.0303C8.67678 14.7374 8.67678 14.2626 8.96967 13.9697C9.26256 13.6768 9.73744 13.6768 10.0303 13.9697L11.25 15.1893V11C11.25 10.5858 11.5858 10.25 12 10.25C12.4142 10.25 12.75 10.5858 12.75 11V15.1893L13.9697 13.9697C14.2626 13.6768 14.7374 13.6768 15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303L12.5303 17.5303Z"
                                fill="CurrentColor"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M12.0574 1.25H11.9426C9.63423 1.24999 7.82519 1.24998 6.41371 1.43975C4.96897 1.63399 3.82895 2.03933 2.93414 2.93414C2.03933 3.82895 1.63399 4.96897 1.43975 6.41371C1.24998 7.82519 1.24999 9.63422 1.25 11.9426V12H1.26092C1.25 12.5788 1.25 13.2299 1.25 13.9664V14.0336C1.25 15.4053 1.24999 16.4807 1.32061 17.3451C1.39252 18.2252 1.54138 18.9523 1.87671 19.6104C2.42799 20.6924 3.30762 21.572 4.38956 22.1233C5.04769 22.4586 5.7748 22.6075 6.65494 22.6794C7.51927 22.75 8.59469 22.75 9.96637 22.75H14.0336C15.4053 22.75 16.4807 22.75 17.3451 22.6794C18.2252 22.6075 18.9523 22.4586 19.6104 22.1233C20.6924 21.572 21.572 20.6924 22.1233 19.6104C22.4586 18.9523 22.6075 18.2252 22.6794 17.3451C22.75 16.4807 22.75 15.4053 22.75 14.0336V13.9664C22.75 13.2302 22.75 12.5787 22.7391 12H22.75V11.9426C22.75 9.63423 22.75 7.82519 22.5603 6.41371C22.366 4.96897 21.9607 3.82895 21.0659 2.93414C20.1711 2.03933 19.031 1.63399 17.5863 1.43975C16.1748 1.24998 14.3658 1.24999 12.0574 1.25ZM4.38956 5.87671C3.82626 6.16372 3.31781 6.53974 2.88197 6.98698C2.89537 6.85884 2.91012 6.73444 2.92637 6.61358C3.09825 5.33517 3.42514 4.56445 3.9948 3.9948C4.56445 3.42514 5.33517 3.09825 6.61358 2.92637C7.91356 2.75159 9.62177 2.75 12 2.75C14.3782 2.75 16.0864 2.75159 17.3864 2.92637C18.6648 3.09825 19.4355 3.42514 20.0052 3.9948C20.5749 4.56445 20.9018 5.33517 21.0736 6.61358C21.0899 6.73445 21.1046 6.85884 21.118 6.98698C20.6822 6.53975 20.1737 6.16372 19.6104 5.87671C18.9523 5.54138 18.2252 5.39252 17.3451 5.32061C16.4807 5.24999 15.4053 5.25 14.0336 5.25H9.96645C8.59472 5.25 7.51929 5.24999 6.65494 5.32061C5.7748 5.39252 5.04769 5.54138 4.38956 5.87671ZM5.07054 7.21322C5.48197 7.00359 5.9897 6.87996 6.77708 6.81563C7.57322 6.75058 8.58749 6.75 10 6.75H14C15.4125 6.75 16.4268 6.75058 17.2229 6.81563C18.0103 6.87996 18.518 7.00359 18.9295 7.21322C19.7291 7.62068 20.3793 8.27085 20.7868 9.07054C20.9964 9.48197 21.12 9.9897 21.1844 10.7771C21.2494 11.5732 21.25 12.5875 21.25 14C21.25 15.4125 21.2494 16.4268 21.1844 17.2229C21.12 18.0103 20.9964 18.518 20.7868 18.9295C20.3793 19.7291 19.7291 20.3793 18.9295 20.7868C18.518 20.9964 18.0103 21.12 17.2229 21.1844C16.4268 21.2494 15.4125 21.25 14 21.25H10C8.58749 21.25 7.57322 21.2494 6.77708 21.1844C5.9897 21.12 5.48197 20.9964 5.07054 20.7868C4.27085 20.3793 3.62068 19.7291 3.21322 18.9295C3.00359 18.518 2.87996 18.0103 2.81563 17.2229C2.75058 16.4268 2.75 15.4125 2.75 14C2.75 12.5875 2.75058 11.5732 2.81563 10.7771C2.87996 9.9897 3.00359 9.48197 3.21322 9.07054C3.62068 8.27085 4.27085 7.62069 5.07054 7.21322Z"
                                  fill="CurrentColor"></path>
                        </g>
                    </svg>
                    @lang('messages.bookmarks_and_notes')
                </a>
            @endif
        @endauth

        @auth
            @if (request()->user()->is_admin())
                <a id="side_manageads"
                   class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('admin.ads.list') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} md:flex align-middle justify-center duration-100 items-center gap-2"
                   href="{{ route('admin.ads.list') }}?status=awaiting" wire:navigate>
                    <svg class="inline-block size-6 "
                         viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12"
                                stroke="CurrentColor" stroke-width="1.8"></path>
                            <path
                                d="M2 14C2 11.1997 2 9.79961 2.54497 8.73005C3.02433 7.78924 3.78924 7.02433 4.73005 6.54497C5.79961 6 7.19974 6 10 6H14C16.8003 6 18.2004 6 19.27 6.54497C20.2108 7.02433 20.9757 7.78924 21.455 8.73005C22 9.79961 22 11.1997 22 14C22 16.8003 22 18.2004 21.455 19.27C20.9757 20.2108 20.2108 20.9757 19.27 21.455C18.2004 22 16.8003 22 14 22H10C7.19974 22 5.79961 22 4.73005 21.455C3.78924 20.9757 3.02433 20.2108 2.54497 19.27C2 18.2004 2 16.8003 2 14Z"
                                stroke="CurrentColor" stroke-width="1.8"></path>
                            <path d="M9.5 14.4L10.9286 16L14.5 12" stroke="CurrentColor" stroke-width="1.8"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <p class="flex-1 inline">@text('ads.manage_ads')</p>
                    @if(auth()->user()->is_admin && $awaiting_ads_count != '0')
                        <p class="inline-block px-3 text-sm rounded-full bg-rose-300 text-rose-700 dark:bg-rose-400 dark:text-rose-800 ms-auto animate-pulse">{{ $awaiting_ads_count }}</p>
                    @endif
                </a>

                @if(auth()->user()->is_admin)
                    <a id="side_tools"
                       class="w-full inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'settings') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
                       href="{{ route('tools.index') }}" wire:navigate.hover>
                        <svg class="inline-block size-6 "
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                             stroke="currentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"></circle>
                                <path
                                    d="M3.66122 10.6392C4.13377 10.9361 4.43782 11.4419 4.43782 11.9999C4.43781 12.558 4.13376 13.0638 3.66122 13.3607C3.33966 13.5627 3.13248 13.7242 2.98508 13.9163C2.66217 14.3372 2.51966 14.869 2.5889 15.3949C2.64082 15.7893 2.87379 16.1928 3.33973 16.9999C3.80568 17.8069 4.03865 18.2104 4.35426 18.4526C4.77508 18.7755 5.30694 18.918 5.83284 18.8488C6.07287 18.8172 6.31628 18.7185 6.65196 18.5411C7.14544 18.2803 7.73558 18.2699 8.21895 18.549C8.70227 18.8281 8.98827 19.3443 9.00912 19.902C9.02332 20.2815 9.05958 20.5417 9.15224 20.7654C9.35523 21.2554 9.74458 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8478 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.9021C15.0117 19.3443 15.2977 18.8281 15.7811 18.549C16.2644 18.27 16.8545 18.2804 17.3479 18.5412C17.6837 18.7186 17.9271 18.8173 18.1671 18.8489C18.693 18.9182 19.2249 18.7756 19.6457 18.4527C19.9613 18.2106 20.1943 17.807 20.6603 17C20.8677 16.6407 21.029 16.3614 21.1486 16.1272M20.3387 13.3608C19.8662 13.0639 19.5622 12.5581 19.5621 12.0001C19.5621 11.442 19.8662 10.9361 20.3387 10.6392C20.6603 10.4372 20.8674 10.2757 21.0148 10.0836C21.3377 9.66278 21.4802 9.13092 21.411 8.60502C21.3591 8.2106 21.1261 7.80708 20.6601 7.00005C20.1942 6.19301 19.9612 5.7895 19.6456 5.54732C19.2248 5.22441 18.6929 5.0819 18.167 5.15113C17.927 5.18274 17.6836 5.2814 17.3479 5.45883C16.8544 5.71964 16.2643 5.73004 15.781 5.45096C15.2977 5.1719 15.0117 4.6557 14.9909 4.09803C14.9767 3.71852 14.9404 3.45835 14.8478 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74458 2.35523 9.35523 2.74458 9.15224 3.23463C9.05958 3.45833 9.02332 3.71848 9.00912 4.09794C8.98826 4.65566 8.70225 5.17191 8.21891 5.45096C7.73557 5.73002 7.14548 5.71959 6.65205 5.4588C6.31633 5.28136 6.0729 5.18269 5.83285 5.15108C5.30695 5.08185 4.77509 5.22436 4.35427 5.54727C4.03866 5.78945 3.80569 6.19297 3.33974 7C3.13231 7.35929 2.97105 7.63859 2.85138 7.87273"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
                            </g>
                        </svg>
                        @lang('settings.settings')
                    </a>
                @endif
            @endif
        @endauth

        @if(\App\Helpers\Configs::get('show_map_link_in_sidebar' , 0))
            <a class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('map') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
               href="{{ route('map') }}">
                <svg class="inline-block size-6 "
                     viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M17.861 3.16338C17.9137 3.18096 17.967 3.19877 18.0211 3.2168L19.2231 3.61748C19.6863 3.77182 20.0922 3.9071 20.4142 4.05691C20.7623 4.21887 21.0814 4.42748 21.3253 4.76588C21.5692 5.10428 21.6662 5.47292 21.7098 5.85441C21.7501 6.20729 21.75 6.63515 21.75 7.12331V15.3359C21.75 16.0343 21.75 16.6234 21.6959 17.089C21.6397 17.5728 21.5136 18.0511 21.161 18.4369C20.9519 18.6658 20.6978 18.8489 20.4146 18.9749C19.9371 19.1874 19.4435 19.1557 18.9667 19.0561C18.5078 18.9602 17.949 18.7739 17.2865 18.5531L17.2438 18.5388C16.1233 18.1653 15.7393 18.049 15.3665 18.0617C15.218 18.0668 15.0703 18.0865 14.9257 18.1207C14.5627 18.2065 14.2229 18.4198 13.2401 19.075L11.8577 19.9966C11.8103 20.0282 11.7635 20.0594 11.7173 20.0903C10.6558 20.7988 9.91754 21.2915 9.05448 21.4071C8.19141 21.5227 7.3495 21.2416 6.13896 20.8373C6.08632 20.8197 6.03298 20.8019 5.97892 20.7839L4.77683 20.3832C4.31373 20.2288 3.90783 20.0936 3.5858 19.9438C3.23766 19.7818 2.91861 19.5732 2.67471 19.2348C2.4308 18.8964 2.33379 18.5278 2.29024 18.1463C2.24995 17.7934 2.24997 17.3655 2.25 16.8774L2.25 8.66478C2.24998 7.96634 2.24996 7.37729 2.3041 6.91163C2.36035 6.42784 2.48645 5.94957 2.83896 5.56377C3.04807 5.33491 3.30221 5.15174 3.58544 5.02573C4.06293 4.81331 4.55653 4.84493 5.03328 4.94455C5.49217 5.04044 6.05097 5.22673 6.71356 5.44762L6.75619 5.46183C7.87675 5.83535 8.26073 5.95172 8.63351 5.93899C8.78204 5.93392 8.9297 5.91415 9.07432 5.87996C9.43731 5.79415 9.77714 5.58086 10.7599 4.92565L12.1423 4.00407C12.1897 3.97246 12.2365 3.94124 12.2827 3.91043C13.3442 3.2019 14.0825 2.70913 14.9455 2.59355C15.8086 2.47797 16.6505 2.75913 17.861 3.16338ZM15.75 4.10577V16.5796C16.2857 16.6377 16.8498 16.826 17.5931 17.0741C17.6342 17.0878 17.6759 17.1017 17.7182 17.1158C18.4348 17.3547 18.9103 17.5119 19.2735 17.5878C19.6287 17.6621 19.7505 17.6286 19.8049 17.6044C19.8993 17.5624 19.984 17.5014 20.0537 17.4251C20.0938 17.3812 20.164 17.2762 20.2059 16.9158C20.2488 16.5472 20.25 16.0464 20.25 15.291V7.16261C20.25 6.62355 20.2489 6.28223 20.2195 6.02455C20.1922 5.78604 20.1477 5.69737 20.1084 5.64294C20.0692 5.58851 19.9992 5.51821 19.7815 5.41695C19.5464 5.30755 19.2229 5.19854 18.7115 5.02808L17.5467 4.63982C16.6604 4.34437 16.1345 4.17626 15.75 4.10577ZM14.25 16.7599V4.43371C13.9388 4.61353 13.5397 4.87528 12.9744 5.25214L11.592 6.17373C11.5549 6.19844 11.5184 6.22284 11.4823 6.24691C10.794 6.70619 10.281 7.04856 9.75 7.24073V19.567C10.0612 19.3871 10.4603 19.1254 11.0256 18.7485L12.408 17.8269C12.4451 17.8022 12.4816 17.7778 12.5177 17.7538C13.206 17.2945 13.719 16.9521 14.25 16.7599ZM8.25 19.8949V7.42108C7.71431 7.36301 7.15021 7.17471 6.40693 6.92659C6.36579 6.91286 6.32411 6.89894 6.28185 6.88485C5.5652 6.64597 5.08969 6.48874 4.72647 6.41284C4.37129 6.33862 4.2495 6.37205 4.19515 6.39623C4.10074 6.43823 4.01603 6.49929 3.94632 6.57557C3.9062 6.61949 3.83597 6.72446 3.79406 7.08488C3.75121 7.45346 3.75 7.9543 3.75 8.7097V16.8381C3.75 17.3771 3.75114 17.7184 3.78055 17.9761C3.80779 18.2146 3.85234 18.3033 3.89157 18.3577C3.9308 18.4122 4.00083 18.4825 4.21849 18.5837C4.45364 18.6931 4.77709 18.8021 5.28849 18.9726L6.45326 19.3609C7.33961 19.6563 7.86547 19.8244 8.25 19.8949Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
                @lang('ui.map')
            </a>
        @endif

        @if(\App\Helpers\Configs::get('show_guide_is_sidebar' , 0))
            <a
                class="w-full inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'user_guide') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} md:flex align-middle justify-center items-center duration-100 flex-row items-center gap-2"
                href="{{ route('user_guide') }}" wire:navigate>
                <svg class="inline-block size-6 " viewBox="-3 0 32 32"
                     version="1.1" xmlns="http://www.w3.org/2000/svg"
                     xmlns:sketch="http://www.bohemiancoding.com/sketch/ns" fill="CurrentColor"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier"><title>text-document</title>
                        <desc>Created with Sketch Beta.</desc>
                        <defs></defs>
                        <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"
                           sketch:type="MSPage">
                            <g id="Icon-Set" sketch:type="MSLayerGroup"
                               transform="translate(-103.000000, -99.000000)" fill="CurrentColor">
                                <path
                                    d="M122,115 L110,115 C109.448,115 109,115.448 109,116 C109,116.553 109.448,117 110,117 L122,117 C122.552,117 123,116.553 123,116 C123,115.448 122.552,115 122,115 L122,115 Z M122,121 L110,121 C109.448,121 109,121.447 109,122 C109,122.553 109.448,123 110,123 L122,123 C122.552,123 123,122.553 123,122 C123,121.447 122.552,121 122,121 L122,121 Z M123,107 C121.896,107 121,106.104 121,105 L121,101 L127,107 L123,107 L123,107 Z M127,127 C127,128.104 126.104,129 125,129 L107,129 C105.896,129 105,128.104 105,127 L105,103 C105,101.896 105.896,101 107,101 L118.972,101 C118.954,103.395 119,105 119,105 C119,107.209 120.791,109 123,109 L127,109 L127,127 L127,127 Z M121,99 L121,99.028 C120.872,99.028 120.338,98.979 119,99 L107,99 C104.791,99 103,100.791 103,103 L103,127 C103,129.209 104.791,131 107,131 L125,131 C127.209,131 129,129.209 129,127 L129,107 L121,99 L121,99 Z"
                                    id="text-document" sketch:type="MSShapeGroup"></path>
                            </g>
                        </g>
                    </g>
                </svg>
                <p class="flex-1 inline ms-2">@lang('ui.user_guide')</p>
            </a>
        @endif


        @if(\App\Helpers\Configs::get('allowSubscriptions' , 0))
            <a id="side_adsList"
               class="w-full inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'pricing') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
               href="{{ route('pricing') }}" wire:navigate.hover>
                <svg class="inline-block size-6 " viewBox="0 0 24 24"
                     fill="none"
                     xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0"
                              d="M4.8057 5.70615C5.39093 4.87011 5.68354 4.45209 6.11769 4.22604C6.55184 4 7.0621 4 8.08262 4H12H15.9174C16.9379 4 17.4482 4 17.8823 4.22604C18.3165 4.45209 18.6091 4.87011 19.1943 5.70615L19.7915 6.55926C20.6145 7.73493 21.0259 8.32277 21.0064 8.98546C20.9869 9.64815 20.5415 10.2107 19.6507 11.3359L14.375 18C13.6417 18.9263 13.275 19.3895 12.8472 19.5895C12.3103 19.8406 11.6897 19.8406 11.1528 19.5895C10.725 19.3895 10.3583 18.9263 9.625 18L4.34927 11.3359C3.4585 10.2107 3.01312 9.64815 2.99359 8.98546C2.97407 8.32277 3.38555 7.73493 4.20852 6.55926L4.8057 5.70615Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M4.8057 5.70615C5.39093 4.87011 5.68354 4.45209 6.11769 4.22604C6.55184 4 7.0621 4 8.08262 4H12H15.9174C16.9379 4 17.4482 4 17.8823 4.22604C18.3165 4.45209 18.6091 4.87011 19.1943 5.70615L19.7915 6.55926C20.6144 7.73493 21.0259 8.32277 21.0064 8.98546C20.9869 9.64815 20.5415 10.2107 19.6507 11.3359L14.375 18V18C13.6417 18.9263 13.275 19.3895 12.8472 19.5895C12.3103 19.8406 11.6897 19.8406 11.1528 19.5895C10.725 19.3895 10.3583 18.9263 9.625 18V18L4.34927 11.3359C3.4585 10.2107 3.01312 9.64815 2.99359 8.98546C2.97407 8.32277 3.38555 7.73493 4.20852 6.55926L4.8057 5.70615Z"
                            stroke="CurrentColor" stroke-width="1.8" stroke-linejoin="round"></path>
                        <path d="M9 7.5L8.5 8.25V8.25C8.20344 8.69484 8.23479 9.28176 8.57706 9.69247L10.5 12"
                              stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
                @lang('ui.pricing')
            </a>
        @endif

        @if(\App\Helpers\Configs::get('show_terms_in_sidebar' , 1))
            <a class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('terms') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
               href="{{ route('terms') }}" wire:navigate>
                <svg class="inline-block size-6 " viewBox="0 0 24 24"
                     fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M20.5902 10.5501V7.12006C20.5902 5.89006 19.6502 4.53006 18.5002 4.10006L13.5102 2.23006C12.6802 1.92006 11.3202 1.92006 10.4902 2.23006L5.50016 4.11006C4.35016 4.54006 3.41016 5.90006 3.41016 7.12006V14.5501C3.41016 15.7301 4.19016 17.2801 5.14016 17.9901L9.44016 21.2001C10.1402 21.7401 11.0702 22.0001 12.0002 22.0001"
                            stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path opacity="1"
                              d="M16 20C18.2091 20 20 18.2091 20 16C20 13.7909 18.2091 12 16 12C13.7909 12 12 13.7909 12 16C12 18.2091 13.7909 20 16 20Z"
                              stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                        <path opacity="1" d="M20.9955 21H21.0045" stroke="CurrentColor" stroke-width="1.8"
                              stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                </svg>
                @lang('ui.terms')
            </a>
        @endif

        @if(\App\Helpers\Configs::get('sidebar_links', 0) != 0)
            @foreach(json_decode(\App\Helpers\Configs::get('sidebar_links') , true) as $link)
                @php
                    $rel = $link['rel'] ?? null;
                    $rel = is_string($rel) ? trim($rel) : $rel;
                    $relCheck = is_string($rel) ? strtolower($rel) : $rel;
                @endphp
                <a class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 duration-100 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                   href="{{ $link['link'] }}"
                   @if(!empty($rel) && $relCheck !== 'follow') rel="{{ $rel }}" @endif
                   target="{{ $link['target'] ?? '_blank' }}">
                    @if($link['icon'])
                        {!! str_replace('sidebar_custom_link' , 'size-6 inline-block ' , $link['icon'] ) !!}
                    @else
                        <svg class="inline-block size-6 "
                             viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M12.7917 15.7991L14.2223 14.3676C16.5926 11.9959 16.5926 8.15054 14.2223 5.7788C11.8521 3.40707 8.0091 3.40707 5.63885 5.7788L2.77769 8.64174C0.407436 11.0135 0.407436 14.8588 2.77769 17.2306C3.87688 18.3304 5.29279 18.9202 6.73165 19"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path
                                    d="M11.2083 8.20092L9.77769 9.63239C7.40744 12.0041 7.40744 15.8495 9.77769 18.2212C12.1479 20.5929 15.9909 20.5929 18.3612 18.2212L21.2223 15.3583C23.5926 12.9865 23.5926 9.14118 21.2223 6.76945C20.1231 5.66957 18.7072 5.07976 17.2683 5"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            </g>
                        </svg>
                    @endif
                    {{ $link['title'] }}
                </a>
            @endforeach
        @endif

        @if(\App\Helpers\Configs::get('show_contact_us_in_sidebar' , 1))
            <a class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('support') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
               href="{{ route('support') }}" wire:navigate.hover>
                <svg class="inline-block size-6 " viewBox="0 0 24 24"
                     role="img" xmlns="http://www.w3.org/2000/svg" aria-labelledby="supportIconTitle"
                     stroke="CurrentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" color="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier"><title id="supportIconTitle">Support</title>
                        <path
                            d="M18,9 L16,9 C14.8954305,9 14,9.8954305 14,11 L14,13 C14,14.1045695 14.8954305,15 16,15 L16,15 C17.1045695,15 18,14.1045695 18,13 L18,9 C18,4.02943725 13.9705627,0 9,0 C4.02943725,0 0,4.02943725 0,9 L0,13 C1.3527075e-16,14.1045695 0.8954305,15 2,15 L2,15 C3.1045695,15 4,14.1045695 4,13 L4,11 C4,9.8954305 3.1045695,9 2,9 L0,9"
                            transform="translate(3 3)"></path>
                        <path d="M21,14 L21,18 C21,20 20.3333333,21 19,21 C17.6666667,21 16,21 14,21"></path>
                    </g>
                </svg>
                @lang('ui.contact_us')
            </a>
        @endif

        @if((\App\Helpers\Configs::get('show_about_us_in_sidebar' , 1)))
            <a class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('about') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
               href="{{ route('about') }}" wire:navigate.hover>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                     stroke="currentColor"
                     class="inline-block p-0 size-6 ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                </svg>
                @lang('ui.about_us')
            </a>
        @endif

        @guest
            <a id="side_login"
               class="w-full inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'users') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100 flex flex-row items-center gap-2"
               href="{{ route('login') }}" wire:navigate.hover>
                <svg class="inline-block size-6 "
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                     stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round"
                          d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                </svg>
                @lang('ui.login')
            </a>
        @endguest

        <div class="w-24 mx-auto mt-4" wire:ignore>
            {!! \App\Helpers\Configs::get('enamad_html' , null) !!}
        </div>
        @if(\App\Helpers\Configs::get('show_stats_in_sidebar' , 0))
            <livewire:listing::widgets.stats-widget lazy="on-load"/>
        @endif

        @if(\App\Helpers\Configs::get('show_social_links_in','sidebar') == 'sidebar')
            @include('widgets.SocialMedia')
        @endif
    </div>
</div>
                                          