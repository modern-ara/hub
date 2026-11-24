<div x-init="getViewedAds()" class="container mx-auto scrollbar-hide" wire:ignore>
    @if(count($ads))
        <div class="rounded-2xl mt-4 scrollbar-hide">
            <div
                class="dark:text-neutral-200 text-neutral-60 "
                style="height: 240px" wire:ignore>
                <div class="flex items-center align-middle mb-2 flex-wrap">
                    <svg class="size-4 me-2 ms-2 text-yellow-500" fill="CurrentColor" viewBox="0 0 16 16"
                         xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M3.06,9.64A4.68,4.68,0,1,1,9.64,3.06L10,3a7.83,7.83,0,0,1,1.29.12,6,6,0,1,0-8.13,8.13A7.83,7.83,0,0,1,3,10C3,9.88,3.05,9.76,3.06,9.64Zm8.68-5.38A5.74,5.74,0,0,0,10.24,4H10a6,6,0,0,0-6,6c0,.08,0,.16,0,.24a5.74,5.74,0,0,0,.25,1.5,6,6,0,1,0,7.48-7.48ZM10,14.7A4.7,4.7,0,0,1,5.76,12H6a6,6,0,0,0,6-6c0-.08,0-.16,0-.24a4.69,4.69,0,0,1-2,8.94Z"></path>
                        </g>
                    </svg>
                    <span class="text-yellow-500 font-medium text-sm">
                        @if(\App\Helpers\Configs::get('similar_ads_display_mode', 'category') == 'price')
                            @lang('ads.cheaper_same_product')
                        @else
                            @text('ads.similar_ads')
                        @endif
                    </span>
                    @if(count($ads) > 2)
                        <div class="hidden md:block ms-auto md:flex flex-row align-middle gap-6 text-neutral-500">
                            <button type="button" aria-label="@lang('pagination.next')" onclick="document.querySelector('#home_items_box').scrollLeft += 670;">
                                <svg class="size-6 opacity-50" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path opacity="0.8" fill-rule="evenodd" clip-rule="evenodd"
                                              d="M3.25 12C3.25 11.5858 3.58579 11.25 4 11.25H13.25V12.75H4C3.58579 12.75 3.25 12.4142 3.25 12Z"
                                              fill="CurrentColor"></path>
                                        <path
                                            d="M13.25 12.75V18C13.25 18.3034 13.4327 18.5768 13.713 18.6929C13.9932 18.809 14.3158 18.7449 14.5303 18.5304L20.5303 12.5304C20.671 12.3897 20.75 12.1989 20.75 12C20.75 11.8011 20.671 11.6103 20.5303 11.4697L14.5303 5.46969C14.3158 5.25519 13.9932 5.19103 13.713 5.30711C13.4327 5.4232 13.25 5.69668 13.25 6.00002V11.25V12.75Z"
                                            fill="CurrentColor"></path>
                                    </g>
                                </svg>
                            </button>

                            <button type="button" aria-label="@lang('pagination.previous')" onclick="document.querySelector('#home_items_box').scrollLeft -= 670;">
                                <svg class="size-6 opacity-50" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path opacity="0.8" fill-rule="evenodd" clip-rule="evenodd"
                                              d="M20.75 12C20.75 11.5858 20.4142 11.25 20 11.25H10.75V12.75H20C20.4142 12.75 20.75 12.4142 20.75 12Z"
                                              fill="CurrentColor"></path>
                                        <path
                                            d="M10.75 18C10.75 18.3034 10.5673 18.5768 10.287 18.6929C10.0068 18.809 9.68417 18.7449 9.46967 18.5304L3.46967 12.5304C3.32902 12.3897 3.25 12.1989 3.25 12C3.25 11.8011 3.32902 11.6103 3.46967 11.4697L9.46967 5.46969C9.68417 5.25519 10.0068 5.19103 10.287 5.30711C10.5673 5.4232 10.75 5.69668 10.75 6.00002V18Z"
                                            fill="CurrentColor"></path>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="relative max-w-full w-full block overflow-x-hidden scrollbar-hide">
                    <div
                        class="max-w-full mx-auto min-w-0 dark:highlight-white/5 w-full grid overflow-y-hidden overflow-x-hidden scrollbar-hide">
                        <div id="home_items_box" style="scroll-behavior: smooth"
                             class="flex max-w-full flex-row overflow-y-hidden overflow-x-auto items-stretch gap-2 scrollbar-hide rounded-lg p-1">
                            @include('listing::livewire.components.archive' , [$ads])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .archive_ad_item {
            width: 25rem !important;
            min-width: 25rem !important;
            max-width: 25rem !important;
        }
    </style>
</div>
