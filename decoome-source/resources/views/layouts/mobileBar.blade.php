@php
    $showMobileBarLabel = \App\Helpers\Configs::get('showMobileBar_label', 1);
    $chatFeature = \App\Helpers\Configs::get('Chat_feature', 1);
    $currentPath = trim(request()->path(), '/');

    $isHomeActive = request()->url() === route('home');
    $isBookmarksActive = $currentPath === 'bookmarks'
        || str_starts_with($currentPath, 'bookmarks/')
        || $currentPath === 'dashboard/bookmarks'
        || str_starts_with($currentPath, 'dashboard/bookmarks/');
    $isAdCreateActive = request()->url() === route('ad.create');
    $isConversationsActive = $currentPath === 'conversation' || str_starts_with($currentPath, 'conversation/');
    $isDashboardActive = ($currentPath === 'dashboard' || str_starts_with($currentPath, 'dashboard/')) && ! $isBookmarksActive;
    $digitalFileEnabled = \App\Helpers\Configs::get('DigitalFile_module', 0);
    $showAdCreateButton = ! $digitalFileEnabled || \Modules\DigitalFile\App\Support\DigitalFileSeller::canCreateAd(auth()->user());
    $mobileBarItemsCount = 3 + ($chatFeature ? 1 : 0) + ($showAdCreateButton ? 1 : 0);
@endphp

<div id="mobile-navbar" x-show="ShowMobileBottomBar === true"
     class="fixed bottom-0 left-0 z-50 w-full text-gray-600 border-t shadow-2xl md:hidden bg-white/80 backdrop-blur-xl border-white/20 dark:bg-gray-800/80 dark:border-gray-700/30 dark:text-gray-400"
     style="height: calc({{ $showMobileBarLabel ? '3.5rem' : '3rem' }} + env(safe-area-inset-bottom)); padding-bottom: env(safe-area-inset-bottom);">
    <div @class([
            'grid h-full max-w-lg mx-auto font-medium px-2',
            'grid-cols-5' => $mobileBarItemsCount === 5,
            'grid-cols-4' => $mobileBarItemsCount === 4,
            'grid-cols-3' => $mobileBarItemsCount === 3,
            ])>
        <a x-tooltip="'@lang('ui.home_page')'" href="{{ route('home')}}"
           class="relative inline-flex flex-col items-center justify-center rounded-xl group transition-all duration-200 {{ $isHomeActive ? 'bg-blue-500/20 backdrop-blur-sm dark:bg-blue-400/20 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400' }}"
           wire:navigate>
            <div class="relative">
                <svg
                    class="w-5 h-5 transition-all duration-200 {{ $isHomeActive ? 'text-blue-600 dark:text-blue-400' : 'group-hover:scale-110' }}"
                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracurrentColorerCarrier" stroke-linecurrentcap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_icurrentColoronCarrier">
                        <path
                            d="M2.36407 12.9579C1.98463 10.3208 1.79491 9.00229 2.33537 7.87495C2.87583 6.7476 4.02619 6.06234 6.32691 4.69181L7.71175 3.86687C9.80104 2.62229 10.8457 2 12 2C13.1543 2 14.199 2.62229 16.2882 3.86687L17.6731 4.69181C19.9738 6.06234 21.1242 6.7476 21.6646 7.87495C22.2051 9.00229 22.0154 10.3208 21.6359 12.9579L21.3572 14.8952C20.8697 18.2827 20.626 19.9764 19.451 20.9882C18.2759 22 16.5526 22 13.1061 22H10.8939C7.44737 22 5.72409 22 4.54903 20.9882C3.37396 19.9764 3.13025 18.2827 2.64284 14.8952L2.36407 12.9579Z"
                            stroke="currentColor" stroke-width="1.8"></path>
                        <path d="M15 18H9" stroke="currentColor" stroke-width="1.8"
                              stroke-linecurrentcap="round"></path>
                    </g>
                </svg>
            </div>
            @if($showMobileBarLabel)
                <span
                    class="text-center text-xs font-medium mt-1 transition-colors duration-200 {{ $isHomeActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400' }}">
                    @text('ads.ads')
                </span>
            @endif
        </a>

        <a x-tooltip="'@lang('messages.bookmarks')'" href="{{ route('bookmarks') }}"
           class="relative inline-flex flex-col items-center justify-center rounded-xl group transition-all duration-200 {{ $isBookmarksActive ? 'bg-blue-500/20 backdrop-blur-sm dark:bg-blue-400/20 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400' }}"
           wire:navigate>
            <div class="relative">
                <svg
                    class="w-5 h-5 transition-all duration-200 {{ $isBookmarksActive ? 'text-blue-600 dark:text-blue-400' : 'group-hover:scale-110' }}"
                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M12.89 5.87988H5.10999C3.39999 5.87988 2 7.27987 2 8.98987V20.3499C2 21.7999 3.04 22.4199 4.31 21.7099L8.23999 19.5199C8.65999 19.2899 9.34 19.2899 9.75 19.5199L13.68 21.7099C14.95 22.4199 15.99 21.7999 15.99 20.3499V8.98987C16 7.27987 14.6 5.87988 12.89 5.87988Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path
                            d="M16 8.98987V20.3499C16 21.7999 14.96 22.4099 13.69 21.7099L9.76001 19.5199C9.34001 19.2899 8.65999 19.2899 8.23999 19.5199L4.31 21.7099C3.04 22.4099 2 21.7999 2 20.3499V8.98987C2 7.27987 3.39999 5.87988 5.10999 5.87988H12.89C14.6 5.87988 16 7.27987 16 8.98987Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path opacity="0.4"
                              d="M22 5.10999V16.47C22 17.92 20.96 18.53 19.69 17.83L16 15.77V8.98999C16 7.27999 14.6 5.88 12.89 5.88H8V5.10999C8 3.39999 9.39999 2 11.11 2H18.89C20.6 2 22 3.39999 22 5.10999Z"
                              stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </div>
            @if($showMobileBarLabel)
                <span
                    class="text-center text-xs font-medium mt-1 transition-colors duration-200 {{ $isBookmarksActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400' }}">
                    @lang('messages.bookmarks')
                </span>
            @endif
        </a>

        @if($showAdCreateButton)
            <a x-tooltip="'@text('ads.submit_ad')'" href="{{ route('ad.create') }}"
               class="submit_button relative inline-flex flex-col items-center justify-center rounded-xl group transition-all duration-200 {{ $isAdCreateActive ? 'bg-blue-500/20 backdrop-blur-sm dark:bg-blue-400/20 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400' }}"
               wire:navigate>
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                     stroke="currentColor"
                     class="w-5 h-5 transition-all duration-200 {{ $isAdCreateActive ? 'text-blue-600 dark:text-blue-400' : 'group-hover:scale-110' }}">
                    <path d="M9 12H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path d="M12 9L12 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path
                        d="M3 12C3 4.5885 4.5885 3 12 3C19.4115 3 21 4.5885 21 12C21 19.4115 19.4115 21 12 21C4.5885 21 3 19.4115 3 12Z"
                        stroke="currentColor" stroke-width="1.8"/>
                </svg>
            </div>
            @if($showMobileBarLabel)
                <span
                    class="text-center text-xs font-medium mt-1 transition-colors duration-200 {{ $isAdCreateActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400' }}">
                    @text('ads.submit_ad')
                </span>
            @endif
            </a>
        @endif

        @if($chatFeature)
            <a x-tooltip="'@lang('messages.chats')'" href="{{ route('conversations') }}"
               class="relative inline-flex flex-col items-center justify-center rounded-xl group transition-all duration-200 {{ $isConversationsActive ? 'bg-blue-500/20 backdrop-blur-sm dark:bg-blue-400/20 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400' }}"
               wire:navigate>
                @if(auth()->check() && auth()->user()->unread_messages_count)
                    <div
                        class="absolute flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-rose-500 rounded-full -top-1 -right-1 animate-pulse">
                        {{ auth()->user()->unread_messages_count > 9 ? '9+' : auth()->user()->unread_messages_count }}
                    </div>
                @endif
                <div class="relative">
                    <svg
                        class="w-5 h-5 transition-all duration-200 {{ $isConversationsActive ? 'text-blue-600 dark:text-blue-400' : 'group-hover:scale-110' }}"
                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22Z"
                                stroke="CurrentColor" stroke-width="1.5"></path>
                            <path opacity="1" d="M8 12H8.009M11.991 12H12M15.991 12H16" stroke="CurrentColor"
                                  stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                </div>
                @if($showMobileBarLabel)
                    <span
                        class="text-center text-xs font-medium mt-1 transition-colors duration-200 {{ $isConversationsActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400' }}">
                        @lang('messages.chats')
                    </span>
                @endif
            </a>
        @endif

        <a x-tooltip="'@lang('user.profile')'" href="{{ route('dashboard') }}"
           class="relative inline-flex flex-col items-center justify-center rounded-xl group transition-all duration-200 {{ $isDashboardActive ? 'bg-blue-500/20 backdrop-blur-sm dark:bg-blue-400/20 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400' }}"
           wire:navigate>
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                     stroke="currentColor"
                     class="w-5 h-5 transition-all duration-200 {{ $isDashboardActive ? 'text-blue-600 dark:text-blue-400' : 'group-hover:scale-110' }}">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            @if($showMobileBarLabel)
                <span
                    class="text-center text-xs font-medium mt-1 transition-colors duration-200 {{ $isDashboardActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400' }}">
                        @lang('user.profile')
                    </span>
            @endif
        </a>

    </div>
</div>
