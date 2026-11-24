<div class="w-full mt-6">
    <div
        class="p-6 transition-all duration-300 bg-white border border-gray-200 dark:border-gray-700 rounded-3xl dark:bg-slate-900">
        <!-- Header Section -->
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-200 dark:border-gray-700">
            <div class="p-2.5 bg-blue-100 dark:bg-blue-900/30 rounded-xl">
                <svg class="size-5 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z"
                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path
                        d="M7.33 14.49L9.71997 11.4C10.05 10.96 10.68 10.88 11.12 11.21L12.95 12.66C13.39 12.99 14.02 12.91 14.35 12.47L16.67 9.51001"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">تغییر دسته‌بندی، موقعیت و
                    کاربر</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">به‌روزرسانی سریع مشخصات اصلی آگهی</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Categories Section -->
            @if(count($MainCategories))
                <div class="space-y-3" wire:loading.class="blur-sm opacity-50"
                     wire:target="getCategories,getSubCategories,getChildCategories">
                    <!-- Main Category -->
                    @if(count($MainCategories))
                        <div class="relative">
                            <label
                                class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                <svg class="size-4 text-purple-600 dark:text-purple-400" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"/>
                                </svg>
                                @lang('categories.select_category')
                            </label>
                            <select wire:model="MainCategory" wire:change="getCategories()"
                                    class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">
                                <option value="notSelected">@lang('ui.select')</option>
                                @foreach ($MainCategories as $category)
                                    <option
                                        value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sub Categories -->
                        @if(count($Categories))
                            <div>
                                <select wire:model="Category" wire:change="getSubCategories()"
                                        class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">
                                    <option value="notSelected">@lang('ui.select')</option>
                                    @foreach ($Categories as $category)
                                        <option
                                            value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @if(count($SubCategories))
                                <div>
                                    <select wire:model="SubCategory"
                                            @if(\App\Helpers\Configs::get('ChildCategory_module')) wire:change="getChildCategories()"
                                            @endif
                                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">
                                        <option value="notSelected">@lang('ui.select')</option>
                                        @foreach ($SubCategories as $category)
                                            <option
                                                value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if(count($ChildCategories))
                                    <div class="relative">
                                        <select wire:model="ChildCategory"
                                                style="-webkit-appearance: none; -moz-appearance: none;"
                                                class="w-full px-4 py-2.5 pr-10 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-500 dark:focus:ring-purple-600 focus:border-transparent transition-all duration-200 text-sm appearance-none cursor-pointer hover:border-purple-400 dark:hover:border-purple-500">
                                            <option value="notSelected">@lang('ui.select')</option>
                                            @foreach ($ChildCategories as $category)
                                                <option
                                                    value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute left-3 top-3 flex items-center">
                                            <svg class="size-4 text-slate-400" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endif
                    @endif
                </div>
            @endif

            <!-- Location Section -->
            <div class="space-y-3" wire:loading.class="blur-sm opacity-50" wire:target="getCities,getNeighborhoods">
                <!-- Province -->
                <div class="relative">
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <svg class="size-4 text-rose-600 dark:text-rose-400" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 13.43C13.7231 13.43 15.12 12.0331 15.12 10.31C15.12 8.58687 13.7231 7.19 12 7.19C10.2769 7.19 8.88 8.58687 8.88 10.31C8.88 12.0331 10.2769 13.43 12 13.43Z"
                                stroke="currentColor" stroke-width="1.5"/>
                            <path
                                d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z"
                                stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                        @lang('categories.province')
                    </label>
                    <select wire:model="Province" wire:change="getCities()"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">
                        <option value="notSelected">@lang('ui.select')</option>
                        @foreach ($Provinces as $province)
                            <option
                                {{ old('category_id')==$province->id ? 'selected' : '' }} value="{{ $province->id }}">{{ $province->localName ?? $province->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- City -->
                <div>
                    <select wire:model="City" wire:change="getNeighborhoods()"
                            class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">
                        <option value="notSelected">@lang('ui.select')</option>
                        @foreach ($Cities as $city)
                            <option
                                {{ old('category_id')==$city->id ? 'selected' : '' }} @if($city->id == $ad->city_id) selected
                                @endif value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Neighborhood -->
                @if(count($Neighborhoods))
                    <div>
                        <select wire:model="Neighborhood"
                                class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">
                            <option value="notSelected">@lang('ui.select')</option>
                            @foreach ($Neighborhoods as $neighborhood)
                                <option
                                    {{ old('category_id')==$neighborhood->id ? 'selected' : '' }} @if($neighborhood->id == $ad->neighborhood_id) selected
                                    @endif value="{{ $neighborhood->id }}">{{ $neighborhood->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div>

        @if(auth()->check() && auth()->user()->is_admin())
            <div
                class="p-4 mt-4 border rounded-2xl border-slate-200/70 dark:border-slate-700/50 bg-slate-50 dark:bg-slate-800/30">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="size-5 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                            stroke="currentColor" stroke-width="1.5"/>
                        <path d="M20.59 22C20.59 18.13 16.74 15 12 15C7.26 15 3.41 18.13 3.41 22"
                              stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-200">تغییر کاربر آگهی</h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">شماره موبایل
                            کاربر</label>
                        <input wire:model.live.debounce.700ms="phone" type="tel" maxlength="11" dir="ltr"
                               placeholder="09123456789"
                               class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm"/>
                        @error('phone')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">نام و نام
                            خانوادگی</label>
                        <input wire:model.live.debounce.400ms="new_user_name" type="text"
                               placeholder="نام کاربر"
                               class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm"/>
                        @error('new_user_name')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @if(
                    preg_match('/^09[0-9]{9}$/', (string) $phone) &&
                    \App\Helpers\Configs::convertPersianNumbersToEnglish((string) $phone) !== \App\Helpers\Configs::convertPersianNumbersToEnglish((string) $original_phone)
                )
                    <div
                        class="mt-3 p-3 rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-900/10">
                        <p class="leading-6 text-blue-800 dark:text-blue-300">
                            آگهی پس از ثبت، به کاربر
                            «{{ filled($new_user_name) ? $new_user_name : $phone }} ({{ $phone }})»
                            منتقل خواهد شد.
                        </p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Apply Button -->
        <button wire:loading.class="opacity-50 cursor-wait" wire:target="ChangeCategory" wire:click="ChangeCategory()"
                class="group mt-4 flex items-center justify-center gap-2 px-6 py-3 text-sm font-medium text-white w-full bg-blue-500 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
            <svg class="size-5 transition-transform duration-200 group-hover:rotate-180" fill="currentColor"
                 viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.07,8A8,8,0,0,1,20,12"
                      style="fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"/>
                <path d="M18.93,16A8,8,0,0,1,4,12"
                      style="fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"/>
                <polyline points="5 3 5 8 10 8"
                          style="fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"/>
                <polyline points="19 21 19 16 14 16"
                          style="fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"/>
            </svg>
            <span>@lang('ui.apply')</span>
        </button>
    </div>
</div>
