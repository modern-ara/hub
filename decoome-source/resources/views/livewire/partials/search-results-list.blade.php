<div class="{{ $searchResultListWrapperClass ?? 'mx-auto container' }}">
    <a href="{{ $route }}" wire:loading.class="hidden" wire:navigate
       @click="show_search= false , show_searchBar= false">
        <div class="mb-2 flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700/60">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-700/70 dark:text-slate-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                    <path d="M15.7955 15.8111L21 21M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
            <span class="min-w-0 flex-1 truncate">@lang('ads.all_ads_of') {{ $keyword }}</span>
        </div>
    </a>

    <div class="grid grid-cols-1 gap-2 dark:text-neutral-200">
        @foreach($Main_categories_search_result as $mainCategory)
            <a href="{{ route('showMainCategoryCountry', ['MainCategory' => $mainCategory]) }}"
               wire:navigate.hover rel="nofollow"
               @click="show_search= false , show_searchBar= false">
                <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700/60">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-700/70 dark:text-slate-300">
                        @if($mainCategory->svg)
                            {!! str_replace('block', 'h-4 w-4', $mainCategory->svg) !!}
                        @else
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                <path opacity="0.34" d="M5 10H7C9 10 10 9 10 7V5C10 3 9 2 7 2H5C3 2 2 3 2 5V7C2 9 3 10 5 10Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M17 10H19C21 10 22 9 22 7V5C22 3 21 2 19 2H17C15 2 14 3 14 5V7C14 9 15 10 17 10Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path opacity="0.34" d="M17 22H19C21 22 22 21 22 19V17C22 15 21 14 19 14H17C15 14 14 15 14 17V19C14 21 15 22 17 22Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5 22H7C9 22 10 21 10 19V17C10 15 9 14 7 14H5C3 14 2 15 2 17V19C2 21 3 22 5 22Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        @endif
                    </span>
                    <span class="min-w-0 flex-1 truncate">{{ $mainCategory->name }}</span>
                </div>
            </a>
        @endforeach

        @foreach($Sub_Categories_search_result as $category)
            @php
                $top_category = \Modules\Listing\App\Models\Category::find($category->category_id);
                try {
                    $main_category = \Modules\Listing\App\Models\MainCategory::find($top_category->main_category_id);
                } catch (\Exception $exception) {
                    $main_category = null;
                }
            @endphp
            @if($main_category && $top_category)
                <a href="{{route('showMainCategoryCountry' , ['MainCategory' => $main_category , 'Category' => $top_category , 'SubCategory'=> $category])}}"
                   wire:navigate.hover rel="nofollow"
                   @click="show_search= false , show_searchBar= false">
                    <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700/60">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-700/70 dark:text-slate-300">
                            @if($category->svg)
                                {!! str_replace('block', 'h-4 w-4', $category->svg) !!}
                            @else
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                    <path opacity="0.34" d="M5 10H7C9 10 10 9 10 7V5C10 3 9 2 7 2H5C3 2 2 3 2 5V7C2 9 3 10 5 10Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M17 10H19C21 10 22 9 22 7V5C22 3 21 2 19 2H17C15 2 14 3 14 5V7C14 9 15 10 17 10Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path opacity="0.34" d="M17 22H19C21 22 22 21 22 19V17C22 15 21 14 19 14H17C15 14 14 15 14 17V19C14 21 15 22 17 22Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M5 22H7C9 22 10 21 10 19V17C10 15 9 14 7 14H5C3 14 2 15 2 17V19C2 21 3 22 5 22Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate">{{ $category->name }}</div>
                            <div class="mt-0.5 truncate text-xs text-slate-400 dark:text-slate-500">
                                {{ $main_category->name }} / {{ $top_category->name }}
                            </div>
                        </div>
                    </div>
                </a>
            @endif
        @endforeach

        @foreach($Categories_search_result as $category)
            @php
                $main_category = \Modules\Listing\App\Models\MainCategory::find($category->main_category_id);
            @endphp
            @if($main_category)
                <a href="{{route('showMainCategoryCountry' , ['MainCategory' => $main_category , 'Category' => $category])}}"
                   wire:navigate.hover rel="nofollow"
                   @click="show_search= false , show_searchBar= false">
                    <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700/60">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-700/70 dark:text-slate-300">
                            @if($category->svg)
                                {!! str_replace('block', 'h-4 w-4', $category->svg) !!}
                            @else
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                    <path opacity="0.34" d="M5 10H7C9 10 10 9 10 7V5C10 3 9 2 7 2H5C3 2 2 3 2 5V7C2 9 3 10 5 10Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M17 10H19C21 10 22 9 22 7V5C22 3 21 2 19 2H17C15 2 14 3 14 5V7C14 9 15 10 17 10Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path opacity="0.34" d="M17 22H19C21 22 22 21 22 19V17C22 15 21 14 19 14H17C15 14 14 15 14 17V19C14 21 15 22 17 22Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M5 22H7C9 22 10 21 10 19V17C10 15 9 14 7 14H5C3 14 2 15 2 17V19C2 21 3 22 5 22Z" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate">{{ $category->name }}</div>
                            <div class="mt-0.5 truncate text-xs text-slate-400 dark:text-slate-500">{{ $main_category->name }}</div>
                        </div>
                    </div>
                </a>
            @endif
        @endforeach

        @foreach($Ads_search_result as $ad)
            <a href="{{ route('ad.view', ['ad' => $ad]) }}"
               wire:navigate.hover rel="nofollow"
               @click="show_search= false , show_searchBar= false">
                <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700/60">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-700/70 dark:text-slate-300">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                            <path d="M15.7955 15.8111L21 21M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1 truncate">{{ \Illuminate\Support\Str::limit($ad->title, 70) }}</span>
                </div>
            </a>
        @endforeach
    </div>
</div>
