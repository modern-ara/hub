<div style="position:relative;overflow:hidden;width:100%;height:100%"
     :class="show_search === true ? 'blur-md opacity-50' : ''">
    <div
        style="position: absolute;inset: 0px;overflow: scroll;margin-left: -17px;margin-bottom: -17px;padding-left: 17px"
        style="z-index: 99 !important;"
        class="z-50 text-sm font-light dark:text-neutral-100 text-neutral-700 scrollbar-hide">
        <div class="mt-4  md:mt-0"></div>

        <a id="side_home"
           class=" w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('home') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} flex flex-row items-center gap-2"
           href="{{ route('home') }}" wire:navigate.hover>
            <svg class="inline-block opacity-50 size-6 ltr:rotate-180" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg"
                 stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="CurrentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"></path>
                </g>
            </svg>
            @lang('ui.back_to_home')
        </a>

        @php
            $shouldOpen = str_contains($_SERVER['REQUEST_URI'] , 'MyAds');
        @endphp

        <div x-data="{ MyAdsDropDown: {{ $shouldOpen ? 'true' : 'false' }}  }">
            <a @click="MyAdsDropDown = !MyAdsDropDown"
               class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 rounded-full"
               href="javascript:void(0)">
                <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="1"
                              d="M12.1605 10.87C12.0605 10.86 11.9405 10.86 11.8305 10.87C9.45055 10.79 7.56055 8.84 7.56055 6.44C7.56055 3.99 9.54055 2 12.0005 2C14.4505 2 16.4405 3.99 16.4405 6.44C16.4305 8.84 14.5405 10.79 12.1605 10.87Z"
                              stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                        <path
                            d="M7.1607 14.56C4.7407 16.18 4.7407 18.82 7.1607 20.43C9.9107 22.27 14.4207 22.27 17.1707 20.43C19.5907 18.81 19.5907 16.17 17.1707 14.56C14.4307 12.73 9.9207 12.73 7.1607 14.56Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </g>
                </svg>
                @lang('ads.my_ads')

                <svg :class="{ 'rotate-180': MyAdsDropDown }"
                     class="inline-block transition-opacity size-4 me-2"
                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                    <path
                        d="M8.12 9.29L12 13.17l3.88-3.88a1 1 0 111.41 1.42l-4.59 4.59a1 1 0 01-1.41 0l-4.59-4.59a1 1 0 111.41-1.42z"/>
                </svg>
            </a>

            <div x-show="MyAdsDropDown"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-screen"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 max-h-screen"
                 x-transition:leave-end="opacity-0 max-h-0"
                 style="display: none"
                 class="py-2 space-y-2 overflow-hidden ps-4">

                <a href="{{ route('ads.index' , ['default_tab' => 'published']) }}" wire:navigate
                    @class([
                                 'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                 'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => str_contains($_SERVER['REQUEST_URI'] , 'default_tab=published')
                                ])>
                    <svg class="size-6 me-2" fill="CurrentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path fill-rule="evenodd"
                                  d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M12,4 C7.581722,4 4,7.581722 4,12 C4,16.418278 7.581722,20 12,20 C16.418278,20 20,16.418278 20,12 C20,7.581722 16.418278,4 12,4 Z M15.2928932,8.29289322 L10,13.5857864 L8.70710678,12.2928932 C8.31658249,11.9023689 7.68341751,11.9023689 7.29289322,12.2928932 C6.90236893,12.6834175 6.90236893,13.3165825 7.29289322,13.7071068 L9.29289322,15.7071068 C9.68341751,16.0976311 10.3165825,16.0976311 10.7071068,15.7071068 L16.7071068,9.70710678 C17.0976311,9.31658249 17.0976311,8.68341751 16.7071068,8.29289322 C16.3165825,7.90236893 15.6834175,7.90236893 15.2928932,8.29289322 Z"></path>
                        </g>
                    </svg>
                    @lang('ui.published')
                </a>

                <a href="{{ route('ads.index') }}?default_tab=awaiting"
                    @class([
                             'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                             'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => str_contains($_SERVER['REQUEST_URI'] , 'default_tab=awaiting')
                            ])>
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M12 7V12L9.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    @lang('ui.awaiting_review')
                </a>

                <a href="{{ route('ads.index' , ['default_tab' => 'rejected']) }}"
                    @class([
                             'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                             'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => str_contains($_SERVER['REQUEST_URI'] , 'default_tab=rejected')
                            ])>
                    <svg class="size-6 me-2" fill="CurrentColor" viewBox="0 0 64 64" version="1.1"
                         xmlns="http://www.w3.org/2000/svg"
                         xml:space="preserve" xmlns:serif="http://www.serif.com/"
                         style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;"><g
                            id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <rect id="Icons" x="-256" y="-256" width="1280" height="800" style="fill:none;"></rect>
                            <g id="Icons1" serif:id="Icons">
                                <g id="Strike"></g>
                                <g id="H1"></g>
                                <g id="H2"></g>
                                <g id="H3"></g>
                                <g id="list-ul"></g>
                                <g id="hamburger-1"></g>
                                <g id="hamburger-2"></g>
                                <g id="list-ol"></g>
                                <g id="list-task"></g>
                                <g id="trash"></g>
                                <g id="vertical-menu"></g>
                                <g id="horizontal-menu"></g>
                                <g id="sidebar-2"></g>
                                <g id="Pen"></g>
                                <g id="Pen1" serif:id="Pen"></g>
                                <g id="clock"></g>
                                <g id="external-link"></g>
                                <g id="hr"></g>
                                <g id="info"></g>
                                <g id="warning"></g>
                                <g id="plus-circle"></g>
                                <path id="denied"
                                      d="M32.266,7.951c13.246,0 24,10.754 24,24c0,13.246 -10.754,24 -24,24c-13.246,0 -24,-10.754 -24,-24c0,-13.246 10.754,-24 24,-24Zm-15.616,11.465c-2.759,3.433 -4.411,7.792 -4.411,12.535c0,11.053 8.974,20.027 20.027,20.027c4.743,0 9.102,-1.652 12.534,-4.411l-28.15,-28.151Zm31.048,25.295c2.87,-3.466 4.596,-7.913 4.596,-12.76c0,-11.054 -8.974,-20.028 -20.028,-20.028c-4.847,0 -9.294,1.726 -12.76,4.596l28.192,28.192Z"></path>
                                <g id="minus-circle"></g>
                                <g id="vue"></g>
                                <g id="cog"></g>
                                <g id="logo"></g>
                                <g id="radio-check"></g>
                                <g id="eye-slash"></g>
                                <g id="eye"></g>
                                <g id="toggle-off"></g>
                                <g id="shredder"></g>
                                <g id="spinner--loading--dots-" serif:id="spinner [loading, dots]"></g>
                                <g id="react"></g>
                                <g id="check-selected"></g>
                                <g id="turn-off"></g>
                                <g id="code-block"></g>
                                <g id="user"></g>
                                <g id="coffee-bean"></g>
                                <g id="coffee-beans">
                                    <g id="coffee-bean1" serif:id="coffee-bean"></g>
                                </g>
                                <g id="coffee-bean-filled"></g>
                                <g id="coffee-beans-filled">
                                    <g id="coffee-bean2" serif:id="coffee-bean"></g>
                                </g>
                                <g id="clipboard"></g>
                                <g id="clipboard-paste"></g>
                                <g id="clipboard-copy"></g>
                                <g id="Layer1"></g>
                            </g>
                        </g></svg>
                    @lang('ui.rejected')
                </a>

                <a href="{{ route('my_archived_ads') }}"
                    @class([
                             'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                             'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('my_archived_ads')
                            ])>
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M15.5777 3.38197L17.5777 4.43152C19.7294 5.56066 20.8052 6.12523 21.4026 7.13974C22 8.15425 22 9.41667 22 11.9415V12.0585C22 14.5833 22 15.8458 21.4026 16.8603C20.8052 17.8748 19.7294 18.4393 17.5777 19.5685L15.5777 20.618C13.8221 21.5393 12.9443 22 12 22C11.0557 22 10.1779 21.5393 8.42229 20.618L6.42229 19.5685C4.27063 18.4393 3.19479 17.8748 2.5974 16.8603C2 15.8458 2 14.5833 2 12.0585V11.9415C2 9.41667 2 8.15425 2.5974 7.13974C3.19479 6.12523 4.27063 5.56066 6.42229 4.43152L8.42229 3.38197C10.1779 2.46066 11.0557 2 12 2C12.9443 2 13.8221 2.46066 15.5777 3.38197Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path
                                d="M21 7.5L17 9.5M12 12L3 7.5M12 12V21.5M12 12C12 12 14.7426 10.6287 16.5 9.75C16.6953 9.65237 17 9.5 17 9.5M17 9.5V13M17 9.5L7.5 4.5"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </g>
                    </svg>
                    @lang('ui.archived_deleted')
                </a>

            </div>
        </div>

        @if(\App\Helpers\Configs::get('Business_module', 0) && \App\Helpers\Configs::get('Listing_module', 1))
            <a class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->routeIs('business.*') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} flex flex-row items-center gap-2"
               href="{{ route('business.dashboard') }}" wire:navigate>
                <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M4 21V8l8-5 8 5v13M8 21v-7h8v7M3 21h18" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @lang('business::business.manage_business')
            </a>
        @endif

        @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
            <a class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->routeIs('digitalfile.my_downloads') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} flex flex-row items-center gap-2"
               href="{{ route('digitalfile.my_downloads') }}" wire:navigate>
                <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 10v6m0 0l-3-3m3 3l3-3M7 7h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2z"/>
                </svg>
                @lang('digitalfile::digitalfile.my_downloads')
            </a>
        @endif

        @if(!\App\Helpers\Tools::isMobile())
            <a id="side_saved_ads"
               class=" w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('bookmarks') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} flex flex-row items-center gap-2"
               href="{{ route('bookmarks') }}" wire:navigate.hover>
                <svg class="inline-block size-6" viewBox=" 0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M9 5.25C8.58579 5.25 8.25 5.58579 8.25 6C8.25 6.41421 8.58579 6.75 9 6.75H15C15.4142 6.75 15.75 6.41421 15.75 6C15.75 5.58579 15.4142 5.25 15 5.25H9Z"
                            fill="CurrentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M11.9425 1.25C9.86994 1.24999 8.23716 1.24997 6.96128 1.42337C5.65122 1.60141 4.60609 1.97468 3.78484 2.80484C2.96469 3.63387 2.59692 4.68702 2.4213 6.00741C2.24998 7.29551 2.24999 8.94462 2.25 11.0411V16.139C2.24999 17.6466 2.24998 18.8402 2.34601 19.7388C2.44091 20.6269 2.64447 21.428 3.22584 21.9638C3.69226 22.3937 4.28211 22.6646 4.91165 22.7367C5.69912 22.8268 6.43439 22.4508 7.15868 21.9377C7.89163 21.4185 8.78075 20.6321 9.90254 19.6399L9.93905 19.6076C10.4591 19.1476 10.8112 18.8372 11.105 18.6224C11.3889 18.4148 11.5623 18.3397 11.7084 18.3103C11.9009 18.2715 12.0991 18.2715 12.2916 18.3103C12.4377 18.3397 12.6111 18.4148 12.895 18.6224C13.1888 18.8372 13.5409 19.1476 14.061 19.6076L14.0975 19.64C15.2193 20.6321 16.1084 21.4186 16.8413 21.9377C17.5656 22.4508 18.3009 22.8268 19.0883 22.7367C19.7179 22.6646 20.3077 22.3937 20.7742 21.9638C21.3555 21.428 21.5591 20.6269 21.654 19.7388C21.75 18.8402 21.75 17.6466 21.75 16.139V11.041C21.75 8.94462 21.75 7.2955 21.5787 6.00741C21.4031 4.68702 21.0353 3.63387 20.2152 2.80484C19.3939 1.97468 18.3488 1.60141 17.0387 1.42337C15.7628 1.24997 14.1301 1.24999 12.0575 1.25H11.9425ZM4.8512 3.85977C5.34797 3.35762 6.02251 3.06474 7.16328 2.90971C8.32645 2.75163 9.85725 2.75 12 2.75C14.1427 2.75 15.6736 2.75163 16.8367 2.90971C17.9775 3.06474 18.652 3.35762 19.1488 3.85977C19.6467 4.36303 19.9379 5.04819 20.0918 6.20518C20.2484 7.38292 20.25 8.93223 20.25 11.0975V16.0909C20.25 17.6572 20.249 18.7702 20.1625 19.5794C20.0739 20.4088 19.9104 20.72 19.7576 20.8608C19.5238 21.0763 19.2298 21.2107 18.9178 21.2464C18.7182 21.2692 18.3835 21.192 17.7083 20.7137C17.0497 20.2472 16.2211 19.5157 15.0547 18.484L15.0286 18.4609C14.5413 18.0299 14.1372 17.6725 13.7804 17.4116C13.4074 17.1388 13.0312 16.9292 12.5878 16.8398C12.1998 16.7617 11.8002 16.7617 11.4122 16.8398C10.9688 16.9292 10.5926 17.1388 10.2196 17.4116C9.86283 17.6725 9.45871 18.0299 8.97146 18.4609L8.94527 18.484C7.77887 19.5157 6.95026 20.2472 6.29165 20.7137C5.61646 21.192 5.28182 21.2692 5.08218 21.2464C4.77019 21.2107 4.47617 21.0763 4.24237 20.8608C4.08963 20.72 3.92614 20.4088 3.83752 19.5794C3.75104 18.7702 3.75 17.6572 3.75 16.0909V11.0975C3.75 8.93223 3.75156 7.38292 3.90821 6.20518C4.06209 5.04819 4.35333 4.36303 4.8512 3.85977Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
                @lang('messages.bookmarks_and_notes')
            </a>
        @endif

        {{--
        <a id="side_blog" class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('blog') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} hidden md:block"
           href="{{ route('blog') }}" wire:navigate>

            <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracurrentColorerCarrier" stroke-linecurrentcap="round" stroke-linejoin="round"></g><g id="SVGRepo_icurrentColoronCarrier"> <path d="M12 5.854V20.9999" stroke="currentColor" stroke-width="1.8"></path> <path d="M5 9L9 10" stroke="currentColor" stroke-width="1.8" stroke-linecurrentcap="round"></path> <path d="M19 9L15 10" stroke="currentColor" stroke-width="1.8" stroke-linecurrentcap="round"></path> <path d="M5 13L9 14" stroke="currentColor" stroke-width="1.8" stroke-linecurrentcap="round"></path> <path d="M19 13L15 14" stroke="currentColor" stroke-width="1.8" stroke-linecurrentcap="round"></path> <path d="M20.082 3.01775L20.1081 3.76729L20.082 3.01775ZM16.5 3.48744L16.2849 2.76895V2.76895L16.5 3.48744ZM13.6738 4.80275L13.2982 4.15363L13.2982 4.15363L13.6738 4.80275ZM3.9824 3.07489L3.93639 3.82348L3.9824 3.07489ZM7 3.48744L7.19136 2.76227V2.76227L7 3.48744ZM10.2823 4.87546L9.93167 5.53847L10.2823 4.87546ZM13.6276 20.0692L13.9804 20.7311L13.6276 20.0692ZM17 18.6334L16.8086 17.9082H16.8086L17 18.6334ZM19.9851 18.2228L20.032 18.9714L19.9851 18.2228ZM10.3724 20.0692L10.0196 20.7311H10.0196L10.3724 20.0692ZM7 18.6334L7.19136 17.9082H7.19136L7 18.6334ZM4.01486 18.2228L3.96804 18.9714H3.96804L4.01486 18.2228ZM22.75 10.5384C22.75 10.1242 22.4142 9.78839 22 9.78839C21.5858 9.78839 21.25 10.1242 21.25 10.5384H22.75ZM21.25 7C21.25 7.41421 21.5858 7.75 22 7.75C22.4142 7.75 22.75 7.41421 22.75 7H21.25ZM1.25 10.5707C1.25 10.9849 1.58579 11.3207 2 11.3207C2.41421 11.3207 2.75 10.9849 2.75 10.5707H1.25ZM2.75 14C2.75 13.5858 2.41421 13.25 2 13.25C1.58579 13.25 1.25 13.5858 1.25 14H2.75ZM20.0559 2.2682C18.9175 2.30785 17.4296 2.42627 16.2849 2.76895L16.7151 4.20594C17.6643 3.92179 18.9892 3.80627 20.1081 3.76729L20.0559 2.2682ZM16.2849 2.76895C15.2899 3.06684 14.1706 3.64868 13.2982 4.15363L14.0495 5.45188C14.9 4.95969 15.8949 4.45149 16.7151 4.20594L16.2849 2.76895ZM3.93639 3.82348C4.90238 3.88285 5.99643 3.99829 6.80864 4.21262L7.19136 2.76227C6.23055 2.50873 5.01517 2.38695 4.02841 2.3263L3.93639 3.82348ZM6.80864 4.21262C7.77076 4.46651 8.95486 5.02196 9.93167 5.53847L10.6328 4.21244C9.63736 3.68606 8.32766 3.06211 7.19136 2.76227L6.80864 4.21262ZM13.9804 20.7311C14.9714 20.2028 16.1988 19.6205 17.1914 19.3585L16.8086 17.9082C15.6383 18.217 14.2827 18.8701 13.2748 19.4074L13.9804 20.7311ZM17.1914 19.3585C17.9943 19.1466 19.0732 19.0313 20.032 18.9714L19.9383 17.4743C18.9582 17.5356 17.7591 17.6574 16.8086 17.9082L17.1914 19.3585ZM10.7252 19.4074C9.71727 18.8701 8.3617 18.217 7.19136 17.9082L6.80864 19.3585C7.8012 19.6205 9.0286 20.2028 10.0196 20.7311L10.7252 19.4074ZM7.19136 17.9082C6.24092 17.6574 5.04176 17.5356 4.06168 17.4743L3.96804 18.9714C4.9268 19.0313 6.00566 19.1466 6.80864 19.3585L7.19136 17.9082ZM21.25 16.1436C21.25 16.8293 20.6817 17.4278 19.9383 17.4743L20.032 18.9714C21.5062 18.8791 22.75 17.6798 22.75 16.1436H21.25ZM22.75 4.93319C22.75 3.46989 21.5847 2.21495 20.0559 2.2682L20.1081 3.76729C20.7229 3.74588 21.25 4.25161 21.25 4.93319H22.75ZM1.25 16.1436C1.25 17.6798 2.49378 18.8791 3.96804 18.9714L4.06168 17.4743C3.31831 17.4278 2.75 16.8293 2.75 16.1436H1.25ZM13.2748 19.4074C12.4825 19.8297 11.5175 19.8297 10.7252 19.4074L10.0196 20.7311C11.2529 21.3885 12.7471 21.3885 13.9804 20.7311L13.2748 19.4074ZM13.2982 4.15363C12.4801 4.62709 11.4617 4.6507 10.6328 4.21244L9.93167 5.53847C11.2239 6.22177 12.791 6.18025 14.0495 5.45188L13.2982 4.15363ZM2.75 4.9978C2.75 4.30062 3.30243 3.78451 3.93639 3.82348L4.02841 2.3263C2.47017 2.23053 1.25 3.49864 1.25 4.9978H2.75ZM22.75 16.1436V10.5384H21.25V16.1436H22.75ZM22.75 7V4.93319H21.25V7H22.75ZM2.75 10.5707V4.9978H1.25V10.5707H2.75ZM2.75 16.1436V14H1.25V16.1436H2.75Z" fill="currentColor"></path> </g></svg>

            @lang('ui.mag')
        </a>
        --}}

        @if(\App\Helpers\Configs::get('allow_secure_payment' , 0))
            @php
                $shouldOpen = str_contains($_SERVER['REQUEST_URI'] , 'Secure');
            @endphp
            <div x-data="{ SecurePaymentDropDown: {{ $shouldOpen ? 'true' : 'false' }}  }">
                <a @click="SecurePaymentDropDown = !SecurePaymentDropDown"
                   class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 rounded-full"
                   href="javascript:void(0)">
                    <svg class="inline-block size-6" viewBox=" 0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                         fill="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <g>
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path fill-rule="nonzero"
                                      d="M11 2l7.298 2.28a1 1 0 0 1 .702.955V7h2a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1l-3.22.001c-.387.51-.857.96-1.4 1.33L11 22l-5.38-3.668A6 6 0 0 1 3 13.374V5.235a1 1 0 0 1 .702-.954L11 2zm0 2.094L5 5.97v7.404a4 4 0 0 0 1.558 3.169l.189.136L11 19.58 14.782 17H10a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h7V5.97l-6-1.876zM11 12v3h9v-3h-9zm0-2h9V9h-9v1z"></path>
                            </g>
                        </g>
                    </svg>
                    @lang('wallet.secure_payments')

                    <svg :class="{ 'rotate-180': SecurePaymentDropDown }"
                         class="inline-block transition-opacity size-4 me-2"
                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                        <path
                            d="M8.12 9.29L12 13.17l3.88-3.88a1 1 0 111.41 1.42l-4.59 4.59a1 1 0 01-1.41 0l-4.59-4.59a1 1 0 111.41-1.42z"/>
                    </svg>
                </a>

                <div x-show="SecurePaymentDropDown"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 max-h-0"
                     x-transition:enter-end="opacity-100 max-h-screen"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 max-h-screen"
                     x-transition:leave-end="opacity-0 max-h-0"
                     style="display: none"
                     class="py-2 space-y-2 overflow-hidden ps-4">

                    <a href="{{ route('my_secure_payments') }}" wire:navigate
                        @class([
                                     'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                     'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('my_secure_payments')
                                    ])>
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="1"
                                      d="M12.1605 10.87C12.0605 10.86 11.9405 10.86 11.8305 10.87C9.45055 10.79 7.56055 8.84 7.56055 6.44C7.56055 3.99 9.54055 2 12.0005 2C14.4505 2 16.4405 3.99 16.4405 6.44C16.4305 8.84 14.5405 10.79 12.1605 10.87Z"
                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                                <path
                                    d="M7.1607 14.56C4.7407 16.18 4.7407 18.82 7.1607 20.43C9.9107 22.27 14.4207 22.27 17.1707 20.43C19.5907 18.81 19.5907 16.17 17.1707 14.56C14.4307 12.73 9.9207 12.73 7.1607 14.56Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        @lang('ui.my_payment_requests')
                    </a>

                    <a href="{{ route('secure_payments_to_me') }}"
                        @class([
                                 'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                 'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('secure_payments_to_me')
                                ])>
                        <svg class="size-6 me-2" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
                             fill="CurrentColor"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill="CurrentColor"
                                      d="M864 409.6a192 192 0 0 1-37.888 349.44A256.064 256.064 0 0 1 576 960h-96a32 32 0 1 1 0-64h96a192.064 192.064 0 0 0 181.12-128H736a32 32 0 0 1-32-32V416a32 32 0 0 1 32-32h32c10.368 0 20.544.832 30.528 2.432a288 288 0 0 0-573.056 0A193.235 193.235 0 0 1 256 384h32a32 32 0 0 1 32 32v320a32 32 0 0 1-32 32h-32a192 192 0 0 1-96-358.4 352 352 0 0 1 704 0zM256 448a128 128 0 1 0 0 256V448zm640 128a128 128 0 0 0-128-128v256a128 128 0 0 0 128-128z"></path>
                            </g>
                        </svg>
                        @lang('ui.requests_to_me')
                    </a>
                </div>
            </div>
        @endif

        @php
            $shouldOpen = str_contains($_SERVER['REQUEST_URI'] , 'wallet');
        @endphp

        <div x-data="{ WalletDropDown: {{ $shouldOpen ? 'true' : 'false' }}  }">
            <a @click="WalletDropDown = !WalletDropDown"
               class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 rounded-full"
               href="javascript:void(0)">
                <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M19 12C19 12.5523 18.5523 13 18 13C17.4477 13 17 12.5523 17 12C17 11.4477 17.4477 11 18 11C18.5523 11 19 11.4477 19 12Z"
                            fill="CurrentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M9.94358 3.25H13.0564C14.8942 3.24998 16.3498 3.24997 17.489 3.40314C18.6614 3.56076 19.6104 3.89288 20.3588 4.64124C21.2831 5.56563 21.5777 6.80363 21.6847 8.41008C22.2619 8.6641 22.6978 9.2013 22.7458 9.88179C22.7501 9.94199 22.75 10.0069 22.75 10.067C22.75 10.0725 22.75 10.0779 22.75 10.0833V13.9167C22.75 13.9221 22.75 13.9275 22.75 13.933C22.75 13.9931 22.7501 14.058 22.7458 14.1182C22.6978 14.7987 22.2619 15.3359 21.6847 15.5899C21.5777 17.1964 21.2831 18.4344 20.3588 19.3588C19.6104 20.1071 18.6614 20.4392 17.489 20.5969C16.3498 20.75 14.8942 20.75 13.0564 20.75H9.94359C8.10583 20.75 6.65019 20.75 5.51098 20.5969C4.33856 20.4392 3.38961 20.1071 2.64124 19.3588C1.89288 18.6104 1.56076 17.6614 1.40314 16.489C1.24997 15.3498 1.24998 13.8942 1.25 12.0564V11.9436C1.24998 10.1058 1.24997 8.65019 1.40314 7.51098C1.56076 6.33856 1.89288 5.38961 2.64124 4.64124C3.38961 3.89288 4.33856 3.56076 5.51098 3.40314C6.65019 3.24997 8.10582 3.24998 9.94358 3.25ZM20.1679 15.75H18.2308C16.0856 15.75 14.25 14.1224 14.25 12C14.25 9.87756 16.0856 8.25 18.2308 8.25H20.1679C20.0541 6.90855 19.7966 6.20043 19.2981 5.7019C18.8749 5.27869 18.2952 5.02502 17.2892 4.88976C16.2615 4.75159 14.9068 4.75 13 4.75H10C8.09318 4.75 6.73851 4.75159 5.71085 4.88976C4.70476 5.02502 4.12511 5.27869 3.7019 5.7019C3.27869 6.12511 3.02502 6.70476 2.88976 7.71085C2.75159 8.73851 2.75 10.0932 2.75 12C2.75 13.9068 2.75159 15.2615 2.88976 16.2892C3.02502 17.2952 3.27869 17.8749 3.7019 18.2981C4.12511 18.7213 4.70476 18.975 5.71085 19.1102C6.73851 19.2484 8.09318 19.25 10 19.25H13C14.9068 19.25 16.2615 19.2484 17.2892 19.1102C18.2952 18.975 18.8749 18.7213 19.2981 18.2981C19.7966 17.7996 20.0541 17.0915 20.1679 15.75ZM5.25 8C5.25 7.58579 5.58579 7.25 6 7.25H10C10.4142 7.25 10.75 7.58579 10.75 8C10.75 8.41421 10.4142 8.75 10 8.75H6C5.58579 8.75 5.25 8.41421 5.25 8ZM20.9235 9.75023C20.9032 9.75001 20.8766 9.75 20.8333 9.75H18.2308C16.8074 9.75 15.75 10.8087 15.75 12C15.75 13.1913 16.8074 14.25 18.2308 14.25H20.8333C20.8766 14.25 20.9032 14.25 20.9235 14.2498C20.936 14.2496 20.9426 14.2495 20.9457 14.2493L20.9479 14.2492C21.1541 14.2367 21.2427 14.0976 21.2495 14.0139C21.2495 14.0139 21.2497 14.0076 21.2498 13.9986C21.25 13.9808 21.25 13.9572 21.25 13.9167V10.0833C21.25 10.0428 21.25 10.0192 21.2498 10.0014C21.2497 9.99238 21.2495 9.98609 21.2495 9.98609C21.2427 9.90242 21.1541 9.7633 20.9479 9.75076C20.9479 9.75076 20.943 9.75043 20.9235 9.75023Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
                @lang('wallet.wallet')
                <svg :class="{ 'rotate-180': WalletDropDown }"
                     class="inline-block transition-opacity size-4 me-2"
                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                    <path
                        d="M8.12 9.29L12 13.17l3.88-3.88a1 1 0 111.41 1.42l-4.59 4.59a1 1 0 01-1.41 0l-4.59-4.59a1 1 0 111.41-1.42z"/>
                </svg>
            </a>

            <div x-show="WalletDropDown"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-screen"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 max-h-screen"
                 x-transition:leave-end="opacity-0 max-h-0"
                 style="display: none"
                 class="py-2 space-y-2 overflow-hidden ps-4">

                <a href="{{ route('wallet') }}" wire:navigate
                    @class([
                                 'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                 'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('wallet')
                                ])>
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M19 12C19 12.5523 18.5523 13 18 13C17.4477 13 17 12.5523 17 12C17 11.4477 17.4477 11 18 11C18.5523 11 19 11.4477 19 12Z"
                                fill="CurrentColor"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M9.94358 3.25H13.0564C14.8942 3.24998 16.3498 3.24997 17.489 3.40314C18.6614 3.56076 19.6104 3.89288 20.3588 4.64124C21.2831 5.56563 21.5777 6.80363 21.6847 8.41008C22.2619 8.6641 22.6978 9.2013 22.7458 9.88179C22.7501 9.94199 22.75 10.0069 22.75 10.067C22.75 10.0725 22.75 10.0779 22.75 10.0833V13.9167C22.75 13.9221 22.75 13.9275 22.75 13.933C22.75 13.9931 22.7501 14.058 22.7458 14.1182C22.6978 14.7987 22.2619 15.3359 21.6847 15.5899C21.5777 17.1964 21.2831 18.4344 20.3588 19.3588C19.6104 20.1071 18.6614 20.4392 17.489 20.5969C16.3498 20.75 14.8942 20.75 13.0564 20.75H9.94359C8.10583 20.75 6.65019 20.75 5.51098 20.5969C4.33856 20.4392 3.38961 20.1071 2.64124 19.3588C1.89288 18.6104 1.56076 17.6614 1.40314 16.489C1.24997 15.3498 1.24998 13.8942 1.25 12.0564V11.9436C1.24998 10.1058 1.24997 8.65019 1.40314 7.51098C1.56076 6.33856 1.89288 5.38961 2.64124 4.64124C3.38961 3.89288 4.33856 3.56076 5.51098 3.40314C6.65019 3.24997 8.10582 3.24998 9.94358 3.25ZM20.1679 15.75H18.2308C16.0856 15.75 14.25 14.1224 14.25 12C14.25 9.87756 16.0856 8.25 18.2308 8.25H20.1679C20.0541 6.90855 19.7966 6.20043 19.2981 5.7019C18.8749 5.27869 18.2952 5.02502 17.2892 4.88976C16.2615 4.75159 14.9068 4.75 13 4.75H10C8.09318 4.75 6.73851 4.75159 5.71085 4.88976C4.70476 5.02502 4.12511 5.27869 3.7019 5.7019C3.27869 6.12511 3.02502 6.70476 2.88976 7.71085C2.75159 8.73851 2.75 10.0932 2.75 12C2.75 13.9068 2.75159 15.2615 2.88976 16.2892C3.02502 17.2952 3.27869 17.8749 3.7019 18.2981C4.12511 18.7213 4.70476 18.975 5.71085 19.1102C6.73851 19.2484 8.09318 19.25 10 19.25H13C14.9068 19.25 16.2615 19.2484 17.2892 19.1102C18.2952 18.975 18.8749 18.7213 19.2981 18.2981C19.7966 17.7996 20.0541 17.0915 20.1679 15.75ZM5.25 8C5.25 7.58579 5.58579 7.25 6 7.25H10C10.4142 7.25 10.75 7.58579 10.75 8C10.75 8.41421 10.4142 8.75 10 8.75H6C5.58579 8.75 5.25 8.41421 5.25 8ZM20.9235 9.75023C20.9032 9.75001 20.8766 9.75 20.8333 9.75H18.2308C16.8074 9.75 15.75 10.8087 15.75 12C15.75 13.1913 16.8074 14.25 18.2308 14.25H20.8333C20.8766 14.25 20.9032 14.25 20.9235 14.2498C20.936 14.2496 20.9426 14.2495 20.9457 14.2493L20.9479 14.2492C21.1541 14.2367 21.2427 14.0976 21.2495 14.0139C21.2495 14.0139 21.2497 14.0076 21.2498 13.9986C21.25 13.9808 21.25 13.9572 21.25 13.9167V10.0833C21.25 10.0428 21.25 10.0192 21.2498 10.0014C21.2497 9.99238 21.2495 9.98609 21.2495 9.98609C21.2427 9.90242 21.1541 9.7633 20.9479 9.75076C20.9479 9.75076 20.943 9.75043 20.9235 9.75023Z"
                                  fill="CurrentColor"></path>
                        </g>
                    </svg>
                    @lang('wallet.balance_and_transactions')
                </a>

                <a href="{{ route('wallet_top_up') }}" wire:navigate
                    @class([
                                 'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                 'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('wallet_top_up')
                                ])>
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M14.2617 15.4385H9.26172" stroke="CurrentColor" stroke-width="1.5"
                                  stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M11.7617 12.998V17.998" stroke="CurrentColor" stroke-width="1.5"
                                  stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path
                                d="M12.66 2.51814L12.63 2.58814L9.72996 9.31814H6.87996C6.19996 9.31814 5.54996 9.45814 4.95996 9.70814L6.70996 5.52814L6.74996 5.42814L6.81996 5.26814C6.83996 5.20814 6.85996 5.14814 6.88996 5.09814C8.19996 2.06814 9.67996 1.37814 12.66 2.51814Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M18.05 9.51807C17.6 9.37807 17.12 9.31807 16.64 9.31807H9.72998L12.63 2.58807L12.66 2.51807C12.81 2.56807 12.95 2.63807 13.1 2.69807L15.31 3.62807C16.54 4.13807 17.4 4.66807 17.92 5.30807C18.02 5.42807 18.1 5.53807 18.17 5.66807C18.26 5.80807 18.33 5.94807 18.37 6.09807C18.41 6.18807 18.44 6.27807 18.46 6.35807C18.73 7.19807 18.57 8.22807 18.05 9.51807Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M21.5217 14.1984V16.1484C21.5217 16.3484 21.5117 16.5484 21.5017 16.7484C21.3117 20.2384 19.3617 21.9984 15.6617 21.9984H7.86172C7.62172 21.9984 7.38172 21.9784 7.15172 21.9484C3.97172 21.7384 2.27172 20.0384 2.06172 16.8584C2.03172 16.6284 2.01172 16.3884 2.01172 16.1484V14.1984C2.01172 12.1884 3.23172 10.4584 4.97172 9.70836C5.57172 9.45836 6.21172 9.31836 6.89172 9.31836H16.6517C17.1417 9.31836 17.6217 9.38836 18.0617 9.51836C20.0517 10.1284 21.5217 11.9884 21.5217 14.1984Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M6.71 5.52808L4.96 9.70808C3.22 10.4581 2 12.1881 2 14.1981V11.2681C2 8.42808 4.02 6.05808 6.71 5.52808Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M21.5186 11.2677V14.1977C21.5186 11.9977 20.0586 10.1277 18.0586 9.52766C18.5786 8.22766 18.7286 7.20766 18.4786 6.35766C18.4586 6.26766 18.4286 6.17766 18.3886 6.09766C20.2486 7.05766 21.5186 9.02766 21.5186 11.2677Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    @lang('wallet.wallet_top_up')
                </a>

                <a href="{{ route('wallet_withdrawal') }}" wire:navigate
                    @class([
                                 'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                 'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('wallet_withdrawal')
                                ])>
                    <svg class="size-6 me-2" viewBox="-0.5 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 10.9199V2.91992" stroke="CurrentColor" stroke-width="1.5"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                            <path d="M14.8008 6.11992L18.0008 2.91992L21.2008 6.11992" stroke="CurrentColor"
                                  stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path
                                d="M10.58 3.96997H6C4.93913 3.96997 3.92178 4.39146 3.17163 5.1416C2.42149 5.89175 2 6.9091 2 7.96997V17.97C2 19.0308 2.42149 20.0482 3.17163 20.7983C3.92178 21.5485 4.93913 21.97 6 21.97H18C19.0609 21.97 20.0783 21.5485 20.8284 20.7983C21.5786 20.0482 22 19.0308 22 17.97V13.8999"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M2 9.96997H5.37006C6.16571 9.96997 6.92872 10.286 7.49133 10.8486C8.05394 11.4112 8.37006 12.1743 8.37006 12.97C8.37006 13.7656 8.05394 14.5287 7.49133 15.0913C6.92872 15.6539 6.16571 15.97 5.37006 15.97H2"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    @lang('wallet.withdrawal_request')
                </a>

            </div>
        </div>

        @if(\App\Helpers\Configs::get('Tickets_module' , 0))

            {{-- Tickets Section --}}
            @php
                $shouldOpen = str_contains($_SERVER['REQUEST_URI'] , 'tickets');
            @endphp

            <div x-data="{ TicketsDropDown: {{ $shouldOpen ? 'true' : 'false' }}  }">
                <a @click="TicketsDropDown = !TicketsDropDown"
                   class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 rounded-full"
                   href="javascript:void(0)">
                    <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </g>
                    </svg>
                    {{ __('tickets.my_tickets') }}

                    <svg :class="{ 'rotate-180': TicketsDropDown }"
                         class="inline-block transition-opacity size-4 me-2"
                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                        <path
                            d="M8.12 9.29L12 13.17l3.88-3.88a1 1 0 111.41 1.42l-4.59 4.59a1 1 0 01-1.41 0l-4.59-4.59a1 1 0 111.41-1.42z"/>
                    </svg>
                </a>

                <div x-show="TicketsDropDown"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 max-h-0"
                     x-transition:enter-end="opacity-100 max-h-screen"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 max-h-screen"
                     x-transition:leave-end="opacity-0 max-h-0"
                     style="display: none"
                     class="py-2 space-y-2 overflow-hidden ps-4">

                    <a href="{{ route('tickets.index') }}" wire:navigate
                        @class([
                                     'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                     'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('tickets.index') || request()->route()->named('tickets.view')
                                    ])>
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </g>
                        </svg>
                        {{ __('tickets.my_tickets') }}
                    </a>

                    <a href="{{ route('tickets.create') }}" wire:navigate
                        @class([
                                     'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                     'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('tickets.create')
                                    ])>
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M12 4v16m8-8H4" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </g>
                        </svg>
                        {{ __('tickets.create_new_ticket') }}
                    </a>

                </div>
            </div>
        @endif

        {{-- Marketer Panel --}}
        @if((\App\Helpers\Configs::get('show_marketer_panel' , 0) && (auth()->check() && (auth()->user()->role == 'marketer' || auth()->user()->is_admin()))) || \App\Helpers\Configs::get('show_marketer_panel') == 'everyone')
            @php
                $shouldOpen = false;
            @endphp

            <div x-data="{ MarketerDropDown: {{ $shouldOpen ? 'true' : 'false' }}  }">
                <a @click="MarketerDropDown = !MarketerDropDown"
                   class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 rounded-full"
                   href="javascript:void(0)">
                    <svg class="inline-block size-6" fill="CurrentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M5,22a4,4,0,0,0,3.858-3h6.284a4.043,4.043,0,1,0,2.789-4.837L14.816,8.836a4,4,0,1,0-5.63,0L6.078,14.166A3.961,3.961,0,0,0,5,14a4,4,0,0,0,0,8Zm14-6a2,2,0,1,1-2,2A2,2,0,0,1,19,16ZM12,4a2,2,0,1,1-2,2A2,2,0,0,1,12,4ZM10.922,9.834A3.961,3.961,0,0,0,12,10a3.909,3.909,0,0,0,1.082-.168l3.112,5.323A4,4,0,0,0,15.142,17H8.858a3.994,3.994,0,0,0-1.044-1.838ZM5,16a2,2,0,1,1-2,2A2,2,0,0,1,5,16Z"></path>
                        </g>
                    </svg>
                    @lang('user.marketer_panel')

                    <svg :class="{ 'rotate-180': MarketerDropDown }"
                         class="inline-block transition-opacity size-4 me-2"
                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                        <path
                            d="M8.12 9.29L12 13.17l3.88-3.88a1 1 0 111.41 1.42l-4.59 4.59a1 1 0 01-1.41 0l-4.59-4.59a1 1 0 111.41-1.42z"/>
                    </svg>
                </a>

                <div x-show="MarketerDropDown"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 max-h-0"
                     x-transition:enter-end="opacity-100 max-h-screen"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 max-h-screen"
                     x-transition:leave-end="opacity-0 max-h-0"
                     style="display: none"
                     class="py-2 space-y-2 overflow-hidden ps-4">

                    {{--
                                        <a href="{{ route('marketer.transactions') }}" wire:navigate
                       @class([
                                    'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                    'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('marketer.transactions')
                                   ])>
                       <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                            stroke="CurrentColor">
                           <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                           <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                           <g id="SVGRepo_iconCarrier">
                               <path
                                   d="M3 9H21M7 3V5M17 3V5M6 13H8M6 17H8M11 13H13M11 17H13M16 13H18M16 17H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z"
                                   stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                       </g>
                   </svg>
                   @lang('user.my_transactions')
               </a>
                    --}}

                    <a href="{{ route('marketer.create_user') }}" wire:navigate
                        @class([
                                     'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                     'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('marketer.create_user')
                                    ])>
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path d="M12 9V5M12 15V19M9 12H5M15 12H19"
                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path
                                    d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                            </g>
                        </svg>
                        @lang('user.create_new_user')
                    </a>

                    <a href="{{ route('marketer.my_users') }}" wire:navigate
                        @class([
                                     'flex items-center px-4 py-2 text-sm border-s-2 border-slate-500/20',
                                     'font-medium bg-slate-200 dark:bg-gray-800 rtl:rounded-l-2xl ltr:rounded-r-2xl' => request()->route()->named('marketer.my_users')
                                    ])>
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M17 20C17 18.3431 14.7614 17 12 17C9.23858 17 7 18.3431 7 20M21 17.0004C21 15.7702 19.7659 14.7129 18 14.25M3 17.0004C3 15.7702 4.2341 14.7129 6 14.25M18 10.2361C18.6137 9.68679 19 8.8885 19 8C19 6.34315 17.6569 5 16 5C15.2316 5 14.5308 5.28885 14 5.76389M6 10.2361C5.38625 9.68679 5 8.8885 5 8C5 6.34315 6.34315 5 8 5C8.76835 5 9.46924 5.28885 10 5.76389M12 14C10.3431 14 9 12.6569 9 11C9 9.34315 10.3431 8 12 8C13.6569 8 15 9.34315 15 11C15 12.6569 13.6569 14 12 14Z"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        @lang('user.created_users')
                    </a>

                </div>
            </div>
        @endif

        @if(\App\Helpers\Configs::get('sidebar_links', 0) != 0)
            @foreach(json_decode(\App\Helpers\Configs::get('sidebar_links') , true) as $link)
                @php
                    $rel = $link['rel'] ?? null;
                    $rel = is_string($rel) ? trim($rel) : $rel;
                    $relCheck = is_string($rel) ? strtolower($rel) : $rel;
                @endphp
                <a class="flex flex-row items-center w-full gap-2 px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                   href="{{ $link['link'] }}"
                   @if(!empty($rel) && $relCheck !== 'follow') rel="{{ $rel }}" @endif
                   target="{{ $link['target'] ?? '_blank' }}">
                    @if($link['icon'])
                        {!! str_replace('sidebar_custom_link' , 'size-6 inline-block   ' , $link['icon'] ) !!}
                    @else
                        <svg class="inline-block size-6"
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

        @if(\App\Helpers\Configs::get('allowSubscriptions' , 0))
            <a id="side_adsList"
               class="w-full inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'dashboard/pricing') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} flex flex-row items-center gap-2"
               href="{{ route('dashboard.pricing') }}" wire:navigate.hover>
                <svg class="inline-block size-6" viewBox="0 0 24 24"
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

    </div>
</div>
                                                              