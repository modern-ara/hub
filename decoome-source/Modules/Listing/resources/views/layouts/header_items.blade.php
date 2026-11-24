@if(\App\Helpers\Configs::get('Multilingual_module' , 0))
    @include('multilingual::switch-locale')
@endif

@if(\App\Helpers\Configs::get('allow_user_to_city_filter' , 1))
    @livewire('listing::widgets.location-filter', ['showMobileButton' => false, 'showDesktopButton' => true])
@endif

@auth
    @if(\App\Helpers\Configs::get('Chat_feature' , 1))
        <a href="{{ route('conversations') }}" x-tooltip="'@lang('messages.chats')'"
           class="chat_header text-neutral-900 h-10 ms-1 justify-center align-middle items-center hidden md:flex rounded-full px-2 text-sm  py-0 dark:text-white hover:bg-slate-500/10 dark:hover:bg-white/20 relative delay-100 duration-100 ltr:flex-row-reverse rtl:flex-row gap-1"
           x-show="show_search === false"
           wire:navigate>
            <svg class="svg size-6 text-blue-500/80" viewBox="0 0 24 24"
                 fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path opacity="0.4"
                          d="M16 2H8C4 2 2 4 2 8V21C2 21.55 2.45 22 3 22H16C20 22 22 20 22 16V8C22 4 20 2 16 2Z"
                          fill="CurrentColor"></path>
                    <path
                        d="M17 8.75H7C6.59 8.75 6.25 9.09 6.25 9.5C6.25 9.91 6.59 10.25 7 10.25H17C17.41 10.25 17.75 9.91 17.75 9.5C17.75 9.09 17.41 8.75 17 8.75Z"
                        fill="CurrentColor"></path>
                    <path
                        d="M14 13.75H7C6.59 13.75 6.25 14.09 6.25 14.5C6.25 14.91 6.59 15.25 7 15.25H14C14.41 15.25 14.75 14.91 14.75 14.5C14.75 14.09 14.41 13.75 14 13.75Z"
                        fill="CurrentColor"></path>
                </g>
            </svg>
            @if(auth()->check() && auth()->user()->unread_messages_count)
                <div
                    class="p-1 rounded-full bg-rose-500 absolute top-1 ltr:left-2 rtl:right-2 text-[0.70rem] animate__animated animate__headShake">
                </div>
            @endif
        </a>
    @endif
@endauth

@if(\App\Helpers\Configs::get('DigitalFile_module', 0))
    @livewire('digitalfile::header-cart')
@endif

@if(\App\Helpers\Configs::get('Business_module', 0))
    @livewire('business::header-cart')
@endif

@if(\App\Helpers\Configs::get('CarAgency_module' , 0))
    @include('caragency::header_links')
@elseif(\App\Helpers\Configs::get('Wholesale_module' , 0))
    <a href="{{ route('wholesale_ad_products') }}"
       class="svg hidden md:block text-neutral-900 h-10 ms-1 justify-center align-middle flex-row items-center md:flex rounded-lg px-2 text-sm py-0 dark:text-white transition  group hover:bg-slate-500/10 dark:hover:bg-white/20 delay-100 duration-100"
       x-show="show_search === false"
       wire:navigate>
        @lang('ui.products')
        <svg class="svg size-6 text-blue-500/80 ms-1" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path
                    d="M8.42229 20.6181C10.1779 21.5395 11.0557 22.0001 12 22.0001V12.0001L2.63802 7.07275C2.62423 7.09491 2.6107 7.11727 2.5974 7.13986C2 8.15436 2 9.41678 2 11.9416V12.0586C2 14.5834 2 15.8459 2.5974 16.8604C3.19479 17.8749 4.27063 18.4395 6.42229 19.5686L8.42229 20.6181Z"
                    fill="CurrentColor"></path>
                <path opacity="0.7"
                      d="M17.5774 4.43152L15.5774 3.38197C13.8218 2.46066 12.944 2 11.9997 2C11.0554 2 10.1776 2.46066 8.42197 3.38197L6.42197 4.43152C4.31821 5.53552 3.24291 6.09982 2.6377 7.07264L11.9997 12L21.3617 7.07264C20.7564 6.09982 19.6811 5.53552 17.5774 4.43152Z"
                      fill="CurrentColor"></path>
                <path opacity="0.5"
                      d="M21.4026 7.13986C21.3893 7.11727 21.3758 7.09491 21.362 7.07275L12 12.0001V22.0001C12.9443 22.0001 13.8221 21.5395 15.5777 20.6181L17.5777 19.5686C19.7294 18.4395 20.8052 17.8749 21.4026 16.8604C22 15.8459 22 14.5834 22 12.0586V11.9416C22 9.41678 22 8.15436 21.4026 7.13986Z"
                      fill="CurrentColor"></path>
                <path
                    d="M6.32334 4.48382C6.35617 4.46658 6.38926 4.44922 6.42261 4.43172L7.91614 3.64795L17.0169 8.65338L21.0406 6.64152C21.1783 6.79745 21.298 6.96175 21.4029 7.13994C21.5525 7.39396 21.6646 7.66352 21.7487 7.96455L17.7503 9.96373V13.0002C17.7503 13.4144 17.4145 13.7502 17.0003 13.7502C16.5861 13.7502 16.2503 13.4144 16.2503 13.0002V10.7137L12.7503 12.4637V21.9042C12.4934 21.9682 12.2492 22.0002 12.0003 22.0002C11.7515 22.0002 11.5072 21.9682 11.2503 21.9042V12.4637L2.25195 7.96455C2.33601 7.66352 2.44813 7.39396 2.59771 7.13994C2.70264 6.96175 2.82232 6.79745 2.96001 6.64152L12.0003 11.1617L15.3865 9.46857L6.32334 4.48382Z"
                    fill="CurrentColor"></path>
            </g>
        </svg>
    </a>

    <a href="{{ route('wholesale_purchaseRequests') }}"
       class="svg hidden md:block text-neutral-900 h-10 ms-1 justify-center align-middle flex-row items-center md:flex rounded-lg px-2 text-sm py-0 dark:text-white transition  group hover:bg-slate-500/10 dark:hover:bg-white/20 delay-100 duration-100"
       x-show="show_search === false"
       wire:navigate>
        @lang('forms.buyers')
        <svg class="svg size-6 text-blue-500/80 ms-1" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <circle opacity="0.4" cx="15" cy="6" r="3" fill="CurrentColor"></circle>
                <ellipse opacity="0.4" cx="16" cy="17" rx="5" ry="3" fill="CurrentColor"></ellipse>
                <circle cx="9.00098" cy="6" r="4" fill="CurrentColor"></circle>
                <ellipse cx="9.00098" cy="17.001" rx="7" ry="4" fill="CurrentColor"></ellipse>
            </g>
        </svg>
    </a>
@endif

@php
    $digitalFileEnabled = \App\Helpers\Configs::get('DigitalFile_module', 0);
    $canCreateDigitalFileAd = !$digitalFileEnabled || \Modules\DigitalFile\App\Support\DigitalFileSeller::canCreateAd(auth()->user());
@endphp

@if(!\App\Helpers\Configs::get('Wholesale_module' , 0) && !\App\Helpers\Configs::get('CarAgency_module' , 0))
    @if($canCreateDigitalFileAd)
        <a href="{{ route('ad.create') }}"
           class="submit_button bg-gradient from-blue-700 to-blue-400 bg-gradient-to-tr text-white h-10 justify-center align-middle
            hidden md:flex border-4 border-solid rounded-full px-2 text-sm py-0 dark:text-white ms-1 duration-200 transition
             hover:text-white group ltr:flex-row-reverse rtl:flex-row gap-1 font-medium items-center dark:border-blue-800"
           x-show=" show_search=== false"
           x-transition
           wire:navigate>

            <svg
                class="size-4 hidden lg:block"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M12 3L14.0357 8.16153C14.2236 8.63799 14.3175 8.87622 14.4614 9.0771C14.5889 9.25516 14.7448 9.41106 14.9229 9.53859C15.1238 9.68245 15.362 9.77641 15.8385 9.96432L21 12L15.8385 14.0357C15.362 14.2236 15.1238 14.3175 14.9229 14.4614C14.7448 14.5889 14.5889 14.7448 14.4614 14.9229C14.3175 15.1238 14.2236 15.362 14.0357 15.8385L12 21L9.96432 15.8385C9.77641 15.362 9.68245 15.1238 9.53859 14.9229C9.41106 14.7448 9.25516 14.5889 9.0771 14.4614C8.87622 14.3175 8.63799 14.2236 8.16153 14.0357L3 12L8.16153 9.96432C8.63799 9.77641 8.87622 9.68245 9.0771 9.53859C9.25516 9.41106 9.41106 9.25516 9.53859 9.0771C9.68245 8.87622 9.77641 8.63799 9.96432 8.16153L12 3Z"
                        stroke="CurrentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </g>
            </svg>

            <svg class="size-6 text-white group-hover:text-white group-hover:rotate-90 duration-200 lg:hidden"
                 viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M12.75 8C12.75 7.58579 12.4142 7.25 12 7.25C11.5858 7.25 11.25 7.58579 11.25 8H12.75ZM11.25 16C11.25 16.4142 11.5858 16.75 12 16.75C12.4142 16.75 12.75 16.4142 12.75 16H11.25ZM8 11.25C7.58579 11.25 7.25 11.5858 7.25 12C7.25 12.4142 7.58579 12.75 8 12.75V11.25ZM16 12.75C16.4142 12.75 16.75 12.4142 16.75 12C16.75 11.5858 16.4142 11.25 16 11.25V12.75ZM11.25 8V16H12.75V8H11.25ZM8 12.75H16V11.25H8V12.75ZM20.25 12C20.25 16.5563 16.5563 20.25 12 20.25V21.75C17.3848 21.75 21.75 17.3848 21.75 12H20.25ZM12 20.25C7.44365 20.25 3.75 16.5563 3.75 12H2.25C2.25 17.3848 6.61522 21.75 12 21.75V20.25ZM3.75 12C3.75 7.44365 7.44365 3.75 12 3.75V2.25C6.61522 2.25 2.25 6.61522 2.25 12H3.75ZM12 3.75C16.5563 3.75 20.25 7.44365 20.25 12H21.75C21.75 6.61522 17.3848 2.25 12 2.25V3.75Z"
                        fill="CurrentColor"></path>
                </g>
            </svg>

            <span class="hidden lg:block">
                    @if(auth()->check())
                    @text('ads.submit_ad')
                @else
                    @text('ads.login_and_submit_ad')
                @endif
                        </span>
        </a>
    @elseif($digitalFileEnabled && auth()->check())
        <a href="{{ route('digitalfile.request_seller') }}"
           class="submit_button bg-blue-500 text-white h-10 justify-center align-middle items-center hidden md:flex border-2 border-solid rounded-lg px-3 text-sm dark:border-gray-800 py-0 dark:text-white ms-1 hover:bg-blue-600 transition hover:text-white group ltr:flex-row-reverse rtl:flex-row gap-1"
           x-show="show_search === false"
           x-transition
           wire:navigate>
            @lang('digitalfile::digitalfile.become_seller')
        </a>
    @endif
@endif
