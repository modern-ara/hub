<div>
    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
    @endphp
    <div
        class="min-h-screen">
        <div class="container mx-auto">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="mb-2 text-3xl font-bold text-gray-900 dark:text-white">@lang('ads.manage_ads')</h1>
                <p class="text-gray-600 dark:text-gray-400">مدیریت و بررسی آگهی‌های خود</p>
            </div>

            <div class="mb-6">
                <label for="ad-manage-search" class="sr-only">جستجو در عنوان، نام، شماره موبایل یا کد ملی</label>
                <div class="relative group">
                    <input id="ad-manage-search"
                           type="search"
                           wire:model.live.debounce.400ms="search"
                           placeholder="مثلاً عنوان آگهی یا شماره موبایل"
                           autocomplete="off"
                           class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3.5 pl-11 text-sm text-gray-900 shadow-sm outline-none transition duration-200 placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500">
                    <svg
                        class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-blue-500 dark:text-slate-500"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>
                    </svg>
                    @if($search)
                        <button type="button"
                                wire:click="$set('search', '')"
                                aria-label="پاک کردن جستجو"
                                class="absolute right-3 top-1/2 flex size-7 -translate-y-1/2 items-center justify-center rounded-full text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-slate-500 dark:hover:bg-slate-700 dark:hover:text-slate-200">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 aria-hidden="true">
                                <path d="m6 6 12 12M18 6 6 18"></path>
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            @if(!trim((string) $search))
                <div x-data="{ activeTab: @entangle('default_tab') }"
                     role="tablist"
                     class="relative flex w-full gap-1.5 p-1 mb-6 text-xs bg-white/80 backdrop-blur-md shadow-lg rounded-xl border border-gray-200/50 dark:bg-gray-900/80 dark:border-slate-700/50 md:gap-2 md:mb-8 md:rounded-2xl md:text-base md:p-1.5">
                    <button type="button"
                            @click="$wire.show_awaiting()"
                            role="tab"
                            :class="activeTab === 'awaiting'
                            ? 'bg-blue-600 text-white shadow-md'
                            : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-900'"
                            class="relative flex flex-1 flex-col items-center justify-center gap-1 px-3 py-2.5 font-medium transition-all duration-300 cursor-pointer rounded-lg md:flex-row md:gap-2 md:px-6 md:py-3.5 md:font-semibold md:rounded-xl">
                        <svg class="size-4 md:size-5" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.5"
                                      d="M3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355Z"
                                      fill="CurrentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V11.6893L15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2626 15.3232 13.9697 15.0303L11.4697 12.5303C11.329 12.3897 11.25 12.1989 11.25 12V8C11.25 7.58579 11.5858 7.25 12 7.25Z"
                                      fill="CurrentColor"></path>
                            </g>
                        </svg>
                        <span
                            class="text-[10px] leading-tight md:text-base md:leading-normal">@lang('ads.awaiting')</span>
                        @if($default_tab == 'awaiting' && $ads_count > 0)
                            <span
                                :class="activeTab === 'awaiting'
                                ? 'bg-white/30 text-white'
                                : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'"
                                class="absolute -top-1 -right-1 flex items-center justify-center min-w-[16px] h-4 px-1 text-[9px] font-bold backdrop-blur-sm rounded-full md:relative md:top-0 md:right-0 md:min-w-[22px] md:h-5.5 md:px-2 md:text-xs">{{ $ads_count }}</span>
                        @endif
                    </button>
                    <button type="button"
                            @click="$wire.show_confirmed()"
                            role="tab"
                            :class="activeTab === 'published'
                            ? 'bg-blue-600 text-white shadow-md'
                            : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-900'"
                            class="relative flex flex-1 flex-col items-center justify-center gap-1 px-3 py-2.5 font-medium transition-all duration-300 cursor-pointer rounded-lg md:flex-row md:gap-2 md:px-6 md:py-3.5 md:font-semibold md:rounded-xl">
                        <svg class="size-4 md:size-5" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.4"
                                      d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2Z"
                                      fill="CurrentColor"></path>
                                <path
                                    d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                                    fill="CurrentColor"></path>
                            </g>
                        </svg>
                        <span
                            class="text-[10px] leading-tight md:text-base md:leading-normal">@lang('ads.published')</span>
                        @if($default_tab == 'published' && $ads_count > 0)
                            <span
                                :class="activeTab === 'published'
                                ? 'bg-white/30 text-white'
                                : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'"
                                class="absolute -top-1 -right-1 flex items-center justify-center min-w-[16px] h-4 px-1 text-[9px] font-bold backdrop-blur-sm rounded-full md:relative md:top-0 md:right-0 md:min-w-[22px] md:h-5.5 md:px-2 md:text-xs">{{ $ads_count }}</span>
                        @endif
                    </button>
                    <button type="button"
                            @click="$wire.show_rejected()"
                            role="tab"
                            :class="activeTab === 'rejected'
                            ? 'bg-blue-600 text-white shadow-md'
                            : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-900'"
                            class="relative flex flex-1 flex-col items-center justify-center gap-1 px-3 py-2.5 font-medium transition-all duration-300 cursor-pointer rounded-lg md:flex-row md:gap-2 md:px-6 md:py-3.5 md:font-semibold md:rounded-xl">
                        <svg class="size-4 md:size-5" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.5"
                                      d="M12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2Z"
                                      fill="CurrentColor"></path>
                                <path
                                    d="M12 6.25C12.4142 6.25 12.75 6.58579 12.75 7V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V7C11.25 6.58579 11.5858 6.25 12 6.25Z"
                                    fill="CurrentColor"></path>
                                <path
                                    d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"
                                    fill="CurrentColor"></path>
                            </g>
                        </svg>
                        <span
                            class="text-[10px] leading-tight md:text-base md:leading-normal">@lang('ads.rejected')</span>
                        @if($default_tab == 'rejected' && $ads_count > 0)
                            <span
                                :class="activeTab === 'rejected'
                                ? 'bg-white/30 text-white'
                                : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'"
                                class="absolute -top-1 -right-1 flex items-center justify-center min-w-[16px] h-4 px-1 text-[9px] font-bold backdrop-blur-sm rounded-full md:relative md:top-0 md:right-0 md:min-w-[22px] md:h-5.5 md:px-2 md:text-xs">{{ $ads_count }}</span>
                        @endif
                    </button>
                </div>
            @endif

            <div class="relative">
                <div class="absolute right-0 z-50 w-full top-8" wire:loading>
                    <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                         class="w-20 h-20 mx-auto mt-32 hds-flight-icon--animation-loading animate-spin text-neutral-500">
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

            @if($default_tab == 'awaiting' && !trim((string) $search))
                <!-- AI Review Section -->
                @if(\App\Helpers\Configs::get('use_ai' , 0))
                    <div
                        class="relative mb-6 overflow-hidden border shadow-lg bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-indigo-900/20 dark:via-purple-900/20 dark:to-pink-900/20 border-indigo-200/50 dark:border-indigo-800/50 rounded-2xl">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-indigo-500/5 via-purple-500/5 to-pink-500/5"></div>
                        <div class="relative p-6 md:p-8">
                            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="flex items-center justify-center w-12 h-12 shadow-lg bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl">
                                            <svg class="text-white size-6" viewBox="0 0 16 16"
                                                 xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828l.645-1.937zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.734 1.734 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.734 1.734 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.734 1.734 0 0 0 3.407 2.31l.387-1.162zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L10.863.1z"></path>
                                                </g>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">بررسی هوشمند با
                                                AI</h3>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">استفاده از هوش مصنوعی
                                                برای
                                                بررسی
                                                خودکار آگهی‌ها</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button"
                                            wire:click="verify_with_ai" wire:confirm="@lang('ui.are_you_sure')"
                                            class="group relative flex items-center justify-center gap-2.5 px-8 py-4 overflow-hidden font-bold text-white transition-all duration-300 shadow-xl rounded-xl bg-indigo-600 hover:bg-indigo-700 hover:shadow-2xl hover:scale-[1.05] active:scale-95">
                            <span class="relative z-10 flex items-center gap-2.5">
                                <svg class="transition-transform duration-300 size-6 group-hover:rotate-12"
                                     viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828l.645-1.937zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.734 1.734 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.734 1.734 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.734 1.734 0 0 0 3.407 2.31l.387-1.162zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L10.863.1z"></path>
                                    </g>
                                </svg>
                                @lang('ui.ai_review')
                            </span>
                                        <span
                                            class="absolute inset-0 z-0 transition-opacity duration-500 opacity-0 bg-white/30 group-hover:opacity-100"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col gap-3 mb-8 md:flex-row">
                    <button type="button"
                            wire:click="bulkPublish" wire:confirm="@lang('ui.are_you_sure')"
                            class="group flex items-center justify-center gap-2.5 px-6 py-3.5 font-semibold text-white transition-all duration-300 shadow-lg bg-green-600 hover:bg-green-700 rounded-xl hover:shadow-xl hover:scale-[1.02] active:scale-98">
                        <svg class="transition-transform duration-300 size-5 group-hover:rotate-12" viewBox="0 0 16 16"
                             xmlns="http://www.w3.org/2000/svg" version="1.1"
                             fill="none"
                             stroke="CurrentColor"
                             stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="m1.75 9.75 2.5 2.5m3.5-4 2.5-2.5m-4.5 4 2.5 2.5 6-6.5"></path>
                            </g>
                        </svg>
                        @lang('ui.confirm_all_awaiting_ads')
                    </button>

                    <button type="button"
                            wire:click="bulkReject" wire:confirm="@lang('ui.are_you_sure')"
                            class="group flex items-center justify-center gap-2.5 px-6 py-3.5 font-semibold text-white transition-all duration-300 shadow-lg bg-rose-600 hover:bg-rose-700 rounded-xl hover:shadow-xl hover:scale-[1.02] active:scale-98">
                        <svg class="transition-transform duration-300 size-5 group-hover:rotate-12" viewBox="0 0 24 24"
                             fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M6 12C6 12.5523 6.44772 13 7 13L17 13C17.5523 13 18 12.5523 18 12C18 11.4477 17.5523 11 17 11H7C6.44772 11 6 11.4477 6 12Z"
                                    fill="CurrentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M12 23C18.0751 23 23 18.0751 23 12C23 5.92487 18.0751 1 12 1C5.92487 1 1 5.92487 1 12C1 18.0751 5.92487 23 12 23ZM12 20.9932C7.03321 20.9932 3.00683 16.9668 3.00683 12C3.00683 7.03321 7.03321 3.00683 12 3.00683C16.9668 3.00683 20.9932 7.03321 20.9932 12C20.9932 16.9668 16.9668 20.9932 12 20.9932Z"
                                      fill="CurrentColor"></path>
                            </g>
                        </svg>
                        @lang('ui.reject_all')
                    </button>
                </div>
            @endif

            <div class="space-y-3" wire:loading.class="blur-sm">
                @foreach ($ads as $ad)
                    <div
                        class="relative overflow-hidden transition-all duration-300 bg-white/80 backdrop-blur-sm border border-slate-800/20 shadow-md group rounded-2xl hover:shadow-xl hover:border-blue-400/60 hover:-translate-y-0.5 dark:bg-gray-900/80 dark:border-slate-700/60 dark:hover:border-blue-500/60">
                        <div class="flex flex-col md:flex-row">
                            <!-- Main Image -->
                            <div class="flex-shrink-0 p-4">
                                @if($ad->thumb || (in_array($ad->status, ['awaiting', 'payment_review'], true) && count($ad->images)))
                                    @if(in_array($ad->status, ['awaiting', 'payment_review'], true) && count($ad->images))
                                        <a href="{{ $base_url . '/storage/' . $ad->images->first()->path }}"
                                           class="relative block w-full h-40 overflow-hidden bg-gray-100 rounded-lg md:w-40 dark:bg-gray-900"
                                           data-gall="gallery-{{ $ad->id }}"
                                           target="_blank">
                                            <img
                                                class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110"
                                                src="{{ $base_url . '/storage/' . $ad->images->first()->path }}"
                                                alt="{{ $ad->title }}"
                                                loading="lazy">
                                            @if(count($ad->images) > 1)
                                                <div
                                                    class="absolute flex items-center justify-center w-8 h-8 text-xs font-semibold text-white rounded-full bottom-2 right-2 bg-black/50 backdrop-blur-sm">
                                                    +{{ count($ad->images) - 1 }}
                                                </div>
                                            @endif
                                        </a>
                                    @elseif($ad->thumb)
                                        <a href="/storage/uploads/{{ $ad->slug . '/thumb.webp' }}"
                                           class="relative block w-full h-40 overflow-hidden bg-gray-100 rounded-lg md:w-40 dark:bg-gray-900"
                                           data-gall="gallery-{{ $ad->id }}"
                                           target="_blank">
                                            <img alt="{{$ad->title}}"
                                                 class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110"
                                                 src="{{ $base_url }}/storage/uploads/{{ $ad->slug . '/thumb.webp' }}"
                                                 loading="lazy">
                                            @if($ad->status == 'published')
                                                <div class="absolute top-2 right-2">
                                            <span
                                                class="inline-flex items-center px-2 py-1 text-xs font-semibold text-white bg-green-500 rounded-full shadow-md">
                                                <svg class="size-3 me-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                          clip-rule="evenodd"></path>
                                                </svg>
                                                @lang('ads.published')
                                            </span>
                                                </div>
                                            @endif
                                        </a>
                                    @endif
                                @else
                                    <div
                                        class="relative w-full h-40 overflow-hidden bg-gray-100 rounded-lg md:w-40 dark:bg-gray-800">
                                        <img alt="{{$ad->title}}"
                                             class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110"
                                             src="/storage/photos/default_image.png"
                                             loading="lazy">
                                        @if($ad->status == 'published')
                                            <div class="absolute top-2 right-2">
                                        <span
                                            class="inline-flex items-center px-2 py-1 text-xs font-semibold text-white bg-green-500 rounded-full shadow-md">
                                            <svg class="size-3 me-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                            @lang('ads.published')
                                        </span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- Main Content -->
                            <div class="flex flex-col flex-1 p-4 md:p-6">
                                <div class="flex-1">
                                    <div class="flex items-start justify-between gap-4 mb-3">
                                        <a id="{{ $ad->id }}" href="{{ route('ad.edit', ['ad' => $ad]) }}" wire:navigate
                                           class="flex-1 min-w-0">
                                            <h2 style="word-break: break-word"
                                                class="mb-2 text-lg font-semibold text-gray-900 transition-colors dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                                {{ $ad->title }}
                                            </h2>
                                        </a>
                                        <div class="flex flex-shrink-0 flex-wrap justify-end gap-2">
                                            @if($ad->is_draft())
                                                <span
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold text-rose-700 bg-rose-100 rounded-full animate-pulse dark:bg-rose-900/30 dark:text-rose-300">
                                                    پیش‌نویس
                                                </span>
                                            @endif
                                            @if($ad->status == 'awaiting')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full dark:bg-blue-900/30 dark:text-blue-300">
                                            @lang('ads.awaiting')
                                        </span>
                                            @elseif($ad->status == 'payment_review')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full dark:bg-amber-900/30 dark:text-amber-300">
                                            در انتظار تایید رسید
                                        </span>
                                            @elseif($ad->status == 'rejected')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full text-rose-700 bg-rose-100 dark:bg-rose-900/30 dark:text-rose-300">
                                            @lang('ads.rejected')
                                        </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- User Information Card -->
                                    <div
                                        class="p-3 mb-3 text-sm border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">
                                        <div class="flex items-center justify-between gap-4">
                                            <div class="flex items-center flex-1 gap-3">
                                                <div class="flex-shrink-0">
                                                    <div
                                                        class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full dark:bg-blue-900/30">
                                                        <svg class="text-blue-600 size-5 dark:text-blue-400" fill="none"
                                                             stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-2 mb-1">
                                                    <span class="font-semibold text-gray-900 dark:text-white">
                                                        {{ $ad->user->name ?? 'نامشخص' }}
                                                    </span>
                                                        @if($ad->user)
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                            ({{ $ad->user->published_ads_count ?? \Modules\Listing\App\Models\Ad::where('user_id', $ad->user_id)->where('status', 'published')->count() }} آگهی فعال)
                                                        </span>
                                                        @endif
                                                    </div>
                                                    @if($ad->user && $ad->user->phone)
                                                        <div
                                                            class="flex items-center gap-1.5 text-gray-600 dark:text-gray-400">
                                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                                 viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                      stroke-width="2"
                                                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                            </svg>
                                                            <span>{{ $ad->user->phone }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($ad->user)
                                                <div class="flex-shrink-0">
                                                    <a href="{{ route('users.edit', ['user' => $ad->user->id]) }}"
                                                       class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-700 transition-colors bg-blue-100 rounded-lg hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                                                       wire:navigate>
                                                        <svg class="size-4" fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                        ویرایش کاربر
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if(in_array($ad->status, ['awaiting', 'payment_review'], true) && $ad->description)
                                        <div style="word-break: break-word"
                                             class="mb-3 text-sm text-gray-600 line-clamp-2 dark:text-gray-400">
                                            {{ $ad->description }}
                                        </div>
                                    @endif

                                    @if($ad->reject_reason && ($ad->status == 'rejected'))
                                        <div
                                            class="p-3 mb-3 text-sm border rounded-lg bg-rose-50 border-rose-200 text-rose-800 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-200">
                                            <div class="flex items-start gap-2">
                                                <svg class="flex-shrink-0 mt-0.5 size-4" fill="currentColor"
                                                     viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                          clip-rule="evenodd"></path>
                                                </svg>
                                                <div>
                                                    <strong
                                                        class="font-semibold">@lang('adManagement.rejection_reason_label')
                                                        :</strong>
                                                    <span class="ml-1">{{ $ad->reject_reason ?? '' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Ad Details -->
                                    <div
                                        class="flex flex-wrap items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none"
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
                                            <span class="font-medium">{{ $ad->city_name }}</span>
                                        </div>
                                        @if($ad->price)
                                            <div class="flex items-center gap-1.5">
                                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                                </svg>
                                                <span
                                                    class="font-bold text-gray-900 dark:text-white">{{ $ad->numericPrice() }}</span>
                                            </div>
                                        @endif
                                        @if ($ad->status == 'published')
                                            <div class="flex items-center gap-1.5">
                                                <svg class="size-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                          clip-rule="evenodd"></path>
                                                </svg>
                                                <span>{{ Verta($ad->updated_at)->formatDifference() }}</span>
                                            </div>
                                        @endif
                                        @if(in_array($ad->status, ['awaiting', 'payment_review'], true) && count($ad->images) > 0)
                                            <div class="flex items-center gap-1.5">
                                                <svg class="size-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <span>{{ count($ad->images) }} تصویر</span>
                                            </div>
                                        @endif
                                        @if($vipads_module_enabled)
                                            <div class="flex items-center gap-1.5">
                                                <svg class="text-yellow-500 size-4" viewBox="0 0 20 20"
                                                     fill="currentColor">
                                                    <path
                                                        d="M9.049 2.927C9.349 2.005 10.651 2.005 10.951 2.927L12.07 6.364a1 1 0 00.95.69h3.613c.969 0 1.371 1.24.588 1.81l-2.923 2.124a1 1 0 00-.364 1.118l1.118 3.438c.3.922-.755 1.688-1.54 1.118l-2.923-2.124a1 1 0 00-1.176 0l-2.923 2.124c-.784.57-1.838-.196-1.539-1.118l1.117-3.438a1 1 0 00-.363-1.118L2.78 8.864c-.783-.57-.38-1.81.588-1.81h3.614a1 1 0 00.95-.69l1.117-3.437z"/>
                                                </svg>
                                                <span>سطح آگهی: {{ (int) $ad->tier }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Images Row -->
                                @if($ad->thumb || count($ad->images) > 0)
                                    <div class="pt-4 mt-4 border-t border-gray-200 dark:border-slate-700">
                                        <div class="flex flex-wrap items-center gap-2 pb-2 overflow-x-auto">
                                            @if(count($ad->images) > 0)
                                                @foreach($ad->images as $image)
                                                    <a href="{{ $base_url . '/storage/' . $image->path }}"
                                                       class="relative flex-shrink-0 w-16 h-16 overflow-hidden bg-gray-100 rounded-lg dark:bg-gray-900 group/image"
                                                       data-gall="gallery-{{ $ad->id }}"
                                                       target="_blank">
                                                        <img
                                                            class="object-cover w-full h-full transition-transform duration-300 cursor-pointer group-hover/image:scale-110"
                                                            src="{{ $base_url . '/storage/' . $image->path }}"
                                                            alt="{{ $ad->title }}"
                                                            loading="lazy">
                                                    </a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                @if(in_array($ad->status, ['awaiting', 'payment_review'], true) && $ad->submit_price && $ad->payment_status !== 'paid')
                                    <div class="pt-4 mt-4 border-t border-gray-200 dark:border-slate-700">
                                        <div
                                            class="p-3 border rounded-xl border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-900/20">
                                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                                <span class="text-xs font-semibold text-amber-700 dark:text-amber-300">رسید پرداخت آگهی</span>
                                                @if($ad->latestTopUpRequest)
                                                    @if($ad->latestTopUpRequest->status === 'pending')
                                                        <span
                                                            class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">در انتظار تایید</span>
                                                    @elseif($ad->latestTopUpRequest->status === 'accepted')
                                                        <span
                                                            class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">تایید شده</span>
                                                    @else
                                                        <span
                                                            class="px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">رد شده</span>
                                                    @endif
                                                @endif
                                            </div>

                                            @if($ad->latestTopUpRequest)
                                                @php
                                                    $receiptUrl = $ad->latestTopUpRequest->receipt_path
                                                        ? url(\Illuminate\Support\Facades\Storage::url($ad->latestTopUpRequest->receipt_path))
                                                        : null;
                                                    $isPdfReceipt = $ad->latestTopUpRequest->receipt_path
                                                        && strtolower(pathinfo($ad->latestTopUpRequest->receipt_path, PATHINFO_EXTENSION)) === 'pdf';
                                                @endphp
                                                <div
                                                    class="flex flex-wrap items-center gap-2 text-xs text-amber-700 dark:text-amber-300">
                                                    <span>مبلغ ثبت‌شده: {{ number_format($ad->latestTopUpRequest->amount) }} {{ \App\Helpers\Configs::getCurrency() }}</span>
                                                    @if(!$ad->latestTopUpRequest->receipt_path)
                                                        <span class="text-rose-600 dark:text-rose-300">فایل رسید در دسترس نیست.</span>
                                                    @elseif($isPdfReceipt)
                                                        <a href="{{ $receiptUrl }}" target="_blank"
                                                           class="inline-flex items-center px-2 py-1 text-xs text-blue-600 bg-blue-500/10 rounded-md dark:text-blue-300">
                                                            مشاهده PDF
                                                        </a>
                                                    @else
                                                        <div x-data="{ open: false }" class="flex items-center gap-3">
                                                            <img src="{{ $receiptUrl }}"
                                                                 alt="receipt preview"
                                                                 class="object-cover w-16 h-16 border rounded-md cursor-pointer border-amber-300/70 dark:border-amber-700/70"
                                                                 @click="open = true">
                                                            <button type="button"
                                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 transition rounded-md bg-blue-500/10 dark:text-blue-300 hover:bg-blue-500/20"
                                                                    @click="open = true">
                                                                @lang('forms.view_media')
                                                            </button>

                                                            <template x-teleport="body">
                                                                <div x-show="open"
                                                                     x-transition
                                                                     @keydown.escape.window="open = false"
                                                                     @click.self="open = false"
                                                                     style="display: none;"
                                                                     class="fixed inset-0 z-[9999] flex items-center justify-center w-screen h-screen bg-black/75 backdrop-blur-sm">
                                                                    <div
                                                                        class="relative w-screen h-screen p-4 bg-white dark:bg-slate-900">
                                                                        <div
                                                                            class="flex items-center justify-between mb-4">
                                                                            <div class="flex flex-col gap-1">
                                                                                <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                                                                    @lang('wallet.payment_receipt')
                                                                                </h2>
                                                                                <span
                                                                                    class="text-xs text-slate-500 dark:text-slate-400">
                                                                                    مبلغ ثبت‌شده: {{ number_format($ad->latestTopUpRequest->amount) }} {{ \App\Helpers\Configs::getCurrency() }}
                                                                                </span>
                                                                            </div>
                                                                            <button type="button"
                                                                                    class="px-3 py-1 text-xs font-medium rounded-md text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800"
                                                                                    @click="open = false">
                                                                                @lang('ui.close')
                                                                            </button>
                                                                        </div>
                                                                        <img src="{{ $receiptUrl }}"
                                                                             alt="receipt full preview"
                                                                             class="w-full max-h-[70vh] object-contain rounded-md border border-slate-200 dark:border-slate-700">
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <p class="text-xs text-rose-600 dark:text-rose-300">
                                                    هنوز رسید پرداخت برای این آگهی ثبت نشده است.
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <!-- Confirm/Reject Buttons (Only for awaiting ads) -->
                                @if(in_array($ad->status, ['awaiting', 'payment_review'], true))
                                    <div
                                        class="flex flex-wrap items-center gap-2 pt-4 mt-4 border-t border-gray-200 dark:border-slate-700">
                                        <button type="button"
                                                wire:click="confirmSingle({{$ad->id}})"
                                                wire:confirm="@lang('ui.are_you_sure')"
                                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-all duration-200 bg-green-600 border border-green-600 rounded-lg hover:bg-green-700 dark:bg-green-700 dark:border-green-700 dark:hover:bg-green-800">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            @lang('ui.confirm')
                                        </button>
                                        <button type="button"
                                                wire:click="openRejectModal({{$ad->id}})"
                                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-all duration-200 bg-rose-600 border border-red-600 rounded-lg hover:bg-rose-700 dark:bg-rose-700 dark:border-red-700 dark:hover:bg-rose-800">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            @lang('ui.reject')
                                        </button>
                                        @if($ad->latestTopUpRequest && in_array($ad->latestTopUpRequest->status, ['pending', 'accepted']))
                                            <button type="button"
                                                    wire:click="openRejectModal({{$ad->id}}, true)"
                                                    class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-all duration-200 bg-amber-600 border border-amber-600 rounded-lg hover:bg-amber-700 dark:bg-amber-700 dark:border-amber-700 dark:hover:bg-amber-800">
                                                <svg class="size-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"></path>
                                                </svg>
                                                رد آگهی + رد رسید فیک
                                            </button>
                                        @endif
                                    </div>
                                @endif

                                <!-- Action Buttons -->
                                <div
                                    class="flex flex-wrap items-center gap-2 pt-4 mt-4 border-t border-gray-200 dark:border-slate-700">
                                    <a href="{{ route('ad.edit', ['ad' => $ad]) }}"
                                       class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 dark:bg-gray-900 dark:border-slate-600 dark:text-gray-300 dark:hover:bg-slate-600"
                                       wire:navigate>
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        ویرایش
                                    </a>
                                    @if($vipads_module_enabled)
                                        <button type="button"
                                                wire:click="openTierModal({{ $ad->id }})"
                                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-amber-700 transition-all duration-200 border border-amber-300 rounded-lg bg-amber-50 hover:bg-amber-100 hover:border-amber-400 dark:bg-amber-900/20 dark:border-amber-800 dark:text-amber-300 dark:hover:bg-amber-900/30">
                                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path
                                                    d="M9.049 2.927C9.349 2.005 10.651 2.005 10.951 2.927L12.07 6.364a1 1 0 00.95.69h3.613c.969 0 1.371 1.24.588 1.81l-2.923 2.124a1 1 0 00-.364 1.118l1.118 3.438c.3.922-.755 1.688-1.54 1.118l-2.923-2.124a1 1 0 00-1.176 0l-2.923 2.124c-.784.57-1.838-.196-1.539-1.118l1.117-3.438a1 1 0 00-.363-1.118L2.78 8.864c-.783-.57-.38-1.81.588-1.81h3.614a1 1 0 00.95-.69l1.117-3.437z"/>
                                            </svg>
                                            تغییر سطح آگهی
                                        </button>
                                    @endif
                                    <a href="{{ route('ad.view' , ['ad' => $ad]) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 bg-white border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 dark:bg-gray-900 dark:border-slate-600 dark:text-gray-300 dark:hover:bg-blue-900/30 dark:hover:border-blue-600 dark:hover:text-blue-400">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M5.89243 14.0598C5.29748 13.3697 5 13.0246 5 12C5 10.9754 5.29747 10.6303 5.89242 9.94021C7.08037 8.56222 9.07268 7 12 7C14.9273 7 16.9196 8.56222 18.1076 9.94021C18.7025 10.6303 19 10.9754 19 12C19 13.0246 18.7025 13.3697 18.1076 14.0598C16.9196 15.4378 14.9273 17 12 17C9.07268 17 7.08038 15.4378 5.89243 14.0598Z"
                                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                                <circle cx="12" cy="12" r="2" stroke="CurrentColor"
                                                        stroke-width="1.5"></circle>
                                            </g>
                                        </svg>
                                        @lang('ui.view')
                                    </a>
                                    @if(isset($ad->link) && $ad->link)
                                        <a href="{{ $ad->link }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 bg-white border border-gray-300 rounded-lg hover:bg-violet-50 hover:border-violet-300 hover:text-violet-600 dark:bg-gray-900 dark:border-slate-600 dark:text-gray-300 dark:hover:bg-violet-900/30 dark:hover:border-violet-600 dark:hover:text-violet-400">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                            </svg>
                                            لینک
                                        </a>
                                    @endif
                                    <button type="button"
                                            wire:click="delete({{$ad->id}})" wire:confirm="@lang('ui.delete') ?"
                                            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 bg-white border border-gray-300 rounded-lg hover:bg-rose-50 hover:border-rose-300 hover:text-rose-600 dark:bg-gray-900 dark:border-slate-600 dark:text-gray-300 dark:hover:bg-rose-900/30 dark:hover:border-rose-600 dark:hover:text-rose-400">
                                        <svg class="size-4" viewBox="0 0 24 24" version="1.1"
                                             xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M20,5 C20.5523,5 21,5.44772 21,6 C21,6.55228 20.5523,7 20,7 L19.0001,7 L18.9975,7.07129 L18.0638,20.1425 C17.9891,21.1891 17.1182,22 16.0689,22 L7.93116,22 C6.88189,22 6.011,21.1891 5.93624,20.1425 L5.00258,7.07129 C5.00088,7.04738 5.00002,7.02361 5,7 L4,7 C3.44772,7 3,6.55228 3,6 C3,5.44772 3.44772,5 4,5 L20,5 Z M14,2 C14.5523,2 15,2.44772 15,3 C15,3.55228 14.5523,4 14,4 L10,4 C9.44772,4 9,3.55228 9,3 C9,2.44772 9.44772,2 10,2 L14,2 Z"
                                                    fill="currentColor"></path>
                                            </g>
                                        </svg>
                                        @lang('ui.delete')
                                    </button>
                                    <a href="{{ route('ad_boost' , ['ad' => $ad]) }}"
                                       class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-yellow-700 transition-all duration-200 border border-yellow-300 rounded-lg bg-yellow-50 hover:bg-yellow-100 hover:border-yellow-400 dark:bg-yellow-900/20 dark:border-yellow-800 dark:text-yellow-400 dark:hover:bg-yellow-900/30"
                                       wire:navigate>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M15.6679 7C15.6679 6.58579 16.0036 6.25 16.4179 6.25H22C22.4142 6.25 22.75 6.58579 22.75 7V12.5458C22.75 12.96 22.4142 13.2958 22 13.2958C21.5858 13.2958 21.25 12.96 21.25 12.5458V8.80286L15.1142 14.9013C14.6452 15.3674 14.241 15.7692 13.8739 16.0477C13.4804 16.3462 13.0432 16.572 12.505 16.572C11.9668 16.5719 11.5297 16.346 11.1362 16.0474C10.7692 15.7688 10.3651 15.367 9.89629 14.9007L9.62203 14.628C9.10787 14.1167 8.77452 13.7875 8.49695 13.5769C8.23672 13.3794 8.11506 13.3573 8.03449 13.3574C7.95393 13.3574 7.83228 13.3795 7.57219 13.5772C7.29478 13.7881 6.96167 14.1175 6.44789 14.6292L2.52922 18.5314C2.23571 18.8237 1.76084 18.8227 1.46856 18.5292C1.17628 18.2357 1.17728 17.7608 1.47078 17.4686L5.42433 13.5315C5.89326 13.0645 6.29742 12.662 6.66452 12.383C7.05802 12.0839 7.49535 11.8576 8.03395 11.8574C8.57254 11.8572 9.01003 12.0832 9.40375 12.382C9.77105 12.6607 10.1755 13.063 10.6448 13.5296L10.919 13.8024C11.4327 14.3132 11.7658 14.6421 12.0431 14.8526C12.3031 15.0499 12.4247 15.072 12.5052 15.072C12.5857 15.072 12.7073 15.0499 12.9673 14.8527C13.2447 14.6423 13.5778 14.3134 14.0916 13.8027L20.1815 7.75H16.4179C16.0036 7.75 15.6679 7.41421 15.6679 7Z"
                                                      fill="CurrentColor"></path>
                                            </g>
                                        </svg>
                                        @text('ads.boost_ad')
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($show_tier_modal)
                    <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60">
                        <div
                            class="w-full max-w-3xl rounded-2xl bg-white dark:bg-slate-900 shadow-2xl border border-slate-200 dark:border-slate-700">
                            <div
                                class="flex items-center justify-between p-5 border-b border-slate-200 dark:border-slate-700">
                                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">مدیریت سطح VIP
                                    آگهی</h3>
                                <button type="button"
                                        wire:click="closeTierModal"
                                        class="px-3 py-1 text-sm rounded-md text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                                    @lang('ui.close')
                                </button>
                            </div>

                            <div class="p-5 space-y-4">
                                <div class="grid grid-cols-1 gap-3 md:grid-cols-2 text-sm">
                                    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60">
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mb-1">عنوان آگهی</div>
                                        <div
                                            class="font-medium text-slate-800 dark:text-slate-100">{{ $tier_modal_ad_title }}</div>
                                    </div>
                                    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60">
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mb-1">سطح آگهی فعلی</div>
                                        <div
                                            class="font-medium text-slate-800 dark:text-slate-100">{{ $tier_modal_current_tier }}</div>
                                    </div>
                                </div>

                                @include('vipads::livewire.partials.vipads-plan-selector')
                            </div>

                            <div
                                class="flex items-center justify-end gap-2 p-5 border-t border-slate-200 dark:border-slate-700">
                                <button type="button"
                                        wire:click="closeTierModal"
                                        class="px-4 py-2 text-sm font-medium border rounded-lg border-slate-300 text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-800">
                                    انصراف
                                </button>
                                <button type="button"
                                        wire:click="submitTierModal"
                                        class="px-4 py-2 text-sm font-semibold text-white bg-blue-500 rounded-lg hover:bg-blue-700">
                                    ثبت تغییرات سطح آگهی
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                {{--
                @if($bookmark->ads->count() == 0)
                    <div class="mt-10 text-neutral-400">
                        <p class="text-lg font-semibold text-center">@lang('dashboard.no_results_message')</p>
                        <svg id="notFoundIcon" class="mx-auto mt-10 w-60" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5" transform="rotate(-15 14.5094 9.77405)" fill="currentColor"></ellipse> <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5" transform="rotate(-15 8.71402 11.3278)" fill="currentColor"></ellipse> <path d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <path d="M13 16.0004L13.478 16.9742C13.8393 17.7104 14.7249 18.0198 15.4661 17.6689C16.2223 17.311 16.5394 16.4035 16.1708 15.6524L15.7115 14.7168" stroke="currentColor" stroke-width="1.5"></path> </g></svg>
                    </div>
                @endif

                @if($loadMoreButton)
                    @if ($endReached)
                        <p class="py-2 mt-4 text-center text-blue-700 bg-blue-200 dark:bg-blue-300 dark:text-blue-800 rounded-2xl"> @lang('dashboard.all_ads_loaded_message')</p>
                    @else
                        <button class="block w-48 py-2 mx-auto mt-4 text-white bg-blue-400 rounded-md dark:bg-blue-800" id="loadmore" wire:click="loadMore">
                            @lang('dashboard.load_more_button')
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
                     class="py-20 mx-auto text-center border shadow-lg bg-white/80 backdrop-blur-md border-gray-200/60 rounded-3xl dark:bg-gray-900/80 dark:border-slate-700/60">
                    <div class="flex flex-col items-center justify-center max-w-md px-6 mx-auto">
                        <div
                            class="relative p-6 mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl dark:from-slate-700 dark:to-slate-600">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-3xl"></div>
                            <svg class="relative text-gray-400 size-20 dark:text-gray-500" viewBox="0 0 24 24"
                                 fill="none"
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
                        <h3 class="mb-3 text-2xl font-bold text-gray-900 dark:text-white">@lang('ui.no_result')</h3>
                        <p class="text-base text-gray-600 dark:text-gray-400">در حال حاضر آگهی‌ای در این بخش وجود
                            ندارد</p>
                    </div>
                </div>
            @endif

            @if($show_load_more_button)
                <div x-intersect:enter="$wire.load_more"></div>
            @endif
        </div>
    </div>

    <!-- Reject Ad Modal -->
    @if($show_reject_modal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
            <button type="button"
                    wire:click="closeRejectModal"
                    class="absolute inset-0 w-full h-full bg-black/55 backdrop-blur-sm"
                    aria-label="close reject modal"></button>

            <div class="relative z-10 w-full max-w-xl p-6 bg-white shadow-2xl rounded-2xl dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                            @if($reject_with_receipt_mode)
                                رد آگهی + رد رسید فیک
                            @else
                                رد آگهی
                            @endif
                        </h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">شناسه آگهی: {{ $selected_ad_id }}</p>
                    </div>
                    <button type="button"
                            wire:click="closeRejectModal"
                            class="p-2 text-gray-400 transition rounded-lg hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-900 dark:hover:text-gray-300"
                            aria-label="close reject modal">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="submitReject" class="space-y-4">
                    @if(count($sample_reject_notes) > 0)
                        <div>
                            <p class="mb-2 text-xs font-semibold text-gray-600 dark:text-gray-400">خطاهای آماده:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($sample_reject_notes as $note)
                                    <button type="button"
                                            wire:click="$set('reject_reason', @js($note))"
                                            class="px-3 py-1.5 text-xs font-medium text-gray-700 transition border border-gray-300 rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-900 dark:border-slate-600 dark:text-gray-300 dark:hover:bg-slate-600">
                                        {{ $note }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <label for="reject_reason"
                               class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            دلیل رد
                        </label>
                        <textarea id="reject_reason"
                                  rows="5"
                                  wire:model.defer="reject_reason"
                                  class="w-full px-4 py-3 text-sm border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 dark:bg-gray-900 dark:border-slate-600 dark:text-white dark:focus:ring-red-400"
                                  placeholder="لطفا دلیل رد آگهی را وارد کنید..."></textarea>
                        @error('reject_reason')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button"
                                wire:click="closeRejectModal"
                                class="px-4 py-2 text-sm font-medium text-gray-700 transition bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-900 dark:border-slate-600 dark:text-gray-300 dark:hover:bg-slate-600">
                            انصراف
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="submitReject"
                                class="px-4 py-2 text-sm font-medium text-white transition rounded-lg disabled:opacity-70 disabled:cursor-not-allowed {{ $reject_with_receipt_mode ? 'bg-amber-600 hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-800' : 'bg-rose-600 hover:bg-rose-700 dark:bg-rose-700 dark:hover:bg-rose-800' }}">
                            <span wire:loading.remove wire:target="submitReject">
                                {{ $reject_with_receipt_mode ? 'ثبت رد آگهی + رد رسید' : 'ثبت رد آگهی' }}
                            </span>
                            <span wire:loading wire:target="submitReject">در حال ثبت...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
