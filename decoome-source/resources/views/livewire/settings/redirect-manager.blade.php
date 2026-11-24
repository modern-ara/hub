<div>
    <div class="container mx-auto">
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl p-5 sm:p-6 shadow-sm border border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3 mb-4">
                <div
                    class="size-10 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 7H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M4 12H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M4 17H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M16.5 12L20 15.5L16.5 19" stroke="currentColor" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 dark:text-white">
                        @lang('settings.redirects')
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        @lang('settings.redirect_note')
                    </p>
                </div>
            </div>
            <div
                class="bg-blue-50 text-blue-500 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700 p-3 rounded-xl text-xs sm:text-sm dark:text-slate-300">
                @lang('settings.redirect_note')
            </div>
            <h3 class="mt-5 mb-3 text-sm font-medium text-slate-700 dark:text-slate-200 border-r-4 pr-3 py-2 rounded-md bg-slate-100 dark:bg-slate-800 border-slate-300 dark:border-slate-600">
                @lang('ui.create_new_redirect')
            </h3>
            <div class="mb-4">
                <label class="label">
                    <span class="dark:text-white label-text">@lang('ui.search')</span>
                </label>
                <input type="text"
                       wire:model.debounce.400ms="search"
                       placeholder="@lang('ui.search')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-slate-800 dark:text-white focus:ring-1 focus:ring-slate-500 rounded-lg placeholder:text-xs h-11 border-slate-200">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="w-full form-control">
                    <label class="label"><span class="dark:text-white label-text">@lang('ui.link')</span></label>
                    <input name="text" value=""
                           type="text"
                           style="text-align: left ;direction: ltr"
                           wire:model="url"
                           placeholder="@lang('ui.link')"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-slate-800 dark:text-white focus:ring-1 focus:ring-slate-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                    <div class="text-xs text-slate-400 mt-1">@lang('settings.redirect_note')</div>
                </div>

                <div class="w-full form-control">
                    <label class="label"><span class="dark:text-white label-text">@lang('ui.destination')</span></label>
                    <input name="text" value=""
                           type="text"
                           style="text-align: left ;direction: ltr"
                           wire:model="destination"
                           placeholder="@lang('ui.link')"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-slate-800 dark:text-white focus:ring-1 focus:ring-slate-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                    <div class="text-xs text-slate-400 mt-1">@lang('ui.destination')</div>
                </div>

                <div class="w-full form-control md:col-span-2">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.expiry')</span></label>
                    <select id="type" name="type"
                            wire:model="expire"
                            class="w-full bg-slate-100 border-slate-300 select select-bordered dark:bg-slate-800 dark:text-white dark:border-0">
                        <option>@lang('settings.permanent')</option>
                        <option value="30">@lang('settings.one_month')</option>
                        <option value="60">@lang('settings.two_months')</option>
                        <option value="90">@lang('settings.three_months')</option>
                        <option value="180">@lang('settings.six_months')</option>
                        <option value="365">@lang('settings.one_year')</option>
                        <option value="730">@lang('settings.two_years')</option>
                        <option value="1826">@lang('settings.five_years')</option>
                    </select>
                </div>
            </div>

            <button wire:click="new()"
                    class="px-4 py-2.5 mt-4 text-white w-full bg-blue-500 rounded-lg shadow-sm">
                @lang('ui.create_new_redirect')
                <svg class="size-5 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z"
                            fill="CurrentColor"></path>
                        <path
                            d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            </button>

            <div class="mt-6">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-medium text-slate-700 dark:text-slate-200">@lang('settings.redirects')</h4>
                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $redirects->total() }}</span>
                </div>
                <div class="flex flex-col gap-3" style="text-align: left;direction: ltr">
                    @if($redirects->total() === 0)
                        <div
                            class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-6 text-center text-sm text-slate-500 dark:text-slate-400">
                            @lang('ui.create_new_redirect')
                        </div>
                    @endif
                    @foreach($redirects as $redirect)
                        <div
                            class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-100 dark:border-slate-700">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div
                                        class="text-sm font-medium text-slate-900 dark:text-white break-all">{{ $redirect->url }}</div>
                                    <div
                                        class="text-xs text-slate-500 dark:text-slate-400 mt-1 break-all">{{ $redirect->destination }}</div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span
                                        class="text-[11px] px-2 py-1 rounded-full bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                        {{ $redirect->status ?? '302' }}
                                    </span>
                                </div>
                            </div>
                            @if($redirect->expires_at)
                                <div class="text-xs text-slate-500 mt-2"
                                     style="text-align: right !important;direction: rtl !important;">
                                    @lang('ui.expires_in') {{ Verta($redirect->expires_at) }}
                                </div>
                            @endif

                            @if($editId === $redirect->id)
                                @php
                                    $expiryOptions = [30, 60, 90, 180, 365, 730, 1826];
                                @endphp
                                <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3" dir="rtl">
                                    <div class="w-full form-control">
                                        <label class="label"><span
                                                class="dark:text-white label-text">@lang('ui.link')</span></label>
                                        <input type="text"
                                               style="text-align: left ;direction: ltr"
                                               wire:model="editUrl"
                                               class="w-full bg-white dark:border-0 dark:bg-slate-900 dark:text-white focus:ring-1 focus:ring-slate-500 rounded-lg placeholder:text-xs h-11 border-slate-200">
                                    </div>
                                    <div class="w-full form-control">
                                        <label class="label"><span
                                                class="dark:text-white label-text">@lang('ui.destination')</span></label>
                                        <input type="text"
                                               style="text-align: left ;direction: ltr"
                                               wire:model="editDestination"
                                               class="w-full bg-white dark:border-0 dark:bg-slate-900 dark:text-white focus:ring-1 focus:ring-slate-500 rounded-lg placeholder:text-xs h-11 border-slate-200">
                                    </div>
                                    <div class="w-full form-control">
                                        <label class="label"><span
                                                class="dark:text-white label-text">@lang('settings.expiry')</span></label>
                                        <select wire:model="editExpire"
                                                class="w-full bg-white border-slate-300 select select-bordered dark:bg-slate-900 dark:text-white dark:border-0">
                                            <option value="">@lang('settings.permanent')</option>
                                            @if(!empty($editExpire) && !in_array((int) $editExpire, $expiryOptions, true))
                                                <option value="{{ (int) $editExpire }}">@lang('settings.expiry')
                                                    ({{ (int) $editExpire }})
                                                </option>
                                            @endif
                                            <option value="30">@lang('settings.one_month')</option>
                                            <option value="60">@lang('settings.two_months')</option>
                                            <option value="90">@lang('settings.three_months')</option>
                                            <option value="180">@lang('settings.six_months')</option>
                                            <option value="365">@lang('settings.one_year')</option>
                                            <option value="730">@lang('settings.two_years')</option>
                                            <option value="1826">@lang('settings.five_years')</option>
                                        </select>
                                    </div>
                                    <div class="w-full form-control">
                                        <label class="label"><span
                                                class="dark:text-white label-text">@lang('ui.type')</span></label>
                                        <select wire:model="editStatus"
                                                class="w-full bg-white border-slate-300 select select-bordered dark:bg-slate-900 dark:text-white dark:border-0">
                                            <option value="301">301</option>
                                            <option value="302">302</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center gap-2" dir="rtl">
                                    <button wire:click="update"
                                            class="px-3 py-2 text-white bg-blue-500 rounded-lg text-sm  transition">
                                        @lang('ui.save')
                                    </button>
                                    <button wire:click="cancelEdit"
                                            class="px-3 py-2 text-slate-700 bg-slate-200 rounded-lg text-sm hover:bg-slate-300 transition dark:bg-slate-700 dark:text-white">
                                        @lang('ui.cancel')
                                    </button>
                                </div>
                            @else
                                <div class="mt-3 grid grid-cols-2 gap-2">
                                    <button wire:click="edit({{ $redirect->id }})"
                                            class="w-full bg-slate-200 text-slate-800 rounded-lg py-2 text-sm hover:bg-slate-300 transition dark:bg-slate-700 dark:text-white">
                                        @lang('ui.edit')
                                    </button>
                                    <button wire:click="remove('{{$redirect->id}}')"
                                            class="w-full bg-blue-500 text-white rounded-lg py-2 text-sm transition"
                                            wire:confirm="@lang('ui.are_you_sure')">@lang('ui.delete')</button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @if($redirects->hasPages())
                    <div class="mt-4">
                        {{ $redirects->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
