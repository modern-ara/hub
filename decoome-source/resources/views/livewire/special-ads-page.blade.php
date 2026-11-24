<div>
    <div class="flex items-center align-middle mb-4 justify-center">
        <h2 class="font-semibold text-xl ms-8 text-orange-500 dark:text-orange-700">@lang('forms.special_position')</h2>
        <svg class="size-8 ms-4 animate-pulse" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path opacity="0.5"
                      d="M12.8324 21.8013C15.9583 21.1747 20 18.926 20 13.1112C20 7.8196 16.1267 4.29593 13.3415 2.67685C12.7235 2.31757 12 2.79006 12 3.50492V5.3334C12 6.77526 11.3938 9.40711 9.70932 10.5018C8.84932 11.0607 7.92052 10.2242 7.816 9.20388L7.73017 8.36604C7.6304 7.39203 6.63841 6.80075 5.85996 7.3946C4.46147 8.46144 3 10.3296 3 13.1112C3 20.2223 8.28889 22.0001 10.9333 22.0001C11.0871 22.0001 11.2488 21.9955 11.4171 21.9858C11.863 21.9296 11.4171 22.085 12.8324 21.8013Z"
                      fill="#f51414"></path>
                <path
                    d="M8 18.4442C8 21.064 10.1113 21.8742 11.4171 21.9858C11.863 21.9296 11.4171 22.085 12.8324 21.8013C13.871 21.4343 15 20.4922 15 18.4442C15 17.1465 14.1814 16.3459 13.5401 15.9711C13.3439 15.8564 13.1161 16.0008 13.0985 16.2273C13.0429 16.9454 12.3534 17.5174 11.8836 16.9714C11.4685 16.4889 11.2941 15.784 11.2941 15.3331V14.7439C11.2941 14.3887 10.9365 14.1533 10.631 14.3346C9.49507 15.0085 8 16.3949 8 18.4442Z"
                    fill="#f51414"></path>
            </g>
        </svg>
    </div>

    @php($archiveGridColsClass = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN) ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-1 md:gap-1' : 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-2 md:gap-4')
    <div :class="grid ? '{{ $archiveGridColsClass }}' : ''"
         class="grid grid-cols-1 md:grid-cols-1 container mx-auto" wire:loading.class="blur-sm"
         wire:target="get_ads">
        @include('listing::livewire.components.archive' , [$ads])
    </div>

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
        @if (($endReached ?? null))
            <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2">
                @lang('forms.all_ads_loaded')</p>
        @else
            <div x-intersect:enter="$wire.loadMore"></div>
        @endif
    @endif
</div>

</div>


