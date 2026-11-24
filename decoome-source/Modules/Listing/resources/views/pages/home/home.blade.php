<div>
    <div class="rounded-2xl md:px-4 lg:px-8 px-2 xl:px-10 mb-6 bg-center bg-cover dark:text-white text-yellow-600">
        <div class="py-2 backdrop-blur-sm rounded-2xl bg-opacity-25">
            <h1 class="font-semibold text-center text-3xl md:text-4xl  mb-4">{{ App\Helpers\Configs::get('site_name') }}</h1>
            <h2 class="text-center text-lg md:text-xl mb-4 ">{{ App\Helpers\Configs::get('site_slogan') }}</h2>
            <div x-data="{ show_categories : true }"
                 class=" font-medium mb-4 xl:max-w-[80%] mx-auto px-2 text-neutral-950">
                <form @submit.prevent
                      class="bg-white rounded-xl p-2 shadow-gray-500 dark:shadow-gray-800 shadow-2xl border-2 border-blue-400 dark:border-blue-800 dark:bg-slate-900 dark:text-white">
                    <div class=" flex flex-col md:flex-row  gap-2 ">
                        <div class="flex-row flex w-full">
                            <svg x-transition:enter="transition ease-out duration-900"
                                 x-transition:enter-start="opacity-0 scale-90"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-900"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-90" x-bind:hidden="show_categories"
                                 class="w-8 md:block me-2 text-blue-500" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="#C1C0C5">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M14 5H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path d="M14 8H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path
                                        d="M21 11.5C21 16.75 16.75 21 11.5 21C6.25 21 2 16.75 2 11.5C2 6.25 6.25 2 11.5 2"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path d="M22 22L20 20" stroke="currentColor" stroke-width="1.5"
                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                            <input id="search_bar" x-on:focus="show_categories = true" wire:keydown.enter="get_ads()"
                                   wire:model.defer="query" type="text" name="q"
                                   class="bg-slate-200 border-gray-100 h-10 w-full py-3 text-center dark:bg-gray-800 border-2 dark:text-white border-none rounded"
                                   placeholder="@lang('dashboard.search_placeholder')">
                        </div>
                        <select name="category" wire:model.defer="current_main_cat" wire:change="get_categories()"
                                x-transition:enter="transition ease-out duration-900"
                                x-transition:enter-start="opacity-0 scale-90"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-900"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-90"
                                class="text-sm focus:border-none hover:border-none rounded h-10 w-full md:w-96 border-1 border-none focus:border-gray-50 border-gray-100 bg-slate-200 dark:bg-gray-800"
                                x-on:focus="show_categories = true" x-show="show_categories">
                            <option value="0">@lang('categories.all_categories')</option>
                            @foreach($main_cats as $main_cat)
                                <option {{ $current_main_cat == $main_cat->id ? 'selected' : '' }} class="h-10 text-sm"
                                        value="{{ $main_cat->id }}">{{ $main_cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        @if($categories != null && $categories != '0' && $current_main_cat != '0')
                            <div class="w-full">
                                <select name="category" wire:model.defer="category"
                                        x-transition:enter="transition ease-out duration-900"
                                        x-transition:enter-start="opacity-0 scale-90"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-900"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-90"
                                        class="text-sm focus:border-none hover:border-none rounded h-10 w-full border-1 border-none focus:border-gray-50 border-gray-100 bg-slate-200 dark:bg-gray-800 mt-2"
                                        x-on:focus="show_categories = true" x-show="show_categories">
                                    <option value="0">@lang('categories.all_categories')</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" class="h-10 text-sm"
                                                value="">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <button x-show="show_categories" wire:click="get_ads()"
                                x-transition:enter="transition ease-out duration-900"
                                x-transition:enter-start="opacity-0 scale-90"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-900"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-90"
                                class="px-3 py-2 mt-2 me-2 ms-auto text-white w-full bg-blue-500 dark:bg-blue-800 text-md rounded-lg">@lang('ui.search')
                            <svg id=get_ads_spinner" wire:loading.class.remove="hidden" wire:target="get_ads()"
                                 viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 class="hds-flight-icon--animation-loading inline h-5 ms-5 animate-spin hidden"
                                 stroke="#ffffff">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <g fill="#e0e0e0" fill-rule="evenodd" clip-rule="evenodd">
                                        <path
                                            d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                                            opacity=".2"></path>
                                        <path
                                            d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                                    </g>
                                </g>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--
    <div class="mb-6" style="box-sizing: border-box;width: 100%;margin-top: 3.2rem;position: relative;">
        <div style="box-sizing: border-box;background-color: initial;position: relative;">
            <div style="box-sizing: border-box;margin-left: auto;margin-right: auto;position: relative;overflow: hidden;list-style: none;padding: 0;z-index: 1;cursor: grab;">
                <div style="list-style: none;cursor: grab;position: relative;width: 100%;height: 100%;z-index: 1;display: flex;transition-property: transform;box-sizing: content-box;transition-duration: 0ms;transform: translate3d(336.25px, 0px, 0px);">
                    @foreach($main_cats as $cat)
                        <button style="width:311.25px;margin-left: 25px;" class="px-4 border-2 mx-2 py-2 border-slate-300 rounded-full block" wire:click="updateCategory({{ $cat->id }})" value="{{ $cat->id }}"
                                type="button">{{ $cat->name }}</button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    --}}

    <div class="grid grid-cols-1  md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-4 md:gap-6">

        @foreach ($ads as $ad)
            <a onclick="saveScrollPosition()" href="{{ route('ad.view', ['ad' => $ad]) }}" wire:navigate>
                <div
                    class="bg-white rounded-2xl shadow hover:shadow-md hover:shadow-gray-400 duration-200 hover:dark:shadow-gray-800 dark:bg-slate-900 dark:text-white py-2 px-2 border-2 border-blue-200 dark:border-blue-800">
                    <div class="flex flex-row  relative ">
                        <div class="p-1 flex-shrink-0">
                            <img alt="{{$ad->title}}"
                                 class="rounded-lg object-cover object-center w-32 h-32 border border-solid dark:bg-gray-700"
                                 src="/storage/@if($ad->images()->first())uploads/{{ $ad->slug . '/thumb.webp' }}@else{{'photos/default_image.png'}}@endif"
                                 loading="lazy">
                        </div>
                        <div class="p-3">
                            @if ($ad->status == 'published')
                                <span
                                    class="inline-flex items-center bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300 text-center align-middle absolute bottom-0 left-0">
                    <span class="w-2 h-2 bg-green-500 rounded-full me-2 text-sm"></span>
                     {{ Verta($ad->published_at)->formatDifference() }}
                </span>
                            @endif
                            <h2 class=" inline-block md:text-base font-medium">{{ str($ad->title)->words('16') }}</h2>
                            <br>
                            <div class="left-2 bottom-2 absolute">

                            </div>
                        </div>
                    </div>
                    <div
                        class="text-blue-800 dark:text-sky-100 bg-slate-200 dark:bg-gray-800 p-1 rounded-md mt-1 rounded-bl-xl rounded-br-xl text-sm w-full flex px-2">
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
                </div>
            </a>
        @endforeach
    </div>

    @if($ads->count() == 0)
        <div class="text-neutral-400 mt-10">
            <p class="text-center text-lg font-semibold">@lang('dashboard.no_results_message')</p>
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



    @if($loadMoreButton)
        @if ($endReached)
            <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2">
                @lang('dashboard.all_ads_loaded_message')</p>
        @else
            <button class="block mt-4 mx-auto rounded-md bg-blue-400 dark:bg-blue-800 text-white py-2 w-48"
                    id="loadmore" wire:click="loadMore" wire:loading.class="hidden">
                @lang('dashboard.load_more_button')
            </button>

        @endif
    @endif

    <script>
        var container = document.querySelector("#loadmore");
        if (!isSafari) {
            // i hate Safari
            container.addEventListener("scroll", function () {
                var scrollTop = window.scrollY;
                var scrollHeight = document.body.scrollHeight;
                if (scrollTop + container.clientHeight >= scrollHeight) {
                    document.querySelector('#loadmore').click();
                }
            });

            window.onscroll = function (ev) {
                if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                    document.querySelector('#loadmore').click();
                    Livewire.emit('loadMore');
                }
            };
        }
    </script>
</div>
