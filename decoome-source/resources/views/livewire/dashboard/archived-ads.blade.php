<div class="container mx-auto">
    <div class="bg-rose-500/15 text-rose-500 p-4 rounded-md mb-4 text-sm font-medium">
        @lang('dashboard.archived_ads_note')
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

    @php($archiveGridColsClass = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN) ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-1 md:gap-1' : 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-4 md:gap-6')
    <div
        class="grid grid-cols-1  md:grid-cols-1 {{ $archiveGridColsClass }} container mx-auto"
        wire:loading.class="blur-sm">
        @include('listing::livewire.components.archive' , [$ads])

        {{--
        @if($ads->count() == 0)
            <div class="text-neutral-400 mt-10">
                <p class="text-center text-lg font-semibold">@lang('dashboard.no_results_found')</p>
                <svg id="notFoundIcon" class="w-60 mx-auto mt-10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5" transform="rotate(-15 14.5094 9.77405)" fill="currentColor"></ellipse> <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5" transform="rotate(-15 8.71402 11.3278)" fill="currentColor"></ellipse> <path d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <path d="M13 16.0004L13.478 16.9742C13.8393 17.7104 14.7249 18.0198 15.4661 17.6689C16.2223 17.311 16.5394 16.4035 16.1708 15.6524L15.7115 14.7168" stroke="currentColor" stroke-width="1.5"></path> </g></svg>
            </div>
        @endif

        @if($loadMoreButton)
            @if ($endReached)
                <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2"> @lang('dashboard.all_ads_loaded')</p>
            @else
                <button class="block mt-4 mx-auto rounded-md bg-blue-400 dark:bg-blue-800 text-white py-2 w-48" id="loadmore" wire:click="loadMore">
                    @lang('dashboard.load_more')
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
</div>


