<div class="container mx-auto max-w-6xl rounded-2xl bg-white p-4 dark:bg-slate-900 sm:p-6" id="category_page">
    <script>
        document.querySelector('#side_new')?.classList.add('bg-slate-200', 'dark:bg-gray-800');
        document.querySelector('#side_new')?.classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_new svg')?.classList.remove('text-[#6574b3]');
    </script>

    @php
        $renderCategoryIcon = static function ($category) {
            if (!empty($category->svg)) {
                return str_replace(
                    ['class="block', 'class="opacity-50', 'class="', 'opacity="0.5"', 'stroke="#C0BFC4"', 'stroke="#F84F54"'],
                    ['class="size-6 ', 'class="size-6 ', 'class="size-6 text-blue-600 dark:text-blue-400 ', '', 'stroke="CurrentColor"', 'stroke="CurrentColor"'],
                    $category->svg
                );
            }

            return '<svg class="size-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.5 15.5C5.5 14.5572 5.5 14.0858 5.79289 13.7929C6.08579 13.5 6.55719 13.5 7.5 13.5H8.5C9.44281 13.5 9.91421 13.5 10.2071 13.7929C10.5 14.0858 10.5 14.5572 10.5 15.5V16.5C10.5 17.4428 10.5 17.9142 10.2071 18.2071C9.91421 18.5 9.44281 18.5 8.5 18.5C7.08579 18.5 6.37868 18.5 5.93934 18.0607C5.5 17.6213 5.5 16.9142 5.5 15.5Z" stroke="CurrentColor" stroke-width="1.5"/>
                <path d="M5.5 8.5C5.5 7.08579 5.5 6.37868 5.93934 5.93934C6.37868 5.5 7.08579 5.5 8.5 5.5C9.44281 5.5 9.91421 5.5 10.2071 5.79289C10.5 6.08579 10.5 6.55719 10.5 7.5V8.5C10.5 9.44281 10.5 9.91421 10.2071 10.2071C9.91421 10.5 9.44281 10.5 8.5 10.5H7.5C6.55719 10.5 6.08579 10.5 5.79289 10.2071C5.5 9.91421 5.5 9.44281 5.5 8.5Z" stroke="CurrentColor" stroke-width="1.5"/>
                <path d="M13.5 15.5C13.5 14.5572 13.5 14.0858 13.7929 13.7929C14.0858 13.5 14.5572 13.5 15.5 13.5H16.5C17.4428 13.5 17.9142 13.5 18.2071 13.7929C18.5 14.0858 18.5 14.5572 18.5 15.5C18.5 16.9142 18.5 17.6213 18.0607 18.0607C17.6213 18.5 16.9142 18.5 15.5 18.5C14.5572 18.5 14.0858 18.5 13.7929 18.2071C13.5 17.9142 13.5 17.4428 13.5 16.5V15.5Z" stroke="CurrentColor" stroke-width="1.5"/>
                <path d="M13.5 7.5C13.5 6.55719 13.5 6.08579 13.7929 5.79289C14.0858 5.5 14.5572 5.5 15.5 5.5C16.9142 5.5 17.6213 5.5 18.0607 5.93934C18.5 6.37868 18.5 7.08579 18.5 8.5C18.5 9.44281 18.5 9.91421 18.2071 10.2071C17.9142 10.5 17.4428 10.5 16.5 10.5H15.5C14.5572 10.5 14.0858 10.5 13.7929 10.2071C13.5 9.91421 13.5 9.44281 13.5 8.5V7.5Z" stroke="CurrentColor" stroke-width="1.5"/>
            </svg>';
        };
    @endphp

    <header class="mb-6 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950/40 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div class="flex items-center gap-4">
            <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl border border-blue-100 bg-blue-50 text-blue-600 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-400">
            <svg class="size-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M3 6.5C3 3.87479 3.02811 3 6.5 3C9.97189 3 10 3.87479 10 6.5C10 9.12521 10.0111 10 6.5 10C2.98893 10 3 9.12521 3 6.5Z"
                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path opacity="0.45"
                      d="M14 6.5C14 3.87479 14.0281 3 17.5 3C20.9719 3 21 3.87479 21 6.5C21 9.12521 21.0111 10 17.5 10C13.9889 10 14 9.12521 14 6.5Z"
                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path
                    d="M3 17.5C3 14.8748 3.02811 14 6.5 14C9.97189 14 10 14.8748 10 17.5C10 20.1252 10.0111 21 6.5 21C2.98893 21 3 20.1252 3 17.5Z"
                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path
                    d="M14 17.5C14 14.8748 14.0281 14 17.5 14C20.9719 14 21 14.8748 21 17.5C21 20.1252 21.0111 21 17.5 21C13.9889 21 14 20.1252 14 17.5Z"
                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            </div>
            <div>
                <p class="mb-1 text-xs font-medium text-blue-600 dark:text-blue-400">@text('ads.submit_ad')</p>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white sm:text-2xl">@lang('categories.choose_category')</h1>
            </div>
        </div>
        <div class="hidden shrink-0 items-center gap-2 text-xs text-slate-500 dark:text-slate-400 sm:flex">
            <span class="size-2 rounded-full bg-blue-500"></span>
            <span>@lang('categories.choose_category')</span>
        </div>
    </header>

    <div class="mb-7">
        <label for="keyword" class="sr-only">@lang('categories.search_in_categories')</label>
        <div class="relative">
            <svg class="pointer-events-none absolute start-4 top-1/2 size-5 -translate-y-1/2 text-slate-400 dark:text-slate-500" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
        <input id="keyword" type="text" name="q" wire:model="keyword" wire:keyup.debounce="search()"
               placeholder="@lang('categories.search_in_categories')"
               class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pe-4 ps-12 text-sm text-slate-800 outline-none transition duration-200 placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:hover:border-slate-700">
        </div>
    </div>

    @if(!count($categories_result) && !count($sub_categories_result) && !count($categories) && $keyword)
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-14 text-center dark:border-slate-700 dark:bg-slate-950/30">
            <svg class="mx-auto size-16 text-slate-400 dark:text-slate-500" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M11.5 21H12.5C16.2712 21 18.1569 21 19.3284 19.8284C20.5 18.6569 20.5 16.7713 20.5 13V6.99805C20.3548 7.00008 20.1509 7.00005 20 7.00002H4C3.84905 7.00005 3.6452 7.00008 3.5 6.99805V13C3.5 16.7713 3.5 18.6569 4.67157 19.8284C5.84315 21 7.72876 21 11.5 21ZM9.07612 11.1173C9 11.3011 9 11.5341 9 12C9 12.4659 9 12.6989 9.07612 12.8827C9.17761 13.1277 9.37229 13.3224 9.61732 13.4239C9.80109 13.5 10.0341 13.5 10.5 13.5H13.5C13.9659 13.5 14.1989 13.5 14.3827 13.4239C14.6277 13.3224 14.8224 13.1277 14.9239 12.8827C15 12.6989 15 12.4659 15 12C15 11.5341 15 11.3011 14.9239 11.1173C14.8224 10.8723 14.6277 10.6776 14.3827 10.5761C14.1989 10.5 13.9659 10.5 13.5 10.5H10.5C10.0341 10.5 9.80109 10.5 9.61732 10.5761C9.37229 10.6776 9.17761 10.8723 9.07612 11.1173Z"
                      fill="CurrentColor"/>
                <path opacity="0.45"
                      d="M2 5C2 4.05719 2 3.58579 2.29289 3.29289C2.58579 3 3.05719 3 4 3H20C20.9428 3 21.4142 3 21.7071 3.29289C22 3.58579 22 4.05719 22 5C22 5.94281 22 6.41421 21.7071 6.70711C21.4142 7 20.9428 7 20 7H4C3.05719 7 2.58579 7 2.29289 6.70711C2 6.41421 2 5.94281 2 5Z"
                      fill="CurrentColor"/>
            </svg>
            <p class="mt-4 text-base font-semibold text-slate-800 dark:text-slate-100">@lang('ui.no_result')</p>
        </div>
    @endif

    @if(count($sub_categories_result) || count($categories_result))
        <div class="mb-8 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($sub_categories_result as $category)
                @php
                    $top_category = \Modules\Listing\App\Models\Category::find($category->category_id);
                    $main_category = $top_category
                        ? \Modules\Listing\App\Models\MainCategory::find($top_category->main_category_id)
                        : null;
                @endphp
                @if($main_category && $top_category)
                    <a class="group block rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-[0_8px_20px_rgba(15,23,42,0.06)] focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-700 dark:hover:shadow-none"
                       href="{{ route('ad.submit') }}?cat={{ $main_category->id }}&category={{ $top_category->id }}&subCategory={{ $category->id }}"
                       wire:navigate.hover rel="nofollow">
                        <div class="flex h-full items-start gap-3">
                            <div
                                class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-blue-600 transition group-hover:border-blue-200 group-hover:bg-blue-50 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-400 dark:group-hover:border-blue-900/60 dark:group-hover:bg-blue-950/30">
                                {!! $renderCategoryIcon($category) !!}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-sm font-semibold leading-6 text-slate-900 dark:text-white">{{ $category->name }}</h2>
                                <div
                                    class="mt-2 inline-flex max-w-full items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <span class="truncate">{{ $main_category->name }} / {{ $top_category->name }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach

            @foreach($categories_result as $category)
                @php
                    $main_category = \Modules\Listing\App\Models\MainCategory::find($category->main_category_id);
                @endphp
                @if($main_category)
                    <a class="group block rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-[0_8px_20px_rgba(15,23,42,0.06)] focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-700 dark:hover:shadow-none"
                       href="{{ route('ad.submit') }}?cat={{ $main_category->id }}&category={{ $category->id }}"
                       wire:navigate.hover rel="nofollow">
                        <div class="flex h-full items-start gap-3">
                            <div
                                class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-blue-600 transition group-hover:border-blue-200 group-hover:bg-blue-50 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-400 dark:group-hover:border-blue-900/60 dark:group-hover:bg-blue-950/30">
                                {!! $renderCategoryIcon($category) !!}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-sm font-semibold leading-6 text-slate-900 dark:text-white">{{ $category->name }}</h2>
                                <div
                                    class="mt-2 inline-flex max-w-full items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <span class="truncate">{{ $main_category->name }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($categories as $category)
            @if(!auth()->check() || !$category->allowed_users || $category->allowed_users == '[]' || str_contains($category->allowed_users, auth()->user()->phone))
                <a href="{{ route('ad.submit') }}?cat={{ $category->id }}" wire:navigate.hover rel="nofollow"
                   class="group block rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-[0_8px_20px_rgba(15,23,42,0.06)] focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-700 dark:hover:shadow-none">
                    <div class="flex h-full items-center gap-3">
                        <div
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-blue-600 transition group-hover:border-blue-200 group-hover:bg-blue-50 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-400 dark:group-hover:border-blue-900/60 dark:group-hover:bg-blue-950/30">
                            {!! $renderCategoryIcon($category) !!}
                        </div>
                        <h2 class="min-w-0 flex-1 text-sm font-semibold leading-6 text-slate-900 dark:text-white">{{ $category->name }}</h2>
                    </div>
                </a>
            @endif
        @endforeach
    </div>
</div>
