<div class="container mx-auto">
    <h1 class="text-center font-semibold md:text-lg mb-2 mt-2 md:mt-0">{{ $title }}</h1>
    @if(!empty($categorySuggestion['url']) && !empty($categorySuggestion['label']))
        <div class="mb-3 md:mb-4">
            <a href="{{ $categorySuggestion['url'] }}"
               class="block w-full rounded-xl border border-sky-200/70 bg-sky-50 px-3 py-2 text-sm text-sky-700 transition hover:bg-sky-100 dark:border-sky-500/30 dark:bg-sky-900/20 dark:text-sky-200">
                مشاهده کامل آگهی های دسته
                <span class="font-semibold">{{ $categorySuggestion['label'] }}</span>
            </a>
        </div>
    @endif
    <div>
        @php($archiveGridColsClass = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN) ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-1 md:gap-1' : 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-2 md:gap-4')
        <div :class="grid ? '{{ $archiveGridColsClass }}' : ''"
             class="grid grid-cols-1 md:grid-cols-1 mx-auto container" wire:loading.class="blur-sm"
             wire:target="get_ads">
            @include('listing::livewire.components.archive' , [$ads])
        </div>
        @if($ads->count() == 0)
            <div class="text-neutral-400 mt-10">
                <p class="text-center text-lg font-semibold">@lang('forms.no_search_results')</p>
                <svg id="notFoundIcon" class="w-60 mx-auto mt-10" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5" transform="rotate(-15 14.5094 9.77405)"
                                 fill="currentColor"></ellipse>
                        <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5" transform="rotate(-15 8.71402 11.3278)"
                                 fill="currentColor"></ellipse>
                        <path
                            d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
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
            @if (($endReached ?? null))
                <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2">
                    @lang('forms.all_ads_loaded')</p>
            @else
                <div x-intersect:enter="$wire.loadMore"></div>
            @endif
        @endif
    </div>

    {{--
    @if($content)
        <hr class="dark:border-gray-800 border-gray-100">
        <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 mx-auto mt-4">
            <div class="container mx-auto" id="main_content">
                {!! $content !!}
            </div>
        </div>
    @endif
    --}}

    <style>
        html {
            scroll-behavior: auto !important;
        }
    </style>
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
    </script>
</div>


