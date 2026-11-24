<div style="position:relative;overflow:hidden;width:100%;height:100%" class="scrollbar-hide">
    <div style="position: absolute;inset: 0px;overflow: scroll;"
         :class="show_search === true ? 'blur-md opacity-50' : ''"
        
          class="z-50 dark:text-neutral-100 text-neutral-700 pt-4 pb-44 scrollbar-hide font-light text-sm">
        @if($level == 1)
            @foreach($Categories as $Category)
                <a class="w-full inline-block px-2 py-2 rounded-full md:block mb-1 duration-100
 @if(request()->route()->MainCategory == $Category->slug) bg-slate-100 dark:bg-gray-800 @else dark:hover:bg-gray-800 hover:bg-slate-200 @endif"
                   href="{{ route('showMainCategoryCountry' , ['MainCategory' => $Category]) }}"
                   wire:navigate.hover>
                    @if($Category->svg)
                        {!! str_replace(['size-8' , 'my-2' , 'block' , 'opacity-50'] , ['size-6' , 'my-0' , 'inline-block' , 'opacity-100'] , $Category->svg) !!}
                    @else
                        <svg class="inline-block size-6 opacity-100 ltr:rotate-180" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.5"
                                      d="M20 12.75C20.4142 12.75 20.75 12.4142 20.75 12C20.75 11.5858 20.4142 11.25 20 11.25V12.75ZM20 11.25H4V12.75H20V11.25Z"
                                      fill="CurrentColor"></path>
                                <path d="M10 6L4 12L10 18" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    @endif                    {{ $Category->name }}                </a>
            @endforeach
        @endif
        @if($level == 2 && $MainCategory)
            <a class="w-full inline-block px-2 py-2  rounded-full md:block mb-1 text-sm opacity-70 dark:hover:bg-gray-800 hover:bg-slate-200 duration-100"
               href="{{ route('home') }}" wire:navigate.hover>
                <svg class="size-6 inline-block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M9.71069 18.2929C10.1012 18.6834 10.7344 18.6834 11.1249 18.2929L16.0123 13.4006C16.7927 12.6195 16.7924 11.3537 16.0117 10.5729L11.1213 5.68254C10.7308 5.29202 10.0976 5.29202 9.70708 5.68254C9.31655 6.07307 9.31655 6.70623 9.70708 7.09676L13.8927 11.2824C14.2833 11.6729 14.2833 12.3061 13.8927 12.6966L9.71069 16.8787C9.32016 17.2692 9.32016 17.9023 9.71069 18.2929Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg> @lang('ui.back')            </a>            @foreach($Categories as $Category)
                <a class="w-full inline-block px-2 py-2 rounded-full md:block mb-1
 @if(request()->route()->Category == $Category->slug) bg-slate-100 dark:bg-gray-800 @else dark:hover:bg-gray-800 hover:bg-slate-200 @endif"
                   style="font-size: 0.96rem"
                   href="{{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $Category]) }}"
                   wire:navigate.hover>
                    @if($Category->svg)
                        {!! str_replace(['size-8' , 'my-2' , 'block' , 'opacity-50'] , ['size-6' , 'my-0' , 'inline-block' , 'opacity-100'] , $Category->svg) !!}
                    @else
                        <svg class="inline-block size-6 opacity-100" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.5"
                                      d="M20 12.75C20.4142 12.75 20.75 12.4142 20.75 12C20.75 11.5858 20.4142 11.25 20 11.25V12.75ZM20 11.25H4V12.75H20V11.25Z"
                                      fill="CurrentColor"></path>
                                <path d="M10 6L4 12L10 18" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    @endif                    {{ $Category->name }}                </a>
            @endforeach
        @endif
        @if($level == 3 && $MainCategory && $Category)
            <a class="w-full inline-block px-2 py-2  rounded-full md:block mb-1 text-sm opacity-70 dark:hover:bg-gray-800 hover:bg-slate-200 duration-100"
               href="{{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory]) }}" wire:navigate.hover>
                <svg class="size-6 inline-block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M9.71069 18.2929C10.1012 18.6834 10.7344 18.6834 11.1249 18.2929L16.0123 13.4006C16.7927 12.6195 16.7924 11.3537 16.0117 10.5729L11.1213 5.68254C10.7308 5.29202 10.0976 5.29202 9.70708 5.68254C9.31655 6.07307 9.31655 6.70623 9.70708 7.09676L13.8927 11.2824C14.2833 11.6729 14.2833 12.3061 13.8927 12.6966L9.71069 16.8787C9.32016 17.2692 9.32016 17.9023 9.71069 18.2929Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg> @lang('ui.back')            </a>            @foreach($Categories as $subCategory)
                <a class="w-full inline-block px-2 py-2 rounded-full md:block mb-1 dark:hover:bg-gray-800 hover:bg-slate-200
 @if(request()->route()->SubCategory == $subCategory->slug) bg-slate-100 dark:bg-gray-800 @else dark:hover:bg-gray-800 hover:bg-slate-200 @endif"
                   style="font-size: 0.96rem"
                   href="{{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $Category , 'SubCategory' => $subCategory]) }}"
                   wire:navigate.hover>
                    @if($subCategory->svg)
                        {!! str_replace(['size-8' , 'my-2' , 'block' , 'opacity-50'] , ['size-6' , 'my-0' , 'inline-block' , 'opacity-100'] , $subCategory->svg) !!}
                    @else
                        <svg class="inline-block size-6 opacity-100" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.5"
                                      d="M20 12.75C20.4142 12.75 20.75 12.4142 20.75 12C20.75 11.5858 20.4142 11.25 20 11.25V12.75ZM20 11.25H4V12.75H20V11.25Z"
                                      fill="CurrentColor"></path>
                                <path d="M10 6L4 12L10 18" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    @endif                    {{ $subCategory->name }}                </a>
            @endforeach
        @endif
        @if($level == 4 && $MainCategory && $Category && $SubCategory)
            <a class="w-full inline-block px-2 py-2  rounded-full md:block mb-1 text-sm opacity-70 dark:hover:bg-gray-800 hover:bg-slate-200 duration-100"
               href="{{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $Category , 'SubCategory' => $SubCategory]) }}"
               wire:navigate.hover>
                <svg class="size-6 inline-block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M9.71069 18.2929C10.1012 18.6834 10.7344 18.6834 11.1249 18.2929L16.0123 13.4006C16.7927 12.6195 16.7924 11.3537 16.0117 10.5729L11.1213 5.68254C10.7308 5.29202 10.0976 5.29202 9.70708 5.68254C9.31655 6.07307 9.31655 6.70623 9.70708 7.09676L13.8927 11.2824C14.2833 11.6729 14.2833 12.3061 13.8927 12.6966L9.71069 16.8787C9.32016 17.2692 9.32016 17.9023 9.71069 18.2929Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg> @lang('ui.back')            </a>            @foreach($ChildCategories as $childCategory)
                <a class="w-full inline-block px-2 py-2 rounded-full md:block mb-1 dark:hover:bg-gray-800 hover:bg-slate-200
 @if(request()->route()->ChildCategory == $childCategory->slug) bg-slate-100 dark:bg-gray-800 @else dark:hover:bg-gray-800 hover:bg-slate-200 @endif"
                   style="font-size: 0.96rem"
                   href="{{ route('ShowChildCategory' , ['MainCategory' => $MainCategory , 'Category' => $Category , 'SubCategory' => $SubCategory , 'ChildCategory' => $childCategory]) }}"
                   wire:navigate.hover>
                    @if($childCategory->svg ?? null)
                        {!! str_replace(['size-8' , 'my-2' , 'block' , 'opacity-50'] , ['size-6' , 'my-0' , 'inline-block' , 'opacity-100'] , $childCategory->svg) !!}
                    @else
                        <svg class="inline-block size-6 opacity-100" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.5"
                                      d="M20 12.75C20.4142 12.75 20.75 12.4142 20.75 12C20.75 11.5858 20.4142 11.25 20 11.25V12.75ZM20 11.25H4V12.75H20V11.25Z"
                                      fill="CurrentColor"></path>
                                <path d="M10 6L4 12L10 18" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    @endif                    {{ $childCategory->name }}                </a>
            @endforeach
        @endif
        <div class=" mt-4 md:mt-0"></div> @auth

            @if(auth()->user()->is_admin())
                @php                    $awaiting_ads_count = Cache::remember('awaiting_ads_count' , '120' , function (){                        return \Modules\Listing\App\Models\Ad::where('status' , '=' , 'awaiting')->count();                    });                @endphp
            @endif
        @endauth
        <hr class="my-2 dark:border-slate-700 border-slate-300 w-full mx-auto opacity-50">

        <div  class="font-light text-sm">
            @if(\App\Helpers\Configs::get('Brands_module') && \App\Helpers\Configs::get('show_brands_in_side_bar'))
                <a id="side_brands"
                   class="w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('brands') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} md:block duration-100"
                   href="{{ route('brands') }}" wire:navigate.hover>
                    <svg class="size-7 inline-block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path opacity="0.5"
                                  d="M11.1459 7.02251C11.5259 6.34084 11.7159 6 12 6C12.2841 6 12.4741 6.34084 12.8541 7.02251L12.9524 7.19887C13.0603 7.39258 13.1143 7.48944 13.1985 7.55334C13.2827 7.61725 13.3875 7.64097 13.5972 7.68841L13.7881 7.73161C14.526 7.89857 14.895 7.98205 14.9828 8.26432C15.0706 8.54659 14.819 8.84072 14.316 9.42898L14.1858 9.58117C14.0429 9.74833 13.9714 9.83191 13.9392 9.93531C13.9071 10.0387 13.9179 10.1502 13.9395 10.3733L13.9592 10.5763C14.0352 11.3612 14.0733 11.7536 13.8435 11.9281C13.6136 12.1025 13.2682 11.9435 12.5773 11.6254L12.3986 11.5431C12.2022 11.4527 12.1041 11.4075 12 11.4075C11.8959 11.4075 11.7978 11.4527 11.6014 11.5431L11.4227 11.6254C10.7318 11.9435 10.3864 12.1025 10.1565 11.9281C9.92674 11.7536 9.96476 11.3612 10.0408 10.5763L10.0605 10.3733C10.0821 10.1502 10.0929 10.0387 10.0608 9.93531C10.0286 9.83191 9.95713 9.74833 9.81418 9.58117L9.68403 9.42898C9.18097 8.84072 8.92945 8.54659 9.01723 8.26432C9.10501 7.98205 9.47396 7.89857 10.2119 7.73161L10.4028 7.68841C10.6125 7.64097 10.7173 7.61725 10.8015 7.55334C10.8857 7.48944 10.9397 7.39258 11.0476 7.19887L11.1459 7.02251Z"
                                  stroke="CurrentColor" stroke-width="1.5"></path>
                            <path
                                d="M19 9C19 12.866 15.866 16 12 16C8.13401 16 5 12.866 5 9C5 5.13401 8.13401 2 12 2C15.866 2 19 5.13401 19 9Z"
                                stroke="CurrentColor" stroke-width="1.5"></path>
                            <path opacity="0.5"
                                  d="M7.35111 15L6.71424 17.323C6.0859 19.6148 5.77173 20.7607 6.19097 21.3881C6.3379 21.6079 6.535 21.7844 6.76372 21.9008C7.41635 22.2331 8.42401 21.7081 10.4393 20.658C11.1099 20.3086 11.4452 20.1339 11.8014 20.0959C11.9335 20.0818 12.0665 20.0818 12.1986 20.0959C12.5548 20.1339 12.8901 20.3086 13.5607 20.658C15.576 21.7081 16.5837 22.2331 17.2363 21.9008C17.465 21.7844 17.6621 21.6079 17.809 21.3881C18.2283 20.7607 17.9141 19.6148 17.2858 17.323L16.6489 15"
                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </g>
                    </svg>
                    {{ App\Helpers\Configs::get('brands_title' , __('ui.brands')) }}
                </a>
            @endif

            @auth
                <a id="side_adslist"
                   class="w-full px-3 py-2 my-1 rounded-full hidden md:flex md:flex-row dark:hover:bg-gray-800 hover:bg-slate-200 duration-100 items-center gap-2"
                   href="{{ route('dashboard') }}" wire:navigate>
                    <svg class="size-6 inline-block "
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                         stroke="currentColor">
                        <circle cx="12" cy="6" r="4" stroke-width="1.8"/>
                        <path
                            d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18"
                            stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span>@lang('user.user_panel')</span>
                    <svg class="ms-auto size-6 inline-block opacity-50 ltr:rotate-180" viewBox="0 0 24 24" fill="none"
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
            @endauth

            @if(\App\Helpers\Configs::get('show_map_link_in_sidebar' , 0))
                <a class="w-full text-blue-500 dark:text-white inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'map') ? 'bg-blue-100/30 dark:bg-blue-500' : 'dark:hover:bg-gray-800 hover:bg-blue-200/30 bg-blue-100/30 dark:bg-gray-800/30' }} duration-100"
                   href="{{ route('map') }}">
                    <svg class="size-6 inline-block duration-500 delay-150"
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

            @auth
                @if (request()->user()->is_admin())
                    <a id="side_manageads"
                       class=" w-full inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('admin.ads.list') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} md:flex align-middle justify-center items-center duration-100"
                       href="{{ route('admin.ads.list') }}?status=awaiting" wire:navigate>
                        <svg class="size-6 inline-block duration-500 delay-150"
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
                        <p class="inline flex-1 ms-2">@text('ads.manage_ads')</p>
                        @if(auth()->user()->is_admin && $awaiting_ads_count != '0')
                            <p class="px-3 rounded-full bg-rose-300 text-rose-700 dark:bg-rose-400 dark:text-rose-800 ms-auto inline-block text-sm animate-pulse">{{ $awaiting_ads_count }}</p>
                        @endif
                    </a>

                    @if(auth()->user()->is_admin)
                        <a id="side_tools"
                           class=" w-full inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'settings') ? 'bg-slate-200 dark:bg-gray-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100"
                           href="{{ route('tools.index') }}" wire:navigate.hover>
                            <svg class="size-6 inline-block duration-500 delay-150"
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

                        @if(\App\Helpers\Configs::get('Scraper_module', 0))
                            <a id="side_scraper_smart_menu"
                               aria-label="مدیریت لینک‌های مگا منوی اسمارت"
                               class="w-full inline-flex items-center gap-2 px-3 py-2 my-1 rounded-full {{ request()->routeIs('scraper.settings.smart-menu') ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} duration-100"
                               href="{{ route('scraper.settings.smart-menu') }}"
                               wire:navigate.hover>
                                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 6.5h16M4 12h16M4 17.5h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M7 6.5v11M12 6.5v11M17 6.5v11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" opacity=".55"/>
                                </svg>
                                <span>مدیریت مگا منوی اسمارت</span>
                            </a>
                        @endif
                    @endif
                @endif
            @endauth

            @if(\App\Helpers\Configs::get('allowSubscriptions' , 0))
                <a id="side_pricing"
                   class="w-full text-orange-500 dark:text-white inline-block px-3 py-2 my-1 rounded-full {{ str_starts_with(request()->path() , 'pricing') ? 'bg-orange-100/30 dark:bg-orange-500' : 'dark:hover:bg-gray-800 hover:bg-orange-200/30 bg-orange-100/30 dark:bg-gray-800/30' }} duration-100"
                   href="{{ route('pricing') }}" wire:navigate.hover>
                    <svg class="size-6 inline-block duration-500 delay-150" viewBox="0 0 24 24"
                         fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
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
                    @lang('ui.pricing') </a>
            @endif
        </div>

        <div class="font-medium text-xs text-center ">

            @if(\App\Helpers\Configs::get('sidebar_links', 0) != 0)
                @foreach(json_decode(\App\Helpers\Configs::get('sidebar_links') , true) as $link)
                    @php
                        $rel = $link['rel'] ?? null;
                        $rel = is_string($rel) ? trim($rel) : $rel;
                        $relCheck = is_string($rel) ? strtolower($rel) : $rel;
                    @endphp
                    <a class="inline-block px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                       href="{{ $link['link'] }}"
                       @if(!empty($rel) && $relCheck !== 'follow') rel="{{ $rel }}" @endif
                       target="{{ $link['target'] ?? '_blank' }}">
                        {{ $link['title'] }}
                    </a>
                @endforeach
            @endif


            {{--            <a id="side_blog" class="inline-block px-3 py-2 my-1 rounded-full {{ request()->url() === route('blog') ? 'bg-slate-100 dark:bg-blue-800' : 'dark:hover:bg-gray-800 hover:bg-slate-200' }} hidden md:block"               href="{{ route('blog') }}" wire:navigate>                <svg class="size-6 inline-block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracurrentColorerCarrier" stroke-linecurrentcap="round" stroke-linejoin="round"></g><g id="SVGRepo_icurrentColoronCarrier"> <path d="M12 5.854V20.9999" stroke="currentColor" stroke-width="1.5"></path> <path d="M5 9L9 10" stroke="currentColor" stroke-width="1.5" stroke-linecurrentcap="round"></path> <path d="M19 9L15 10" stroke="currentColor" stroke-width="1.5" stroke-linecurrentcap="round"></path> <path d="M5 13L9 14" stroke="currentColor" stroke-width="1.5" stroke-linecurrentcap="round"></path> <path d="M19 13L15 14" stroke="currentColor" stroke-width="1.5" stroke-linecurrentcap="round"></path> <path d="M20.082 3.01775L20.1081 3.76729L20.082 3.01775ZM16.5 3.48744L16.2849 2.76895V2.76895L16.5 3.48744ZM13.6738 4.80275L13.2982 4.15363L13.2982 4.15363L13.6738 4.80275ZM3.9824 3.07489L3.93639 3.82348L3.9824 3.07489ZM7 3.48744L7.19136 2.76227V2.76227L7 3.48744ZM10.2823 4.87546L9.93167 5.53847L10.2823 4.87546ZM13.6276 20.0692L13.9804 20.7311L13.6276 20.0692ZM17 18.6334L16.8086 17.9082H16.8086L17 18.6334ZM19.9851 18.2228L20.032 18.9714L19.9851 18.2228ZM10.3724 20.0692L10.0196 20.7311H10.0196L10.3724 20.0692ZM7 18.6334L7.19136 17.9082H7.19136L7 18.6334ZM4.01486 18.2228L3.96804 18.9714H3.96804L4.01486 18.2228ZM22.75 10.5384C22.75 10.1242 22.4142 9.78839 22 9.78839C21.5858 9.78839 21.25 10.1242 21.25 10.5384H22.75ZM21.25 7C21.25 7.41421 21.5858 7.75 22 7.75C22.4142 7.75 22.75 7.41421 22.75 7H21.25ZM1.25 10.5707C1.25 10.9849 1.58579 11.3207 2 11.3207C2.41421 11.3207 2.75 10.9849 2.75 10.5707H1.25ZM2.75 14C2.75 13.5858 2.41421 13.25 2 13.25C1.58579 13.25 1.25 13.5858 1.25 14H2.75ZM20.0559 2.2682C18.9175 2.30785 17.4296 2.42627 16.2849 2.76895L16.7151 4.20594C17.6643 3.92179 18.9892 3.80627 20.1081 3.76729L20.0559 2.2682ZM16.2849 2.76895C15.2899 3.06684 14.1706 3.64868 13.2982 4.15363L14.0495 5.45188C14.9 4.95969 15.8949 4.45149 16.7151 4.20594L16.2849 2.76895ZM3.93639 3.82348C4.90238 3.88285 5.99643 3.99829 6.80864 4.21262L7.19136 2.76227C6.23055 2.50873 5.01517 2.38695 4.02841 2.3263L3.93639 3.82348ZM6.80864 4.21262C7.77076 4.46651 8.95486 5.02196 9.93167 5.53847L10.6328 4.21244C9.63736 3.68606 8.32766 3.06211 7.19136 2.76227L6.80864 4.21262ZM13.9804 20.7311C14.9714 20.2028 16.1988 19.6205 17.1914 19.3585L16.8086 17.9082C15.6383 18.217 14.2827 18.8701 13.2748 19.4074L13.9804 20.7311ZM17.1914 19.3585C17.9943 19.1466 19.0732 19.0313 20.032 18.9714L19.9383 17.4743C18.9582 17.5356 17.7591 17.6574 16.8086 17.9082L17.1914 19.3585ZM10.7252 19.4074C9.71727 18.8701 8.3617 18.217 7.19136 17.9082L6.80864 19.3585C7.8012 19.6205 9.0286 20.2028 10.0196 20.7311L10.7252 19.4074ZM7.19136 17.9082C6.24092 17.6574 5.04176 17.5356 4.06168 17.4743L3.96804 18.9714C4.9268 19.0313 6.00566 19.1466 6.80864 19.3585L7.19136 17.9082ZM21.25 16.1436C21.25 16.8293 20.6817 17.4278 19.9383 17.4743L20.032 18.9714C21.5062 18.8791 22.75 17.6798 22.75 16.1436H21.25ZM22.75 4.93319C22.75 3.46989 21.5847 2.21495 20.0559 2.2682L20.1081 3.76729C20.7229 3.74588 21.25 4.25161 21.25 4.93319H22.75ZM1.25 16.1436C1.25 17.6798 2.49378 18.8791 3.96804 18.9714L4.06168 17.4743C3.31831 17.4278 2.75 16.8293 2.75 16.1436H1.25ZM13.2748 19.4074C12.4825 19.8297 11.5175 19.8297 10.7252 19.4074L10.0196 20.7311C11.2529 21.3885 12.7471 21.3885 13.9804 20.7311L13.2748 19.4074ZM13.2982 4.15363C12.4801 4.62709 11.4617 4.6507 10.6328 4.21244L9.93167 5.53847C11.2239 6.22177 12.791 6.18025 14.0495 5.45188L13.2982 4.15363ZM2.75 4.9978C2.75 4.30062 3.30243 3.78451 3.93639 3.82348L4.02841 2.3263C2.47017 2.23053 1.25 3.49864 1.25 4.9978H2.75ZM22.75 16.1436V10.5384H21.25V16.1436H22.75ZM22.75 7V4.93319H21.25V7H22.75ZM2.75 10.5707V4.9978H1.25V10.5707H2.75ZM2.75 16.1436V14H1.25V16.1436H2.75Z" fill="currentColor"></path> </g></svg>                @lang('ui.mag')            </a>            --}}
            @if(\App\Helpers\Configs::get('show_guide_is_sidebar' , 0))
                <a class="inline-block px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                   href="{{ route('user_guide') }}"
                   wire:navigate>                    @lang('ui.user_guide')                </a>
            @endif
            @if(\App\Helpers\Configs::get('show_terms_in_sidebar' , 1))
                <a class="inline-block px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                   href="{{ route('terms') }}"
                   wire:navigate>                    @lang('ui.terms')                </a>
            @endif
            @if(\App\Helpers\Configs::get('show_contact_us_in_sidebar' , 1))
                <a class="inline-block px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                   href="{{ route('support') }}"
                   wire:navigate>                    @lang('ui.contact_us')                </a>
            @endif
            @if((\App\Helpers\Configs::get('show_about_us_in_sidebar' , 1)))
                <a class="inline-block px-3 py-2 my-1 rounded-full dark:hover:bg-gray-800 hover:bg-slate-200"
                   href="{{ route('about') }}"
                   wire:navigate>                    @lang('ui.about_us')                </a>
            @endif
            <div wire:ignore
                 class="w-24 mt-4 mx-auto">
                <div class="w-24 mt-4 mx-auto">
                    {!! \App\Helpers\Configs::get('enamad_html' , null) !!}
                </div>
            </div>
            @if(\App\Helpers\Configs::get('show_stats_in_sidebar' , 0))
                <livewire:listing::widgets.stats-widget lazy="on-load"/>
            @endif
            @if(\App\Helpers\Configs::get('show_social_links_in','sidebar') == 'sidebar')
                @include('widgets.SocialMedia')
            @endif
            {{--            Debug        <div style="direction: ltr">            level : {{ $level }}            <br>            route : {{ request()->route()->getName() }}            <br>            count : {{ count($Categories) }}        </div>        --}}
        </div>
    </div>
</div>
