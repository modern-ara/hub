<div class="container mx-auto">
    <div class="bg-white rounded-2xl dark:bg-slate-900 p-4 mb-4">
        <h1 class="text-center mb-4 bg-slate-100 px-4 py-2 rounded-lg dark:bg-gray-800/50">@lang('ads.ads_of')
            <span
                class="font-semibold">{{ $user_name }}</span></h1>
        <svg class="size-8 mx-auto block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
             stroke="CurrentColor">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <circle cx="12" cy="6" r="4" stroke="CurrentColor" stroke-width="1.5"></circle>
                <ellipse opacity="0.5" cx="12" cy="17" rx="7" ry="4" stroke="CurrentColor" stroke-width="1.5"></ellipse>
            </g>
        </svg>
    </div>
    <div :class="grid ? 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3' : 'container mx-auto'"
         class="grid grid-cols-1 md:grid-cols-1 gap-2 md:gap-4 mx-auto container" wire:loading.class="blur-sm"
         wire:target="get_ads">
        @foreach($ads as $ad)
            <a class="relative" onclick="saveScrollPosition()"
               href="{{ route('ad.view', ['ad' => $ad]) }}"
               wire:navigate>
                <div

                    class="rounded-2xl shadow hover:shadow-md hover:shadow-gray-300 duration-200 hover:dark:shadow-gray-800 dark:text-white py-2 px-2 skeleton bg-white dark:bg-slate-900">
                    <div class="flex flex-row  relative ">
                        @if($ad->aparat_video)
                            <svg
                                class="absolute left-2 bottom-2 me-auto dark:text-white rounded-full bg-white p-1 size-6 dark:bg-slate-900/50 z-10"
                                viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                   stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M16 10L18.5768 8.45392C19.3699 7.97803 19.7665 7.74009 20.0928 7.77051C20.3773 7.79703 20.6369 7.944 20.806 8.17433C21 8.43848 21 8.90095 21 9.8259V14.1741C21 15.099 21 15.5615 20.806 15.8257C20.6369 16.056 20.3773 16.203 20.0928 16.2295C19.7665 16.2599 19.3699 16.022 18.5768 15.5461L16 14M6.2 18H12.8C13.9201 18 14.4802 18 14.908 17.782C15.2843 17.5903 15.5903 17.2843 15.782 16.908C16 16.4802 16 15.9201 16 14.8V9.2C16 8.0799 16 7.51984 15.782 7.09202C15.5903 6.71569 15.2843 6.40973 14.908 6.21799C14.4802 6 13.9201 6 12.8 6H6.2C5.0799 6 4.51984 6 4.09202 6.21799C3.71569 6.40973 3.40973 6.71569 3.21799 7.09202C3 7.51984 3 8.07989 3 9.2V14.8C3 15.9201 3 16.4802 3.21799 16.908C3.40973 17.2843 3.71569 17.5903 4.09202 17.782C4.51984 18 5.07989 18 6.2 18Z"
                                        stroke="CurrentColor" stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        @endif

                        @if($ad->badges && in_array('shop' , json_decode($ad->badges, true)))
                            <svg
                                class="absolute right-2 top-3 me-auto dark:text-white rounded-full bg-white p-1 size-6 dark:bg-slate-900/50"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                   stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M3.5 11V14C3.5 17.7712 3.5 19.6569 4.67157 20.8284C5.84315 22 7.72876 22 11.5 22H12.5C16.2712 22 18.1569 22 19.3284 20.8284C20.5 19.6569 20.5 17.7712 20.5 14V11"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M9.4998 2H14.4998L15.1515 8.51737C15.338 10.382 13.8737 12 11.9998 12C10.1259 12 8.6616 10.382 8.84806 8.51737L9.4998 2Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M3.32975 5.35133C3.50783 4.46093 3.59687 4.01573 3.77791 3.65484C4.15938 2.89439 4.84579 2.33168 5.66628 2.10675C6.05567 2 6.50969 2 7.41771 2H9.50002L8.77549 9.24527C8.61911 10.8091 7.30318 12 5.73155 12C3.8011 12 2.35324 10.2339 2.73183 8.34093L3.32975 5.35133Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M20.6703 5.35133C20.4922 4.46093 20.4031 4.01573 20.2221 3.65484C19.8406 2.89439 19.1542 2.33168 18.3337 2.10675C17.9443 2 17.4903 2 16.5823 2H14.5L15.2245 9.24527C15.3809 10.8091 16.6968 12 18.2685 12C20.1989 12 21.6468 10.2339 21.2682 8.34093L20.6703 5.35133Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M9.5 21.5V18.5C9.5 17.5654 9.5 17.0981 9.70096 16.75C9.83261 16.522 10.022 16.3326 10.25 16.201C10.5981 16 11.0654 16 12 16C12.9346 16 13.4019 16 13.75 16.201C13.978 16.3326 14.1674 16.522 14.299 16.75C14.5 17.0981 14.5 17.5654 14.5 18.5V21.5"
                                        stroke="CurrentColor" stroke-width="1.5"
                                        stroke-linecap="round"></path>
                                </g>
                            </svg>
                        @endif

                        <div class="p-3">
                            <div
                                class="bottom-0 right-0 absolute flex flex-row-reverse align-middle items-center justify-center text-neutral-500">

                                @if($ad->badges && in_array('republished' , json_decode($ad->badges, true)))
                                    <span
                                        class="text-xs text-yellow-500 px-2 me-2 py-1 rounded-full bg-slate-100 dark:text-white dark:bg-slate-700 font-medium z-10">
                                                    <svg class="size-4 inline" viewBox="0 0 16 16" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M2 0V16H4V14H12V16H14V0H12V2H4V0H2ZM4 4V7H12V4H4ZM12 12H4V9H12V12Z"
                                                                fill="CurrentColor"></path> </g></svg>
                                                        @lang('ads.boost')
                                                    </span>
                                @endif
                                <span
                                    class="ad-date inline-flex items-center bg-slate-100 text-green-800 text-xs font-medium px-2.5 rounded-full dark:bg-slate-700 dark:text-white text-center align-middle py-1 me-2">
                                                    {{ Verta($ad->published_at)->formatDifference() }}
                                                </span>
                            </div>
                            <h2 style="word-break: break-word"

                                class="text-sm inline-block text-neutral-800 dark:text-white text-sm z-10 md:text-base font-medium">{{ str($ad->title)->words('11') }}</h2>
                            <br>
                            <div class="left-2 bottom-2 absolute">
                            </div>
                        </div>

                        <div class="p-1 flex-shrink-0 ms-auto relative">
                            <img alt="{{$ad->title}}"
                                 class="rounded-lg object-cover object-center size-32 md:size-36 border-2 border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-gray-800"
                                 class=""
                                 src="{{ $ad->thumb ? '/storage/uploads/' . $ad->slug . '/thumb.webp' . '?v=' . $ad->thumb : '/storage/photos/default_image.png' }}"
                                 loading="lazy">
                            @if(($loop->index < $pinned_counts) && $ad->badges && in_array('pinned' , json_decode($ad->badges, true)))
                                <span
                                    class="text-xs text-white px-2 me-2 py-1 rounded-md bg-gray-500 dark:bg-slate-700 font-medium absolute left-0 top-2 opacity-70">
                                                        <svg class="size-4 inline" viewBox="-2 -2 24.00 24.00"
                                                             version="1.1"
                                                             xmlns="http://www.w3.org/2000/svg"
                                                             fill="CurrentColor" transform="rotate(270)"
                                                             stroke="CurrentColor"><g id="SVGRepo_bgCarrier"
                                                                                      stroke-width="0"></g><g
                                                                id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                stroke-linejoin="round"></g><g
                                                                id="SVGRepo_iconCarrier"> <title>stairs [#59]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g
                                                                    id="Page-1" stroke="none" stroke-width="1"
                                                                    fill="none" fill-rule="evenodd"> <g
                                                                        id="Dribbble-Light-Preview"
                                                                        transform="translate(-420.000000, -7919.000000)"
                                                                        fill="CurrentColor"> <g id="icons"
                                                                                                transform="translate(56.000000, 160.000000)"> <path
                                                                                d="M382,7764 C382,7764.552 381.552,7765 381,7765 L378,7765 C376.896,7765 376,7765.895 376,7767 L376,7770 C376,7770.552 375.552,7771 375,7771 L372,7771 C370.896,7771 370,7771.895 370,7773 L370,7776 C370,7776.552 369.552,7777 369,7777 L367,7777 C366.448,7777 366,7776.552 366,7776 L366,7762 C366,7761.448 366.448,7761 367,7761 L381,7761 C381.552,7761 382,7761.448 382,7762 L382,7764 Z M382,7759 L366,7759 C364.896,7759 364,7759.895 364,7761 L364,7777 C364,7778.105 364.896,7779 366,7779 L370,7779 C371.104,7779 372,7778.105 372,7777.002 L372,7773.999 C372,7773.447 372.447,7773 372.999,7773 L376,7773 C377.105,7773 378,7772.105 378,7771 L378,7767.999 C378,7767.447 378.447,7767 378.999,7767 L382,7767 C383.105,7767 384,7766.105 384,7765 L384,7761 C384,7759.895 383.105,7759 382,7759 L382,7759 Z"
                                                                                id="stairs-[#59]"> </path> </g> </g> </g> </g></svg>
                                                        @lang('ui.pin')
                                                    </span>
                            @endif

                            @if($ad->badges && in_array('special' , json_decode($ad->badges, true)))
                                <span
                                    class="text-xs text-white px-2 me-2 py-1 rounded-md bg-rose-500 font-medium absolute right-2 bottom-2 top-24 md:top-28 mt-2">
                                                    <svg class="size-4 inline-block" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                d="M12 3L14.0357 8.16153C14.2236 8.63799 14.3175 8.87622 14.4614 9.0771C14.5889 9.25516 14.7448 9.41106 14.9229 9.53859C15.1238 9.68245 15.362 9.77641 15.8385 9.96432L21 12L15.8385 14.0357C15.362 14.2236 15.1238 14.3175 14.9229 14.4614C14.7448 14.5889 14.5889 14.7448 14.4614 14.9229C14.3175 15.1238 14.2236 15.362 14.0357 15.8385L12 21L9.96432 15.8385C9.77641 15.362 9.68245 15.1238 9.53859 14.9229C9.41106 14.7448 9.25516 14.5889 9.0771 14.4614C8.87622 14.3175 8.63799 14.2236 8.16153 14.0357L3 12L8.16153 9.96432C8.63799 9.77641 8.87622 9.68245 9.0771 9.53859C9.25516 9.41106 9.41106 9.25516 9.53859 9.0771C9.68245 8.87622 9.77641 8.63799 9.96432 8.16153L12 3Z"
                                                                stroke="#fdd408" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path> </g></svg>
                                                    @lang('ads.special')
                                                    </span>

                            @endif

                        </div>

                    </div>

                    <div
                        class="text-neutral-500 dark:text-sky-100 bg-gray-100/50 dark:bg-gray-800/50 p-1 rounded-md mt-1 rounded-bl-xl rounded-br-xl text-sm w-full flex px-2 items-center">
                        <div
                            class="inline me-2">
                            <svg class="w-5 h-5 inline" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                   stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M12 13.4299C13.7231 13.4299 15.12 12.0331 15.12 10.3099C15.12 8.58681 13.7231 7.18994 12 7.18994C10.2769 7.18994 8.88 8.58681 8.88 10.3099C8.88 12.0331 10.2769 13.4299 12 13.4299Z"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                </g>
                            </svg>
                            {{ $ad->city_name ?? '' }}
                        </div>

                        @if($ad->likes_count)
                            <div
                                class="me-auto text-xs px-1 py-1 rounded-full flex-row flex items-center dark:text-neutral-400 text-rose-500 like_btn pr-2">
                                <svg class="inline-block h-4 me-1"
                                     fill="CurrentColor" version="1.1"
                                     baseProfile="tiny" id="Layer_1"
                                     xmlns="http://www.w3.org/2000/svg"
                                     viewBox="-0.5 0.5 42 42" xml:space="preserve"><g
                                        id="SVGRepo_bgCarrier"
                                        stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier"
                                       stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M20.938,10.725C14.51,0.796,1.5,6.205,1.5,17.021c0,8.122,17.836,20.827,19.438,22.479 C22.551,37.848,39.5,25.143,39.5,17.021C39.5,6.287,27.378,0.796,20.938,10.725z"></path>
                                    </g></svg>
                                <span class="inline-block">{{ $ad->likes_count }}</span>
                            </div>
                        @endif

                        @if(!is_null($ad->price))
                            <div
                                class="archive_ad_price inline ms-auto text-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-5 h-5 inline">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                </svg>
                                {{ $ad->numericPrice() }}
                            </div>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    @if($loadMoreBtn)
        <div x-intersect:enter="$wire.loadMore"></div>
    @endif

</div>
