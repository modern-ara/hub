<div class="container mx-auto p-4 sm:p-6 space-y-4">
    @if($importErrorMessage)
        <div class="bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 rounded-2xl p-4">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-sm font-medium text-rose-900 dark:text-rose-100">@lang('ui.import_error')</div>
                    <div class="text-sm text-rose-800 dark:text-rose-200 mt-1">{{ $importErrorMessage }}</div>
                    @if($importStageErrors !== [])
                        <ul class="mt-2 space-y-1 text-xs text-rose-700 dark:text-rose-300 list-disc list-inside">
                            @foreach($importStageErrors as $stageError)
                                <li>{{ $stageError }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <button type="button" wire:click="dismissImportError()"
                        class="shrink-0 text-rose-700 dark:text-rose-300 hover:text-rose-900 dark:hover:text-rose-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-semibold text-slate-900 dark:text-white">@lang('settings.location_management')</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">@lang('settings.manage_countries_provinces_cities_neighborhoods')</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <div class="relative flex-1 sm:min-w-[320px]">
                <input type="text"
                       wire:model.live.debounce.300ms="searchQuery"
                       placeholder="@lang('ui.search')..."
                       class="w-full pl-10 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            <button wire:click="openCountryModal()"
                    class="px-4 py-2.5 bg-blue-500 hover:bg-blue-700 text-white rounded-xl font-medium transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                @lang('ui.new_country')
            </button>
        </div>
    </div>

    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-2xl p-4">
        <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-amber-700 dark:text-amber-300 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                      clip-rule="evenodd"/>
            </svg>
            <div class="space-y-1">
                <div
                    class="text-sm font-medium text-amber-900 dark:text-amber-100">@lang('ui.delete_warning_title')</div>
                <div class="text-sm text-amber-800 dark:text-amber-200">@lang('ui.delete_warning_message')</div>
            </div>
        </div>
    </div>

    @if($showIranNeighborhoodUpdateButton)
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-2xl p-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-blue-700 dark:text-blue-300" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"></path>
                        </svg>
                    </div>
                    <div class="space-y-0.5 min-w-0">
                        <div class="text-sm font-medium text-blue-900 dark:text-blue-100 truncate">بروزرسانی محله‌های
                            ایران
                        </div>
                        <div class="text-sm text-blue-800 dark:text-blue-200">
                            لیست محله شهر های بزرگ برای شما بروزرسانی خواهد شد
                        </div>
                    </div>
                </div>

                <button type="button"
                        wire:click="updateIranNeighborhoods"
                        wire:loading.attr="disabled"
                        wire:target="updateIranNeighborhoods"
                        class="shrink-0 px-3 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-xl transition flex items-center justify-center gap-2 disabled:opacity-50"
                        title="بروزرسانی محله‌های ایران">
                    <svg wire:loading.remove wire:target="updateIranNeighborhoods" class="w-5 h-5" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <svg wire:loading wire:target="updateIranNeighborhoods" class="animate-spin w-5 h-5" fill="none"
                         viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="hidden sm:inline">بروزرسانی</span>
                </button>
            </div>
        </div>
    @endif

    @php
        $showProvinces = (bool) $selectedCountryId;
        $showCities = (bool) $selectedProvinceId;
        $showNeighborhoods = (bool) $selectedCityId;

        $countriesSpan = match (true) {
            ! $showProvinces => 'lg:col-span-12',
            $showProvinces && ! $showCities => 'lg:col-span-4',
            $showCities && ! $showNeighborhoods => 'lg:col-span-3',
            default => 'lg:col-span-3',
        };

        $provincesSpan = match (true) {
            $showProvinces && ! $showCities => 'lg:col-span-8',
            $showCities && ! $showNeighborhoods => 'lg:col-span-3',
            default => 'lg:col-span-3',
        };

        $citiesSpan = match (true) {
            $showCities && ! $showNeighborhoods => 'lg:col-span-6',
            default => 'lg:col-span-3',
        };
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Countries -->
        <div
            class="{{ $countriesSpan }} bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <div class="text-sm font-medium text-slate-900 dark:text-white">@lang('ui.countries')</div>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="openCountryModal()"
                            class="p-2 bg-blue-500 hover:bg-blue-700 text-white rounded-xl transition"
                            title="@lang('ui.add')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="max-h-[70vh] overflow-auto divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($countries as $country)
                    @php
                        $isActive = $selectedCountryId === (int) $country->id;
                        $label = $country->localName ?? $country->name;
                        $sub = $country->name;
                        $count = (int) ($countryProvinceCounts[$country->id] ?? 0);
                    @endphp
                    <div
                        class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition {{ $isActive ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                        <button type="button" wire:click="selectCountry({{ $country->id }})"
                                class="flex-1 text-start min-w-0">
                            <div
                                class="text-sm font-medium truncate {{ $isActive ? 'text-blue-700 dark:text-blue-300' : 'text-slate-900 dark:text-white' }}">{{ $label }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $sub }}</div>
                        </button>
                        <div class="flex items-center gap-2 shrink-0">
                            <span
                                class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $count }}</span>
                            <button type="button" wire:click="openCountryModal({{ $country->id }})"
                                    class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                    title="@lang('ui.edit')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button type="button" wire:click="deleteCountry({{ $country->id }})"
                                    wire:confirm="@lang('ui.are_you_sure')"
                                    class="p-2 rounded-xl bg-rose-500/10 text-rose-700 dark:text-rose-300 hover:bg-rose-500/20 transition"
                                    title="@lang('ui.delete')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-6 text-sm text-slate-500 dark:text-slate-400">@lang('ui.no_countries')</div>
                @endforelse
            </div>
        </div>

        <!-- Provinces -->
        @if($showProvinces)
            <div
                class="{{ $provincesSpan }} bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
                <div
                    class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <div class="text-sm font-medium text-slate-900 dark:text-white">@lang('ui.provinces')</div>
                    <button type="button" wire:click="openProvinceModal()"
                            class="p-2 bg-blue-500 hover:bg-blue-700 text-white rounded-xl transition"
                            title="@lang('ui.add')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </div>

                <div class="max-h-[70vh] overflow-auto divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($provinces as $province)
                        @php
                            $isActive = $selectedProvinceId === (int) $province->id;
                            $label = $province->localName ?? $province->name;
                            $sub = $province->name;
                            $count = (int) ($provinceCityCounts[$province->id] ?? 0);
                        @endphp
                        <div
                            class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition {{ $isActive ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                            <button type="button" wire:click="selectProvince({{ $province->id }})"
                                    class="flex-1 text-start min-w-0">
                                <div
                                    class="text-sm font-medium truncate {{ $isActive ? 'text-blue-700 dark:text-blue-300' : 'text-slate-900 dark:text-white' }}">{{ $label }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $sub }}</div>
                            </button>
                            <div class="flex items-center gap-2 shrink-0">
                                <span
                                    class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $count }}</span>
                                <button type="button" wire:click="openProvinceModal({{ $province->id }})"
                                        class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                        title="@lang('ui.edit')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button type="button" wire:click="deleteProvince({{ $province->id }})"
                                        wire:confirm.prompt="@lang('city.confirm_delete_province_code', ['code' => $delete_key])|{{ $delete_key }}"
                                        class="p-2 rounded-xl bg-rose-500/10 text-rose-700 dark:text-rose-300 hover:bg-rose-500/20 transition"
                                        title="@lang('ui.delete')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-6 text-sm text-slate-500 dark:text-slate-400">@lang('ui.no_provinces')</div>
                    @endforelse
                </div>
            </div>
        @endif

        <!-- Cities -->
        @if($showCities)
            <div
                class="{{ $citiesSpan }} bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
                <div
                    class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <div class="text-sm font-medium text-slate-900 dark:text-white">@lang('ui.cities')</div>
                    <button type="button" wire:click="openCityModal()"
                            class="p-2 bg-blue-500 hover:bg-blue-700 text-white rounded-xl transition"
                            title="@lang('ui.add')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </div>

                <div class="max-h-[70vh] overflow-auto divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($cities as $city)
                        @php $isActive = $selectedCityId === (int) $city->id; @endphp
                        <div
                            class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition {{ $isActive ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                            <button type="button" wire:click="selectCity({{ $city->id }})"
                                    class="flex-1 text-start min-w-0">
                                <div
                                    class="text-sm font-medium truncate {{ $isActive ? 'text-blue-700 dark:text-blue-300' : 'text-slate-900 dark:text-white' }}">
                                    {{ $city->name }}
                                    @if($city->featured)
                                        <span
                                            class="ms-2 text-[10px] px-1.5 py-0.5 rounded bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-200">@lang('city.featured')</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                    ID: {{ $city->id }}</div>
                            </button>
                            <div class="flex items-center gap-2 shrink-0">
                                <span
                                    class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $city->neighborhoods_count }}</span>
                                <button type="button" wire:click="openCityModal({{ $city->id }})"
                                        class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                        title="@lang('ui.edit')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button type="button" wire:click="deleteCity({{ $city->id }})"
                                        wire:confirm="@lang('ui.are_you_sure')"
                                        class="p-2 rounded-xl bg-rose-500/10 text-rose-700 dark:text-rose-300 hover:bg-rose-500/20 transition"
                                        title="@lang('ui.delete')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-6 text-sm text-slate-500 dark:text-slate-400">@lang('ui.no_cities')</div>
                    @endforelse
                </div>
            </div>
        @endif

        <!-- Neighborhoods -->
        @if($showNeighborhoods)
            <div
                class="lg:col-span-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
                <div
                    class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <div class="text-sm font-medium text-slate-900 dark:text-white">@lang('ui.neighborhoods')</div>
                    <button type="button" wire:click="openNeighborhoodModal()"
                            class="p-2 bg-blue-500 hover:bg-blue-700 text-white rounded-xl transition"
                            title="@lang('ui.add')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </div>

                <div class="max-h-[70vh] overflow-auto divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($neighborhoods as $neighborhood)
                        <div
                            class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                            <div
                                class="text-sm text-slate-900 dark:text-white truncate flex-1 min-w-0">{{ $neighborhood->name }}</div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" wire:click="openNeighborhoodModal({{ $neighborhood->id }})"
                                        class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                        title="@lang('ui.edit')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button type="button" wire:click="deleteNeighborhood({{ $neighborhood->id }})"
                                        wire:confirm="@lang('ui.are_you_sure')"
                                        class="p-2 rounded-xl bg-rose-500/10 text-rose-700 dark:text-rose-300 hover:bg-rose-500/20 transition"
                                        title="@lang('ui.delete')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div
                            class="px-4 py-6 text-sm text-slate-500 dark:text-slate-400">@lang('ui.no_neighborhoods')</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>

    <!-- Full Screen Loading Overlay for Import -->
    @if($is_importing)
        <div class="fixed inset-0 z-[9999] bg-black bg-opacity-75 flex items-center justify-center backdrop-blur-sm"
             wire:poll.500ms="processImportBatch"
             style="pointer-events: all;">
            <div
                class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl p-8 max-w-md w-full mx-4 transform transition-all">
                <div class="flex flex-col items-center gap-4">
                    <svg class="animate-spin h-16 w-16 text-blue-600 dark:text-blue-400"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <div class="text-center w-full">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">@lang('ui.importing_country')</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">@lang('ui.please_wait_importing')</p>
                        @if($importCurrentStateName)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4 truncate">{{ $importCurrentStateName }}</p>
                        @endif
                        @php
                            $importProgress = $importTotalStates > 0
                                ? min(100, (int) round(($importProcessedStates / $importTotalStates) * 100))
                                : 0;
                        @endphp
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 mb-4 overflow-hidden">
                            <div class="bg-blue-500 h-3 rounded-full transition-all duration-300"
                                 style="width: {{ $importProgress }}%;"></div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            @lang('ui.import_progress', ['current' => $importProcessedStates, 'total' => $importTotalStates])
                        </p>
                        @if($importStageErrors !== [])
                            <div class="mt-4 text-start rounded-lg border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-900/20 p-3">
                                <div class="text-xs font-medium text-rose-900 dark:text-rose-100 mb-2">@lang('ui.import_stage_errors_summary')</div>
                                <ul class="space-y-1 text-xs text-rose-700 dark:text-rose-300 max-h-24 overflow-auto">
                                    @foreach($importStageErrors as $stageError)
                                        <li>{{ $stageError }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Import Preview Modal -->
    @if($showImportPreviewModal)
        <div class="fixed inset-0 z-[9998] overflow-y-auto" style="display: block;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                     wire:click="cancelImportPreview()"></div>

                <div
                    class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="bg-white dark:bg-slate-900 px-6 pt-6 pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">@lang('ui.import_preview_title')</h3>
                            <button wire:click="cancelImportPreview()" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            @if($importErrorMessage)
                                <div class="rounded-lg border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-900/20 p-3">
                                    <div class="text-sm text-rose-800 dark:text-rose-200">{{ $importErrorMessage }}</div>
                                </div>
                            @endif

                            <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-4">
                                <div class="text-sm text-slate-500 dark:text-slate-400">@lang('ui.import_preview_country')</div>
                                <div class="text-lg font-semibold text-slate-900 dark:text-white">{{ $importPreviewCountryName }}</div>
                                <div class="mt-3 flex flex-wrap gap-2 text-sm">
                                    <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                                        @lang('ui.import_preview_states_count', ['count' => $importPreviewTotalStates ?? 0])
                                    </span>
                                    @if($importPreviewTotalCities !== null)
                                        <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                                            @lang('ui.import_preview_cities_count', ['count' => $importPreviewTotalCities])
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <div class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">@lang('ui.import_preview_states_list')</div>
                                <div class="max-h-72 overflow-auto rounded-xl border border-slate-200 dark:border-slate-700 divide-y divide-slate-100 dark:divide-slate-800">
                                    @foreach($importPreviewStates as $previewState)
                                        <div class="px-4 py-2 flex items-center justify-between gap-3">
                                            <span class="text-sm text-slate-900 dark:text-white truncate">{{ $previewState['name'] }}</span>
                                            @if(($previewState['cities_count'] ?? null) !== null)
                                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 shrink-0">
                                                    {{ $previewState['cities_count'] }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-slate-800 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-3">
                        <button wire:click="cancelImportPreview()"
                                class="w-full sm:w-auto px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            @lang('ui.cancel')
                        </button>
                        <button wire:click="confirmCountryImport()"
                                wire:loading.attr="disabled"
                                wire:target="confirmCountryImport"
                                class="w-full sm:w-auto px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2">
                            <svg wire:loading wire:target="confirmCountryImport" class="animate-spin h-4 w-4"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            @lang('ui.import_preview_confirm')
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Country Modal -->
    @if($showCountryModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" style="display: block;" wire:loading.class="opacity-50"
             wire:target="$set('import_type', 'manual'),$set('import_type', 'auto')">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                     wire:click="closeCountryModal()"></div>

                <div
                    class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
                    wire:loading.class="opacity-50"
                    wire:target="$set('import_type', 'manual'),$set('import_type', 'auto')">
                    <div class="bg-white dark:bg-slate-900 px-6 pt-6 pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ $editing_country_id ? __('ui.edit_country') : __('ui.new_country') }}
                            </h3>
                            <button wire:click="closeCountryModal()" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            @if($importErrorMessage && !$showImportPreviewModal)
                                <div class="rounded-lg border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-900/20 p-3">
                                    <div class="text-sm text-rose-800 dark:text-rose-200">{{ $importErrorMessage }}</div>
                                </div>
                            @endif

                            @if(!$editing_country_id)
                                <!-- Import Type Selection (only for new countries) -->
                                <div class="relative">
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">@lang('ui.import_type')</label>

                                    <!-- Loading Overlay for Import Type Switch -->
                                    <div wire:loading
                                         wire:target="$set('import_type', 'manual'),$set('import_type', 'auto')"
                                         class="absolute inset-0 bg-white dark:bg-slate-900 bg-opacity-75 dark:bg-opacity-75 rounded-lg z-10 flex items-center justify-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="animate-spin h-6 w-6 text-blue-600 dark:text-blue-400"
                                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                        stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="text-xs text-gray-600 dark:text-gray-400">@lang('ui.loading')...</span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3"
                                         wire:loading.class="opacity-50 pointer-events-none"
                                         wire:target="$set('import_type', 'manual'),$set('import_type', 'auto')">
                                        <div wire:click="$set('import_type', 'manual')"
                                             wire:loading.attr="disabled"
                                             wire:target="$set('import_type', 'manual')"
                                             class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all {{ $import_type === 'manual' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-gray-400 dark:hover:border-gray-500' }} disabled:opacity-50 disabled:cursor-not-allowed">
                                            <input type="radio" wire:model="import_type" value="manual" class="sr-only">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <svg wire:loading.remove wire:target="$set('import_type', 'manual')"
                                                         class="w-5 h-5 {{ $import_type === 'manual' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400' }}"
                                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                    <svg wire:loading wire:target="$set('import_type', 'manual')"
                                                         class="animate-spin w-5 h-5 text-blue-600 dark:text-blue-400"
                                                         fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <span
                                                        class="font-medium {{ $import_type === 'manual' ? 'text-blue-900 dark:text-blue-100' : 'text-gray-700 dark:text-gray-300' }}">@lang('ui.manual')</span>
                                                </div>
                                                <p class="text-xs {{ $import_type === 'manual' ? 'text-blue-700 dark:text-blue-300' : 'text-gray-500 dark:text-gray-400' }}">@lang('ui.manual_import_description')</p>
                                            </div>
                                            @if($import_type === 'manual')
                                                <div class="absolute top-2 right-2">
                                                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                                </div>
                                            @endif
                                        </div>

                                        <div wire:click="$set('import_type', 'auto')"
                                             wire:loading.attr="disabled"
                                             wire:target="$set('import_type', 'auto')"
                                             class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all {{ $import_type === 'auto' ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-gray-400 dark:hover:border-gray-500' }} disabled:opacity-50 disabled:cursor-not-allowed">
                                            <input type="radio" wire:model="import_type" value="auto" class="sr-only">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2">
                                                    <svg wire:loading.remove wire:target="$set('import_type', 'auto')"
                                                         class="w-5 h-5 {{ $import_type === 'auto' ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }}"
                                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                    <svg wire:loading wire:target="$set('import_type', 'auto')"
                                                         class="animate-spin w-5 h-5 text-green-600 dark:text-green-400"
                                                         fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <span
                                                        class="font-medium {{ $import_type === 'auto' ? 'text-green-900 dark:text-green-100' : 'text-gray-700 dark:text-gray-300' }}">@lang('ui.auto')</span>
                                                </div>
                                                <p class="text-xs mt-1 {{ $import_type === 'auto' ? 'text-green-700 dark:text-green-300' : 'text-gray-500 dark:text-gray-400' }}">@lang('ui.auto_import_description')</p>
                                            </div>
                                            @if($import_type === 'auto')
                                                <div class="absolute top-2 right-2">
                                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Country Name (always required) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    @lang('ui.country_name')
                                    @if($import_type === 'auto' && !$editing_country_id)
                                        <span class="text-xs text-gray-500 dark:text-gray-400">(@lang('ui.country_name_or_code'))</span>
                                    @endif
                                </label>
                                <input type="text" wire:model="country_name"
                                       placeholder="{{ $import_type === 'auto' && !$editing_country_id ? __('ui.enter_country_name_or_code') : __('ui.country_name') }}"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white"
                                       @if($is_importing) disabled @endif>
                            </div>

                            @if($import_type === 'manual' || $editing_country_id)
                                <!-- Manual fields (only show for manual import or when editing) -->
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.country_local_name')</label>
                                    <input type="text" wire:model="country_localName"
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white"
                                           @if($is_importing) disabled @endif>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.slug')</label>
                                    <input type="text" wire:model="country_slug"
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white"
                                           @if($is_importing) disabled @endif>
                                </div>
                            @endif

                            @if($is_importing)
                                <!-- Loading State -->
                                <div
                                    class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                    <div class="flex items-center gap-3">
                                        <svg class="animate-spin h-5 w-5 text-blue-600 dark:text-blue-400"
                                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-blue-900 dark:text-blue-100">@lang('ui.importing_country')</p>
                                            <p class="text-xs text-blue-700 dark:text-blue-300">@lang('ui.please_wait_importing')</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-slate-800 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-3">
                        <button wire:click="closeCountryModal()"
                                wire:loading.attr="disabled"
                                wire:target="createCountry,updateCountry"
                                @if($is_importing) disabled @endif
                                class="w-full sm:w-auto px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            @lang('ui.cancel')
                        </button>
                        <button wire:click="{{ $editing_country_id ? 'updateCountry' : 'createCountry' }}()"
                                wire:loading.attr="disabled"
                                wire:target="createCountry,updateCountry,prepareCountryImport"
                                @if($is_importing || $isLoadingImportPreview) disabled @endif
                                class="w-full sm:w-auto px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg wire:loading wire:target="createCountry,updateCountry,prepareCountryImport" class="animate-spin h-4 w-4"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            @if($is_importing)
                                <span>@lang('ui.importing')...</span>
                            @elseif($isLoadingImportPreview)
                                <span>@lang('ui.loading')...</span>
                            @else
                                <span wire:loading.remove
                                      wire:target="createCountry,updateCountry,prepareCountryImport">{{ $editing_country_id ? __('ui.update') : ($import_type === 'auto' ? __('ui.import') : __('ui.create')) }}</span>
                                <span wire:loading wire:target="createCountry,updateCountry,prepareCountryImport">{{ $editing_country_id ? __('ui.updating') : ($import_type === 'auto' ? __('ui.importing') : __('ui.creating')) }}...</span>
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Province Modal -->
    @if($showProvinceModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" style="display: block;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                     wire:click="closeProvinceModal()"></div>

                <div
                    class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white dark:bg-slate-900 px-6 pt-6 pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ $editing_province_id ? __('ui.edit_province') : __('ui.new_province') }}
                            </h3>
                            <button wire:click="closeProvinceModal()" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.country')</label>
                                <select wire:model="province_country_id"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                                    <option value="">@lang('ui.select')</option>
                                    @foreach($countries as $country)
                                        <option
                                            value="{{ $country->id }}">{{ $country->localName ?? $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.province_name')</label>
                                <input type="text" wire:model="province_name"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.province_local_name')</label>
                                <input type="text" wire:model="province_localName"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.slug')</label>
                                <input type="text" wire:model="province_slug"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div
                                class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-3">
                                <p class="text-sm text-amber-800 dark:text-amber-200">@lang('ui.delete_province_warning')</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-slate-800 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-3">
                        <button wire:click="closeProvinceModal()"
                                class="w-full sm:w-auto px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            @lang('ui.cancel')
                        </button>
                        <button wire:click="{{ $editing_province_id ? 'updateProvince' : 'createProvince' }}()"
                                class="w-full sm:w-auto px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            {{ $editing_province_id ? __('ui.update') : __('ui.create') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- City Modal -->
    @if($showCityModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" style="display: block;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                     wire:click="closeCityModal()"></div>

                <div
                    class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white dark:bg-slate-900 px-6 pt-6 pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ $editing_city_id ? __('ui.edit_city') : __('ui.new_city') }}
                            </h3>
                            <button wire:click="closeCityModal()" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@text('panel.province')</label>
                                <select wire:model="city_province_id"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                                    <option value="">@lang('ui.select')</option>
                                    @foreach($allProvinces as $province)
                                        <option
                                            value="{{ $province->id }}">{{ $province->localName ?? $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('city.city_name')</label>
                                <input type="text" wire:model="city_name"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.slug')</label>
                                <input type="text" wire:model="city_slug"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('categories.longitude_and_latitude')</label>
                                <input type="text" wire:model="city_longitude_and_latitude"
                                       placeholder="@lang('ui.longitude_and_latitude')"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('city.important_city')</label>
                                <select wire:model="city_featured"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                                    <option value="0">@lang('city.no')</option>
                                    <option value="1">@lang('city.yes')</option>
                                </select>
                            </div>

                            <div
                                class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3">
                                <p class="text-sm text-blue-800 dark:text-blue-200">@lang('city.coordinates_auto_update_note')</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-slate-800 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-3">
                        <button wire:click="closeCityModal()"
                                class="w-full sm:w-auto px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            @lang('ui.cancel')
                        </button>
                        <button wire:click="{{ $editing_city_id ? 'updateCity' : 'createCity' }}()"
                                class="w-full sm:w-auto px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            {{ $editing_city_id ? __('ui.update') : __('ui.create') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Neighborhood Modal -->
    @if($showNeighborhoodModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" style="display: block;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                     wire:click="closeNeighborhoodModal()"></div>

                <div
                    class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white dark:bg-slate-900 px-6 pt-6 pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ $editing_neighborhood_id ? __('ui.edit_neighborhood') : __('ui.create_neighborhood') }}
                            </h3>
                            <button wire:click="closeNeighborhoodModal()" class="text-gray-400 hover:text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div
                                class="bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 rounded-lg p-3">
                                <p class="text-sm text-rose-800 dark:text-rose-200">@lang('ui.delete_neighborhood_warning')</p>
                                <p class="text-sm text-rose-700 dark:text-rose-300 mt-1">@lang('ui.alphabetical_order_note')</p>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.city')</label>
                                <select wire:model="neighborhood_city_id"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                                    <option value="">@lang('ui.select')</option>
                                    @foreach($allCities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.neighborhood_name')</label>
                                <input type="text" wire:model="neighborhood_name"
                                       placeholder="@lang('ui.neighborhood_name_placeholder')"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ui.description')</label>
                                <textarea wire:model="neighborhood_description"
                                          rows="4"
                                          placeholder="@lang('ui.description')"
                                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-slate-800 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-3">
                        <button wire:click="closeNeighborhoodModal()"
                                class="w-full sm:w-auto px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            @lang('ui.cancel')
                        </button>
                        <button
                            wire:click="{{ $editing_neighborhood_id ? 'updateNeighborhood' : 'createNeighborhood' }}()"
                            class="w-full sm:w-auto px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            {{ $editing_neighborhood_id ? __('ui.update') : __('ui.create') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @script
    <script>
        const showImportAlert = (icon, message) => {
            if (typeof Swal === 'undefined' || !message) {
                return;
            }

            Swal.fire({
                icon,
                text: message,
                timer: icon === 'success' ? 2800 : 4500,
                timerProgressBar: true,
                showConfirmButton: false,
                showCloseButton: true,
                customClass: {popup: 'dark:bg-slate-700 dark:text-white shadow-2xl'},
            });
        };

        Livewire.on('success', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            showImportAlert('success', payload?.message ?? '');
        });

        Livewire.on('error', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            showImportAlert('error', payload?.message ?? '');
        });

        Livewire.on('info', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            showImportAlert('info', payload?.message ?? '');
        });

        document.addEventListener('livewire:init', () => {
            Livewire.hook('request', ({fail}) => {
                if (!fail || !fail.status) {
                    return;
                }

                const message = fail.status === 419
                    ? @js(__('ui.import_session_expired'))
                    : @js(__('ui.import_request_failed')).replace(':status', fail.status);

                showImportAlert('error', message);
            });
        });
    </script>
    @endscript
</div>
