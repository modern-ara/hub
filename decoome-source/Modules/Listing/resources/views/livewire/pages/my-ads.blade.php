<div>

    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
    @endphp

    <div class="container mx-auto">
        @if(\App\Helpers\Configs::get('shop_module' , 0) && \App\Helpers\Configs::get('allow_users_to_create_shop' , 0) && (!auth()->user()->shop ||(auth()->user()->shop && auth()->user()->shop->status != 'confirmed') ))
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-2 mb-4 shadow-sm">
                <div
                    class="gap-4 align-middle justify-center font-semibold items-start bg-gradient-to-r from-red-300 dark:from-red-500 to-orange-500  w-full rounded-2xl py-6 dark:text-yellow-500 text-white text-center">
                    <svg class="size-10 mx-auto inline-block" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path opacity="0.4"
                                  d="M21.0105 11.2197V15.7097C21.0105 20.1997 19.2205 21.9998 14.7205 21.9998H9.33051C8.75051 21.9998 8.22047 21.9698 7.73047 21.8998"
                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                            <path opacity="0.4" d="M3.03906 15.5198V11.2197" stroke="CurrentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path
                                d="M12.0299 12C13.8599 12 15.2099 10.5101 15.0299 8.68005L14.3599 2H9.68989L9.01991 8.68005C8.83991 10.5101 10.1999 12 12.0299 12Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M18.3303 12C20.3503 12 21.8303 10.36 21.6303 8.34998L21.3503 5.59998C20.9903 2.99998 19.9903 2 17.3703 2H14.3203L15.0203 9.01001C15.2003 10.66 16.6803 12 18.3303 12Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M5.66979 12C7.31979 12 8.80978 10.66 8.96978 9.01001L9.18981 6.80005L9.66979 2H6.61981C3.99981 2 2.99983 2.99998 2.63983 5.59998L2.3598 8.34998C2.1598 10.36 3.64979 12 5.66979 12Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M9 19C9 19.75 8.78998 20.4601 8.41998 21.0601C8.22998 21.3801 7.99998 21.67 7.72998 21.9C7.69998 21.94 7.67 21.97 7.63 22C6.93 22.63 6.01 23 5 23C3.78 23 2.68997 22.45 1.96997 21.59C1.94997 21.56 1.92002 21.54 1.90002 21.51C1.78002 21.37 1.67002 21.2201 1.58002 21.0601C1.21002 20.4601 1 19.75 1 19C1 17.74 1.58 16.61 2.5 15.88C2.67 15.74 2.84998 15.62 3.03998 15.52C3.61998 15.19 4.29 15 5 15C6 15 6.89998 15.36 7.59998 15.97C7.71998 16.06 7.82999 16.17 7.92999 16.28C8.58999 17 9 17.95 9 19Z"
                                stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <g opacity="0.4">
                                <path d="M6.48975 18.98H3.50977" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5 17.52V20.51" stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </g>
                    </svg>
                    <span class="text-sm">
                        {{ \App\Helpers\Configs::get('shop_register_message' , __('ui.register_your_shop_to_allow_use_services')) }}
                    </span>
                </div>

                <a class="bg-gradient-to-r from-yellow-100 to to-yellow-200 py-2 px-4 mx-auto block text-center  rounded-lg mt-2 text-yellow-700 text-sm"
                   href="{{ route('commercial_register') }}">
                    @text('ui.shop_register')
                    <svg class="size-4 ms-2 mx-auto inline-block" fill="CurrentColor"
                         version="1.1"
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 59.986 59.986" xml:space="preserve" stroke="CurrentColor"><g
                            id="SVGRepo_bgCarrier"
                            stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M59.972,20.164c0.007-0.041,0.011-0.081,0.013-0.123c0.002-0.049,0.001-0.096-0.003-0.145 c-0.004-0.042-0.01-0.082-0.02-0.123c-0.011-0.048-0.026-0.094-0.044-0.14c-0.009-0.024-0.011-0.049-0.022-0.072 c-0.008-0.017-0.022-0.03-0.031-0.047c-0.009-0.017-0.013-0.035-0.023-0.052l-10-16c-0.046-0.073-0.1-0.139-0.161-0.197 c-0.001-0.001-0.002-0.001-0.003-0.002c-0.086-0.081-0.188-0.139-0.297-0.185c-0.014-0.006-0.023-0.018-0.038-0.024 c-0.011-0.004-0.023-0.002-0.034-0.005c-0.101-0.034-0.205-0.057-0.314-0.057h-38c-0.108,0-0.211,0.023-0.31,0.056 c-0.011,0.003-0.022,0.001-0.032,0.005c-0.015,0.005-0.024,0.017-0.038,0.023c-0.104,0.043-0.202,0.099-0.287,0.175 c-0.005,0.005-0.012,0.008-0.017,0.012c-0.062,0.058-0.117,0.125-0.163,0.198l-10,16c-0.01,0.016-0.014,0.035-0.023,0.052 c-0.009,0.017-0.023,0.03-0.031,0.047c-0.011,0.023-0.013,0.048-0.023,0.072c-0.018,0.046-0.033,0.092-0.044,0.14 c-0.009,0.041-0.016,0.082-0.02,0.124C0,19.945-0.001,19.993,0.001,20.041c0.002,0.042,0.006,0.082,0.013,0.123 c0.008,0.048,0.021,0.095,0.037,0.142c0.013,0.039,0.027,0.077,0.045,0.115c0.009,0.018,0.012,0.038,0.022,0.056 c0.016,0.029,0.04,0.051,0.058,0.078c0.014,0.021,0.022,0.044,0.039,0.064l28.989,35.986c0.002,0.003,0.004,0.005,0.006,0.007 l0.005,0.007c0.003,0.004,0.008,0.005,0.011,0.009c0.082,0.099,0.184,0.174,0.295,0.234c0.03,0.016,0.058,0.03,0.089,0.043 c0.121,0.051,0.249,0.087,0.383,0.087c0.114,0,0.229-0.02,0.343-0.061c0.017-0.006,0.028-0.02,0.045-0.027 c0.051-0.021,0.091-0.055,0.137-0.084c0.076-0.048,0.147-0.098,0.206-0.163c0.014-0.015,0.035-0.022,0.048-0.038l29-36 c0.016-0.02,0.024-0.044,0.039-0.064c0.019-0.027,0.042-0.049,0.058-0.078c0.01-0.018,0.013-0.038,0.022-0.056 c0.018-0.038,0.032-0.075,0.045-0.115C59.95,20.259,59.964,20.213,59.972,20.164z M32.095,4.993h15.459l-4.86,13.045L32.095,4.993z M40.892,18.993H19.095L29.993,5.58L40.892,18.993z M17.222,18.125L12.423,4.993h15.469L17.222,18.125z M41.593,20.993 L29.818,52.599L18.269,20.993H41.593z M49.221,6.246l7.967,12.748H44.472L49.221,6.246z M10.756,6.259l4.653,12.734H2.798 L10.756,6.259z M16.14,20.993l10.839,29.664L3.083,20.993H16.14z M32.39,51.423l11.337-30.43h13.176L32.39,51.423z"></path>
                        </g></svg>
                </a>
            </div>
        @endif

        @if($draft)
            <div style="direction: rtl !important;"
                 class="bg-white p-2 mx-auto text-center rounded-lg mb-4 text-blue-800 w-full md:w-auto container text-sm md:text-base dark:bg-slate-900 dark:text-white shadow-sm">
                <svg class="size-16 mt-2 mx-auto max-w-full" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M12 21L12 12M12 12L15 15.3333M12 12L9 15.3333" stroke="CurrentColor" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"></path>
                        <path
                            d="M20.5 7V13C20.5 16.7712 20.5 18.6569 19.3284 19.8284C18.1569 21 16.2712 21 12.5 21H11.5C7.72876 21 5.84315 21 4.67157 19.8284C3.5 18.6569 3.5 16.7712 3.5 13V7"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <path
                            d="M2 5C2 4.05719 2 3.58579 2.29289 3.29289C2.58579 3 3.05719 3 4 3H20C20.9428 3 21.4142 3 21.7071 3.29289C22 3.58579 22 4.05719 22 5C22 5.94281 22 6.41421 21.7071 6.70711C21.4142 7 20.9428 7 20 7H4C3.05719 7 2.58579 7 2.29289 6.70711C2 6.41421 2 5.94281 2 5Z"
                            stroke="CurrentColor" stroke-width="1.5"></path>
                    </g>
                </svg>
                <div>
                    @lang('ads.ad')
                    <h2 class="inline-block font-semibold text-rose-500">
                        " {{ $draft->title }} "
                    </h2>
                    @lang('ads.incomplete_ad_warning')
                </div>
                <div class="flex flex-row gap-2 mt-2">
                    <a class="text-center w-full bg-blue-500 dark:bg-blue-800 text-white rounded-lg py-2"
                       href="{{ route('ad.edit' , ['ad' => $draft]) }}" wire:navigate>@lang('ui.continue')</a>
                    <a class="text-center w-full bg-rose-600 text-white rounded-lg py-2"
                       href="{{ route('ad.delete' , ['ad' => $draft]) }}" wire:navigate>@lang('ui.delete')</a>
                </div>
            </div>
        @endif

        <div x-data="{ activeTab: @entangle('default_tab') }" role="tablist"
             aria-label="@lang('ads.ad')"
             class="flex w-full gap-1.5 p-1 mb-4 text-xs bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-slate-900 dark:border-slate-700 md:gap-2 md:p-1.5 md:mb-6 md:rounded-2xl md:text-base">
            <button type="button"
                    wire:click="show_confirmed"
                    :aria-selected="activeTab === 'published'"
                    :class="activeTab === 'published'
                        ? 'bg-blue-600 text-white shadow-md'
                        : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-800'"
                    role="tab"
                    aria-label="@lang('ads.published')"
                    class="flex flex-1 flex-col items-center justify-center gap-1 px-3 py-2.5 font-medium transition-colors duration-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 md:flex-row md:gap-2 md:px-6 md:py-3.5 md:font-semibold md:rounded-xl">
                <svg class="size-4 md:size-5" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
                <span class="text-[10px] leading-tight md:text-base md:leading-normal">@lang('ads.published')</span>
            </button>
            <button type="button"
                    wire:click="show_awaiting"
                    :aria-selected="activeTab === 'awaiting'"
                    :class="activeTab === 'awaiting'
                        ? 'bg-blue-600 text-white shadow-md'
                        : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-800'"
                    role="tab"
                    aria-label="@lang('ads.awaiting')"
                    class="flex flex-1 flex-col items-center justify-center gap-1 px-3 py-2.5 font-medium transition-colors duration-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 md:flex-row md:gap-2 md:px-6 md:py-3.5 md:font-semibold md:rounded-xl">
                <svg class="size-4 md:size-5" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355Z"
                              fill="CurrentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V11.6893L15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2626 15.3232 13.9697 15.0303L11.4697 12.5303C11.329 12.3897 11.25 12.1989 11.25 12V8C11.25 7.58579 11.5858 7.25 12 7.25Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
                <span class="text-[10px] leading-tight md:text-base md:leading-normal">@lang('ads.awaiting')</span>
            </button>
            <button type="button"
                    wire:click="show_rejected"
                    :aria-selected="activeTab === 'rejected'"
                    :class="activeTab === 'rejected'
                        ? 'bg-blue-600 text-white shadow-md'
                        : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-800'"
                    role="tab"
                    aria-label="@lang('ads.rejected')"
                    class="flex flex-1 flex-col items-center justify-center gap-1 px-3 py-2.5 font-medium transition-colors duration-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 md:flex-row md:gap-2 md:px-6 md:py-3.5 md:font-semibold md:rounded-xl">
                <svg class="size-4 md:size-5" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M12 6.25C12.4142 6.25 12.75 6.58579 12.75 7V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V7C11.25 6.58579 11.5858 6.25 12 6.25Z"
                            fill="CurrentColor"></path>
                        <path
                            d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
                <span class="text-[10px] leading-tight md:text-base md:leading-normal">@lang('ads.rejected')</span>
            </button>
        </div>
    </div>
    <div class="relative">
        <div class="absolute right-0 top-8 w-full z-50" wire:loading>
            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                 class="hds-flight-icon--animation-loading mx-auto mt-32 w-20 h-20 animate-spin text-neutral-500">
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
        </div>
    </div>

    <div
        class="grid grid-cols-1  md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-4 md:gap-6 container mx-auto"
        wire:loading.class="blur-sm">
        @foreach ($ads as $ad)
            <div
                class="bg-white rounded-2xl shadow hover:shadow-gray-400 duration-200 hover:dark:shadow-gray-800 dark:bg-slate-900 dark:text-white py-2 px-2">
                <a id="{{ $ad->id }}" href="{{ route('ad.view', ['ad' => $ad]) }}" wire:navigate>
                    <div class="flex flex-row  relative ">
                        <div class="p-1 flex-shrink-0">
                            <img alt="{{$ad->title}}"
                                 class="rounded-lg object-cover object-center w-32 h-32 border border-solid dark:bg-gray-700"
                                 src="{{ $base_url }}/storage/@if($ad->images()->first())uploads/{{ $ad->slug . '/thumb.webp' }}@else{{'photos/default_image.png'}}@endif"
                                 loading="lazy">
                        </div>
                        <div class="p-3">
                            @if ($ad->status == 'published')
                                <span
                                    class="inline-flex items-center text-neutral-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-gray-800 dark:text-green-300 text-center align-middle absolute bottom-0 left-0">
                     {{ Verta($ad->updated_at)->formatDifference() }}
                </span>
                            @endif
                            <h2 class=" inline-block md:text-base font-medium">{{ str($ad->title)->words('16') }}</h2>
                            <br>
                            <div class="left-2 bottom-2 absolute">
                            </div>
                        </div>
                    </div>
                    <div
                        class="text-neutral-500 dark:text-sky-100 bg-slate-100 dark:bg-gray-800 p-1 rounded-md mt-1 text-sm w-full flex px-2">
                        @if($ad->city)
                            <div class="inline me-auto">
                                <svg class="w-5 h-5 inline" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M12 13.4299C13.7231 13.4299 15.12 12.0331 15.12 10.3099C15.12 8.58681 13.7231 7.18994 12 7.18994C10.2769 7.18994 8.88 8.58681 8.88 10.3099C8.88 12.0331 10.2769 13.4299 12 13.4299Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </g>
                                </svg>
                                {{ $ad->city->name }}
                            </div>
                        @endif
                        @if($ad->price)
                            <div class="inline ms-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-5 h-5 inline">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                </svg>
                                {{ $ad->numericPrice() }}
                            </div>
                        @endif
                    </div>
                    @if($this->getExpiryLabel($ad))
                        <div
                            class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                            {{ $this->getExpiryLabel($ad) }}
                        </div>
                    @endif
                    @if($ad->reject_reason && ($ad->status == 'rejected'))
                        <div
                            class="bg-rose-200 text-rose-900 text-sm p-2 mt-2 rounded-lg dark:bg-rose-800 dark:text-white">
                            @lang('adManagement.rejection_reason_label') : {{ $ad->reject_reason ?? '' }}</div>
                    @endif
                </a>
                <div>
                    <div class="flex flex-row gap-2">
                        <a href="{{ route('ad.edit' , ['ad' => $ad]) }}"
                           class="text-center dark:hover:text-white hover:border-blue-500 hover:text-white hover:bg-blue-500 border-slate-300 dark:border-gray-800 mx-auto inline border-2 py-1.5 border-solid rounded-lg w-full text-neutral-500 mt-2 dark:text-neutral-300 text-base/8 duration-300"
                           wire:navigate>@lang('ui.edit')
                            <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M11 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22H15C20 22 22 20 22 15V13"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path
                                        d="M16.04 3.02001L8.16 10.9C7.86 11.2 7.56 11.79 7.5 12.22L7.07 15.23C6.91 16.32 7.68 17.08 8.77 16.93L11.78 16.5C12.2 16.44 12.79 16.14 13.1 15.84L20.98 7.96001C22.34 6.60001 22.98 5.02001 20.98 3.02001C18.98 1.02001 17.4 1.66001 16.04 3.02001Z"
                                        stroke="CurrentColor" stroke-width="1.5" stroke-miterlimit="10"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M14.91 4.1499C15.58 6.5399 17.45 8.4099 19.85 9.0899" stroke="CurrentColor"
                                          stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </a>
                        <button onclick="confirmDelete({{ $ad->id }})"
                                class="text-center dark:hover:text-white hover:bg-rose-500 border-slate-300 dark:border-gray-800 hover:border-red-500 hover:text-white mx-auto inline border-2 py-1.5 border-solid rounded-lg w-full text-neutral-500 dark:text-neutral-300 mt-2 text-base/8 duration-300"
                                wire:navigate>@lang('ui.delete')
                            <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="currentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier"><title>delete_line</title>
                                    <g id="页面-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g id="System" transform="translate(-336.000000, 0.000000)" fill-rule="nonzero">
                                            <g id="delete_line" transform="translate(336.000000, 0.000000)">
                                                <path
                                                    d="M24,0 L24,24 L0,24 L0,0 L24,0 Z M12.5934901,23.257841 L12.5819402,23.2595131 L12.5108777,23.2950439 L12.4918791,23.2987469 L12.4918791,23.2987469 L12.4767152,23.2950439 L12.4056548,23.2595131 C12.3958229,23.2563662 12.3870493,23.2590235 12.3821421,23.2649074 L12.3780323,23.275831 L12.360941,23.7031097 L12.3658947,23.7234994 L12.3769048,23.7357139 L12.4804777,23.8096931 L12.4953491,23.8136134 L12.4953491,23.8136134 L12.5071152,23.8096931 L12.6106902,23.7357139 L12.6232938,23.7196733 L12.6232938,23.7196733 L12.6266527,23.7031097 L12.609561,23.275831 C12.6075724,23.2657013 12.6010112,23.2592993 12.5934901,23.257841 L12.5934901,23.257841 Z M12.8583906,23.1452862 L12.8445485,23.1473072 L12.6598443,23.2396597 L12.6498822,23.2499052 L12.6498822,23.2499052 L12.6471943,23.2611114 L12.6650943,23.6906389 L12.6699349,23.7034178 L12.6699349,23.7034178 L12.678386,23.7104931 L12.8793402,23.8032389 C12.8914285,23.8068999 12.9022333,23.8029875 12.9078286,23.7952264 L12.9118235,23.7811639 L12.8776777,23.1665331 C12.8752882,23.1545897 12.8674102,23.1470016 12.8583906,23.1452862 L12.8583906,23.1452862 Z M12.1430473,23.1473072 C12.1332178,23.1423925 12.1221763,23.1452606 12.1156365,23.1525954 L12.1099173,23.1665331 L12.0757714,23.7811639 C12.0751323,23.7926639 12.0828099,23.8018602 12.0926481,23.8045676 L12.108256,23.8032389 L12.3092106,23.7104931 L12.3186497,23.7024347 L12.3186497,23.7024347 L12.3225043,23.6906389 L12.340401,23.2611114 L12.337245,23.2485176 L12.337245,23.2485176 L12.3277531,23.2396597 L12.1430473,23.1473072 Z"
                                                    id="MingCute" fill-rule="nonzero"></path>
                                                <path
                                                    d="M20,5 C20.5523,5 21,5.44772 21,6 C21,6.55228 20.5523,7 20,7 L19.0001,7 L18.9975,7.07129 L18.9975,7.07129 L18.0638,20.1425 C17.9891,21.1891 17.1182,22 16.0689,22 L7.93116,22 C6.88189,22 6.011,21.1891 5.93624,20.1425 L5.00258,7.07129 C5.00088,7.04738 5.00002,7.02361 5,7 L4,7 C3.44772,7 3,6.55228 3,6 C3,5.44772 3.44772,5 4,5 L20,5 Z M16.9975,7 L7.00259,7 L7.93116,20 L16.0689,20 L16.9975,7 Z M14,2 C14.5523,2 15,2.44772 15,3 C15,3.55228 14.5523,4 14,4 L10,4 C9.44772,4 9,3.55228 9,3 C9,2.44772 9.44772,2 10,2 L14,2 Z"
                                                    id="形状" fill="currentColor"></path>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </button>
                    </div>

                    @if($ad->status == 'published' && (\App\Helpers\Configs::get('allow_boost_ads' , 1) || auth()->user()->is_admin()))
                        <a href="{{ route('ad_boost' , ['ad' => $ad]) }}"
                           class="px-3 py-2 mt-2 me-2 text-white w-full rounded-lg block border-2 border-red-500 bg-rose-500 text-center"
                           wire:navigate>@text('ads.boost_ad')
                            <svg class=" size-6 inline-block" fill="CurrentColor"
                                 viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                   stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M12,10h7L8,22l3-9H5L13,2Z"></path>
                                </g>
                            </svg>
                        </a>
                    @endif

                    @if($this->shouldShowRenewAction($ad))
                        <a href="{{ route('ad_renew' , ['ad' => $ad]) }}"
                           class="px-3 py-2 mt-2 text-white w-full rounded-lg block border-2 border-blue-600 bg-blue-500 text-center hover:bg-blue-700 hover:border-blue-700 duration-300"
                           wire:navigate>
                            @lang('ads.renew_ad_action')
                        </a>
                    @endif

                    @if($this->canShowReceiptAction($ad))
                        <a href="{{ route('ad_payment' , ['ad' => $ad]) }}"
                           class="px-3 py-2 mt-2 text-white w-full rounded-lg block border-2 border-blue-600 bg-blue-500 text-center hover:bg-blue-700 hover:border-blue-700 duration-300"
                           wire:navigate>
                            ارسال رسید پرداخت
                        </a>
                    @endif

                </div>
            </div>

            <form id="delete-form-{{ $ad->id }}" action="{{ route('ad.delete', $ad->slug) }}" method="POST"
                  style="display: none;">
                @csrf
            </form>

        @endforeach

        {{--
        @if($ads->count() == 0)
            <div class="text-neutral-400 mt-10">
                <p class="text-center text-lg font-semibold">@lang('dashboard.no_results_message')</p>
                <svg id="notFoundIcon" class="w-60 mx-auto mt-10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5" transform="rotate(-15 14.5094 9.77405)" fill="currentColor"></ellipse> <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5" transform="rotate(-15 8.71402 11.3278)" fill="currentColor"></ellipse> <path d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <path d="M13 16.0004L13.478 16.9742C13.8393 17.7104 14.7249 18.0198 15.4661 17.6689C16.2223 17.311 16.5394 16.4035 16.1708 15.6524L15.7115 14.7168" stroke="currentColor" stroke-width="1.5"></path> </g></svg>
            </div>
        @endif

        @if($loadMoreButton)
            @if ($endReached)
                <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2"> @lang('dashboard.all_ads_loaded_message')</p>
            @else
                <button class="block mt-4 mx-auto rounded-md bg-blue-400 dark:bg-blue-800 text-white py-2 w-48" id="loadmore" wire:click="loadMore">
                    @lang('dashboard.load_more_button')
                </button>
            @endif
        @endif

        <script>
            var container = document.querySelector("#loadmore");
            if(!isSafari){
                // i hate Safari
                container.addEventListener("scroll", function() {
                    var scrollTop = window.scrollY;
                    var scrollHeight = document.body.scrollHeight;
                    if (scrollTop + container.clientHeight >= scrollHeight) {
                        document.querySelector('#loadmore').click();
                    }
                });

                window.onscroll = function(ev) {
                    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                        document.querySelector('#loadmore').click();
                        Livewire.emit('loadMore');
                    }
                };
            }
        </script>
        --}}
    </div>
    @if($no_result)
        <div wire:loading.class="blur-sm"
             class="text-center bg-white dark:bg-slate-900 py-20 rounded-2xl mx-auto container text-neutral-500 dark:text-neutral-300">
            <p class="text-center text-lg font-semibold"> @lang('ui.no_result')</p>
            <svg class="size-24 inline-block mx-auto  mx-auto" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M11.5 21H12.5C16.2712 21 18.1569 21 19.3284 19.8284C20.5 18.6569 20.5 16.7713 20.5 13V6.99805C20.3548 7.00008 20.1509 7.00005 20 7.00002H4C3.84905 7.00005 3.6452 7.00008 3.5 6.99805V13C3.5 16.7713 3.5 18.6569 4.67157 19.8284C5.84315 21 7.72876 21 11.5 21ZM9.07612 11.1173C9 11.3011 9 11.5341 9 12C9 12.4659 9 12.6989 9.07612 12.8827C9.17761 13.1277 9.37229 13.3224 9.61732 13.4239C9.80109 13.5 10.0341 13.5 10.5 13.5H13.5C13.9659 13.5 14.1989 13.5 14.3827 13.4239C14.6277 13.3224 14.8224 13.1277 14.9239 12.8827C15 12.6989 15 12.4659 15 12C15 11.5341 15 11.3011 14.9239 11.1173C14.8224 10.8723 14.6277 10.6776 14.3827 10.5761C14.1989 10.5 13.9659 10.5 13.5 10.5H10.5C10.0341 10.5 9.80109 10.5 9.61732 10.5761C9.37229 10.6776 9.17761 10.8723 9.07612 11.1173Z"
                          fill="CurrentColor"></path>
                    <g opacity="0.5">
                        <path
                            d="M2 5C2 4.05719 2 3.58579 2.29289 3.29289C2.58579 3 3.05719 3 4 3H20C20.9428 3 21.4142 3 21.7071 3.29289C22 3.58579 22 4.05719 22 5C22 5.94281 22 6.41421 21.7071 6.70711C21.4142 7 20.9428 7 20 7H4C3.05719 7 2.58579 7 2.29289 6.70711C2 6.41421 2 5.94281 2 5Z"
                            fill="CurrentColor"></path>
                    </g>
                </g>
            </svg>
        </div>
    @endif

    @if($show_load_more_button)
        <button class="mx-auto block py-8 w-full" wire:loading.class="animate-pulse" wire:click="load_more">
            <svg class="size-6 mx-auto block" viewBox="0 -4.5 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg"
                 fill="CurrentColor" stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier"><title>arrow_down [CurrentColor]</title>
                    <desc>Created with Sketch.</desc>
                    <defs></defs>
                    <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="Dribbble-Light-Preview" transform="translate(-220.000000, -6684.000000)"
                           fill="CurrentColor">
                            <g id="icons" transform="translate(56.000000, 160.000000)">
                                <path
                                    d="M164.292308,6524.36583 L164.292308,6524.36583 C163.902564,6524.77071 163.902564,6525.42619 164.292308,6525.83004 L172.555873,6534.39267 C173.33636,6535.20244 174.602528,6535.20244 175.383014,6534.39267 L183.70754,6525.76791 C184.093286,6525.36716 184.098283,6524.71997 183.717533,6524.31405 C183.328789,6523.89985 182.68821,6523.89467 182.29347,6524.30266 L174.676479,6532.19636 C174.285736,6532.60124 173.653152,6532.60124 173.262409,6532.19636 L165.705379,6524.36583 C165.315635,6523.96094 164.683051,6523.96094 164.292308,6524.36583"
                                    id="arrow_down-[CurrentColor]"></path>
                            </g>
                        </g>
                    </g>
                </g>
            </svg>
        </button>
    @endif

    <script>
        function confirmDelete(postId) {
            Swal.fire({
                title: '@lang('ui.are_you_sure')',
                text: '@lang('ui.this_action_cannot_undo')',
                icon: 'warning',
                customClass: {
                    popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                    confirmButton: 'bg-rose-500',
                },
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '@lang('ui.yes_delete')',
                cancelButtonText: '@lang('ui.cancel')'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + postId).submit();
                }
            });
        }
    </script>
</div>
