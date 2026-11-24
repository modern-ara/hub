@php
    $countriesCount = \App\Helpers\Configs::get('countries_count', 1);
    $rootStep = $countriesCount > 1 ? 'countries' : 'provinces';
    $countriesForJs = collect($countries ?? [])
        ->map(fn($name, $id) => [
            'id' => (string) $id,
            'name' => (string) $name,
        ])
        ->values()
        ->all();
    $provincesForJs = collect($all_provinces ?? [])
        ->map(fn($province) => [
            'id' => (string) ($province['id'] ?? ''),
            'country_id' => (string) ($province['country_id'] ?? ''),
            'name' => (string) ($province['name'] ?? ''),
        ])
        ->values()
        ->all();
    $persistedSelectedCityIds = array_values(array_filter(explode('|', (string) request()->session()->get('selected_cities', ''))));
    $persistedSelectedCountryIds = array_values(array_filter(explode('|', (string) request()->session()->get('selected_country_ids', ''))));
    if (empty($persistedSelectedCountryIds) && request()->session()->get('selected_all_country') && request()->session()->has('selected_country_id')) {
        $persistedSelectedCountryIds = [(string) request()->session()->get('selected_country_id')];
    }
    $defaultCountryLabel = $countriesCount > 1
        ? 'کشور'
        : 'ایران';
    $countryNameMapForJs = collect($countries ?? [])
        ->mapWithKeys(fn($name, $id) => [(string) $id => (string) $name])
        ->toArray();
    $countryCityIdsForJs = collect($all_provinces ?? [])
        ->groupBy(fn($province) => (string) ($province['country_id'] ?? ''))
        ->mapWithKeys(fn($provinces, $countryId) => [
            $countryId => $provinces
                ->flatMap(fn($province) => $all_cities_by_province[$province['id']] ?? [])
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->values()
                ->all(),
        ])
        ->toArray();
    $persistedSelectedCountryNames = collect($persistedSelectedCountryIds)
        ->map(fn($id) => $countryNameMapForJs[(string) $id] ?? null)
        ->filter()
        ->values();
    $cityMetaForJs = collect($city_index ?? [])
        ->mapWithKeys(fn($city, $id) => [
            (string) $id => [
                'id' => (string) ($city['id'] ?? $id),
                'name' => (string) ($city['name'] ?? ''),
                'province_id' => (string) ($city['province_id'] ?? ''),
            ],
        ])
        ->toArray();
    $provinceNamesForJs = collect($province_name_map ?? [])
        ->mapWithKeys(fn($name, $id) => [(string) $id => (string) $name])
        ->toArray();
    $provinceTotalsForJs = collect($province_totals ?? [])
        ->mapWithKeys(fn($count, $id) => [(string) $id => (int) $count])
        ->toArray();
    $provinceCityIdsForJs = collect($all_cities_by_province ?? [])
        ->mapWithKeys(fn($cities, $provinceId) => [
            (string) $provinceId => collect($cities)->pluck('id')->map(fn($id) => (string) $id)->values()->all(),
        ])
        ->toArray();
@endphp

<div
    x-data="locationFilterModalState({
        rootStep: @js($rootStep),
        countriesCount: @js($countriesCount),
        countries: @js($countriesForJs),
        provinces: @js($provincesForJs),
        persistedSelectedCityIds: @js($persistedSelectedCityIds),
        persistedSelectedCountryIds: @js($persistedSelectedCountryIds),
        cityMeta: @js($cityMetaForJs),
        countryNameMap: @js($countryNameMapForJs),
        countryCityIds: @js($countryCityIdsForJs),
        defaultCountryLabel: @js($defaultCountryLabel),
        provinceNames: @js($provinceNamesForJs),
        provinceTotals: @js($provinceTotalsForJs),
        provinceCityIds: @js($provinceCityIdsForJs),
    })"
    x-effect="document.documentElement.style.overflow = show_location_filter_modal ? 'hidden' : ''; document.body.style.overflow = show_location_filter_modal ? 'hidden' : ''"
    class="relative">
    @php
        $selectedCities = collect($persistedSelectedCityIds)
            ->map(fn($id) => $city_index[(string) $id] ?? null)
            ->filter()
            ->map(fn($city) => (object) $city)
            ->values();
        $selectedProvinceGroups = collect();
        $selectedSingleCities = $selectedCities;
        $cityName = null;

        if ($selectedCities->isEmpty() && Cookie::has('city')) {
            $cookieCity = $city_index[(string) Cookie::get('city')] ?? null;
            if ($cookieCity) {
                $selectedCities = collect([(object) $cookieCity]);
                $selectedSingleCities = $selectedCities;
            }
        }

        if ($selectedCities->isNotEmpty()) {
            $groupedByProvince = $selectedCities->groupBy(fn($city) => (string) ($city->province_id ?? ''));
            $selectedProvinceGroups = $groupedByProvince->reduce(function ($items, $cities, $provinceId) use ($province_totals, $province_name_map) {
                $provinceTotal = (int) ($province_totals[$provinceId] ?? 0);
                if ($provinceTotal > 0 && $cities->count() === $provinceTotal) {
                    $items->push((object) [
                        'province_id' => $provinceId,
                        'label' => 'همه شهرهای ' . ($province_name_map[$provinceId] ?? ''),
                    ]);
                }

                return $items;
            }, collect());

            $fullProvinceIds = $selectedProvinceGroups->pluck('province_id')->map(fn($id) => (string) $id)->all();
            $selectedSingleCities = $selectedCities
                ->reject(fn($city) => in_array((string) ($city->province_id ?? ''), $fullProvinceIds, true))
                ->values();
        }

        if ($selectedCities->isEmpty() && $persistedSelectedCountryNames->isEmpty() && auth()->check() && auth()->user()->city_name) {
            $cityName = auth()->user()->city_name;
        }

        $locationSummaryItems = $selectedProvinceGroups
            ->pluck('label')
            ->concat($selectedSingleCities->pluck('name'))
            ->values();

        if ($persistedSelectedCountryNames->count() > 0) {
            $locationSummaryLabel = $persistedSelectedCountryNames->count() <= 2
                ? $persistedSelectedCountryNames->map(fn($name) => 'کل ' . $name)->join('، ')
                : $persistedSelectedCountryNames->take(2)->map(fn($name) => 'کل ' . $name)->join('، ') . ' و ' . ($persistedSelectedCountryNames->count() - 2) . ' کشور دیگر';
        } elseif ($locationSummaryItems->count() > 0) {
            $locationSummaryLabel = $locationSummaryItems->count() <= 2
                ? $locationSummaryItems->join('، ')
                : $locationSummaryItems->take(2)->join('، ') . ' و ' . ($locationSummaryItems->count() - 2) . ' مورد دیگر';
        } elseif ($cityName) {
            $locationSummaryLabel = $cityName;
        } else {
            $locationSummaryLabel = __('categories.all_cities');
        }
    @endphp

    @if($showMobileButton)
        <button
            type="button"
            @click="openModal()"
            x-show="show_search === false"
            class="{{ $compactMobile ? 'locationFilterButton md:hidden inline-flex items-center gap-1.5 h-9 px-2 text-xs text-neutral-600 dark:text-neutral-300 hover:text-neutral-900 dark:hover:text-white transition border-r border-slate-300 dark:border-slate-600' : 'locationFilterButton top-4 right-14 px-2 fixed text-neutral-500 cursor-pointer md:hidden text-neutral-900 h-10 ms-1 justify-center group align-middle flex-row items-center md:flex border-2 border-solid rounded-lg px-2 text-sm dark:border-blue-800/50 py-0 dark:text-white hover:bg-slate-500/10 dark:hover:bg-white/20 transition hover:text-white' }}">
            @if(Cookie::get('city'))
                <svg
                    class="{{ $compactMobile ? 'svg transition size-5 inline-block p-0 m-0 text-neutral-500' : 'svg transition size-6 inline-block p-0 m-0 text-blue-500/80' }}"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M20.6191 8.45C19.5691 3.83 15.5391 1.75 11.9991 1.75C11.9991 1.75 11.9991 1.75 11.9891 1.75C8.45912 1.75 4.41912 3.82 3.36912 8.44C2.19912 13.6 5.35912 17.97 8.21912 20.72C9.27912 21.74 10.6391 22.25 11.9991 22.25C13.3591 22.25 14.7191 21.74 15.7691 20.72C18.6291 17.97 21.7891 13.61 20.6191 8.45Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M11.9996 13.4602C13.7393 13.4602 15.1496 12.0499 15.1496 10.3102C15.1496 8.57046 13.7393 7.16016 11.9996 7.16016C10.2599 7.16016 8.84961 8.57046 8.84961 10.3102C8.84961 12.0499 10.2599 13.4602 11.9996 13.4602Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            @else
                <svg
                    class="{{ $compactMobile ? 'svg transition size-5 inline-block p-0 m-0 text-neutral-500' : 'svg transition size-6 inline-block p-0 m-0 text-blue-500/80' }}"
                    viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M18.8906 5.11L5.7906 18.21C3.9006 15.64 2.5406 12.36 3.3806 8.69C3.9006 6.38 5.1806 4.71 6.7606 3.61C8.3406 2.52 10.2306 2 12.0006 2C14.4406 2 17.1206 2.98 18.8906 5.11Z"
                              fill="CurrentColor"></path>
                        <path opacity="0.4"
                              d="M15.7806 20.98C14.7206 22 13.3606 22.51 12.0006 22.51C10.6406 22.51 9.28063 21.99 8.22063 20.97C7.86063 20.63 7.50063 20.25 7.14062 19.86L20.0406 6.95996C20.2906 7.49996 20.4806 8.06996 20.6206 8.69996C21.7906 13.86 18.6306 18.22 15.7806 20.98Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M21.7705 2.23006C21.4705 1.92006 20.9905 1.92006 20.6905 2.23006L15.0205 7.90006L14.3005 8.62006C13.7605 7.88006 12.9105 7.44006 12.0005 7.44006C10.4205 7.44006 9.13055 8.73006 9.13055 10.3101C9.13055 11.2101 9.57055 12.0601 10.3105 12.6101L2.23055 20.6901C1.92055 20.9901 1.92055 21.4701 2.23055 21.7701C2.38055 21.9201 2.57055 22.0001 2.77055 22.0001C2.97055 22.0001 3.16055 21.9201 3.31055 21.7701L21.7705 3.31006C22.0805 3.01006 22.0805 2.53006 21.7705 2.23006Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            @endif
            @if($compactMobile)
                <span class="max-w-20 truncate">{{ $locationSummaryLabel }}</span>
            @endif
        </button>
    @endif

    @if($showDesktopButton)
        <button
            type="button"
            x-tooltip="'@lang('categories.filter_by_location')'"
            @click="openModal()"
            x-show="show_search === false"
            class="svg locationFilterButton hidden md:block text-neutral-900 h-10 ms-1 justify-center align-middle flex-row items-center md:flex rounded-full px-2 text-sm py-0 dark:text-white transition  group hover:bg-slate-500/10 dark:hover:bg-white/20 delay-100 duration-100">
        <span class="me-1 block max-w-44 truncate text-sm">
            {{ $locationSummaryLabel }}
        </span>
            @if(Cookie::get('city'))
                <svg
                    class="svg transition size-6 inline-block p-0 m-0 text-blue-500/80"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M20.6191 8.45C19.5691 3.83 15.5391 1.75 11.9991 1.75C11.9991 1.75 11.9991 1.75 11.9891 1.75C8.45912 1.75 4.41912 3.82 3.36912 8.44C2.19912 13.6 5.35912 17.97 8.21912 20.72C9.27912 21.74 10.6391 22.25 11.9991 22.25C13.3591 22.25 14.7191 21.74 15.7691 20.72C18.6291 17.97 21.7891 13.61 20.6191 8.45Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M11.9996 13.4602C13.7393 13.4602 15.1496 12.0499 15.1496 10.3102C15.1496 8.57046 13.7393 7.16016 11.9996 7.16016C10.2599 7.16016 8.84961 8.57046 8.84961 10.3102C8.84961 12.0499 10.2599 13.4602 11.9996 13.4602Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            @else
                <svg class="svg transition size-6 inline-block p-0 m-0 text-blue-500/80" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M18.8906 5.11L5.7906 18.21C3.9006 15.64 2.5406 12.36 3.3806 8.69C3.9006 6.38 5.1806 4.71 6.7606 3.61C8.3406 2.52 10.2306 2 12.0006 2C14.4406 2 17.1206 2.98 18.8906 5.11Z"
                              fill="CurrentColor"></path>
                        <path opacity="0.4"
                              d="M15.7806 20.98C14.7206 22 13.3606 22.51 12.0006 22.51C10.6406 22.51 9.28063 21.99 8.22063 20.97C7.86063 20.63 7.50063 20.25 7.14062 19.86L20.0406 6.95996C20.2906 7.49996 20.4806 8.06996 20.6206 8.69996C21.7906 13.86 18.6306 18.22 15.7806 20.98Z"
                              fill="CurrentColor"></path>
                        <path
                            d="M21.7705 2.23006C21.4705 1.92006 20.9905 1.92006 20.6905 2.23006L15.0205 7.90006L14.3005 8.62006C13.7605 7.88006 12.9105 7.44006 12.0005 7.44006C10.4205 7.44006 9.13055 8.73006 9.13055 10.3101C9.13055 11.2101 9.57055 12.0601 10.3105 12.6101L2.23055 20.6901C1.92055 20.9901 1.92055 21.4701 2.23055 21.7701C2.38055 21.9201 2.57055 22.0001 2.77055 22.0001C2.97055 22.0001 3.16055 21.9201 3.31055 21.7701L21.7705 3.31006C22.0805 3.01006 22.0805 2.53006 21.7705 2.23006Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            @endif
        </button>
    @endif

    <template x-teleport="body">
        <div x-show="show_location_filter_modal === true" id="location_filter_modal" x-transition
             style="z-index: 9999;display: none"
             class="fixed inset-0 flex items-end justify-center p-0 md:items-center md:p-3">
            <div
                class="fixed inset-0 bg-black/40 dark:bg-black/75"></div>
            <div @click.outside="closeModal()"
                 x-transition:enter="transform transition ease-out duration-200"
                 x-transition:enter-start="translate-y-full opacity-0 md:translate-y-0 md:scale-95"
                 x-transition:enter-end="translate-y-0 opacity-100 md:scale-100"
                 x-transition:leave="transform transition ease-in duration-150"
                 x-transition:leave-start="translate-y-0 opacity-100 md:scale-100"
                 x-transition:leave-end="translate-y-full opacity-0 md:translate-y-0 md:scale-95"
                 style="z-index: 10000"
                 class="relative flex h-[88vh] w-full max-w-2xl flex-col rounded-t-2xl border border-slate-200 bg-white p-4 pt-3 shadow-2xl max-h-[88vh] overflow-hidden overscroll-contain md:h-auto md:max-h-[90vh] md:rounded-2xl md:pt-4 dark:border-slate-700 dark:bg-slate-900">
                <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-300 dark:bg-slate-600 md:hidden"></div>
                <div class="w-full max-w-2xl p-3"
                     wire:loading
                     wire:target="applyFiltersFromClient">
                    <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                         class="hds-flight-icon--animation-loading animate-spin size-24 mx-auto my-16 opacity-30">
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

                <div class="flex min-h-0 flex-1 flex-col" wire:loading.class="hidden"
                     wire:target="applyFiltersFromClient">
                    <div class="flex min-h-0 flex-1 flex-col">
                        <div class="mb-4 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-semibold text-slate-900 dark:text-slate-100">انتخاب شهر</span>
                                <button x-show="showHeaderBackButton"
                                        type="button"
                                        @click="goBackStepLocal()"
                                        class="inline-flex items-center rounded-lg border border-slate-300 px-2 py-1 text-xs text-slate-600 transition hover:bg-slate-100 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14 7L9 12L14 17" stroke="currentColor" stroke-width="1.8"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <button type="button"
                                    @click="clearLocalSelection()"
                                    class="inline-flex items-center px-1 py-1 text-sm font-medium text-blue-700 transition hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-200">
                                حذف همه
                            </button>
                        </div>

                        <div x-show="currentStepLocal === 'countries'" class="relative mb-3">
                            <input x-model.debounce.150ms="countrySearchQuery" type="text"
                                   class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pe-3 ps-10 text-right text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                                   placeholder="جستجو در کشورها">
                            <svg
                                class="pointer-events-none absolute start-3 top-1/2 size-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                                <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="1.7"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div x-show="currentStepLocal === 'provinces'" class="relative mb-3">
                            <input x-model.debounce.150ms="provinceSearchQuery" type="text"
                                   class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pe-3 ps-10 text-right text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                                   placeholder="جستجو در شهرها">
                            <svg
                                class="pointer-events-none absolute start-3 top-1/2 size-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                                <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="1.7"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div x-show="currentStepLocal === 'cities'" class="relative mb-3">
                            <input x-model.debounce.150ms="citySearchQuery" type="text"
                                   class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pe-3 ps-10 text-right text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
                                   :placeholder="currentProvinceName || 'جستجو در شهرها'">
                            <svg
                                class="pointer-events-none absolute start-3 top-1/2 size-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                                <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="1.7"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div
                            class="mb-3 flex min-h-[3.5rem] items-center gap-2 overflow-x-auto overflow-y-visible whitespace-nowrap scrollbar-hide py-3">
                            <template x-for="country in selectedCountriesLocal" :key="`country-chip-${country.id}`">
                                <button type="button"
                                        @click="toggleCountrySelectionLocal(country.id)"
                                        class="inline-flex shrink-0 items-center gap-2 rounded-full border border-blue-400 bg-blue-50 px-3 py-1.5 text-sm leading-6 text-blue-700 dark:border-blue-700 dark:bg-blue-900/20 dark:text-blue-300">
                                    <span x-text="`کل ${country.name}`"></span>
                                    <span class="text-base leading-none">×</span>
                                </button>
                            </template>
                            <div class="contents">
                                <template x-for="provinceItem in selectedProvinceGroupsLocal"
                                          :key="`group-${provinceItem.province_id}`">
                                    <button type="button"
                                            @click="removeProvinceCitiesLocal(provinceItem.province_id)"
                                            class="inline-flex shrink-0 items-center gap-2 rounded-full border border-blue-400 bg-blue-50 px-3 py-1.5 text-sm leading-6 text-blue-700 dark:border-blue-700 dark:bg-blue-900/20 dark:text-blue-300">
                                        <span x-text="provinceItem.label"></span>
                                        <span class="text-base leading-none">×</span>
                                    </button>
                                </template>
                                <template x-for="city in selectedSingleCitiesLocal" :key="`city-${city.id}`">
                                    <button type="button"
                                            @click="removeCityLocal(city.id)"
                                            class="inline-flex shrink-0 items-center gap-2 rounded-full border border-blue-400 bg-blue-50 px-3 py-1.5 text-sm leading-6 text-blue-700 dark:border-blue-700 dark:bg-blue-900/20 dark:text-blue-300">
                                        <span x-text="city.name"></span>
                                        <span class="text-base leading-none">×</span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <p x-show="!hasAnyLocalSelection" class="mb-3 text-sm text-slate-500 dark:text-slate-400">حداقل
                            یک شهر را انتخاب کنید.</p>

                        <div x-show="currentStepLocal === 'countries'"
                             class="min-h-0 flex-1 overflow-y-auto border-t border-slate-200 pe-2 dark:border-slate-700">
                            <template x-for="country in filteredCountries" :key="`country-${country.id}`">
                                <div
                                    class="flex w-full items-center border-b border-slate-200 px-3 py-3 text-right text-base text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-800">
                                    <button type="button"
                                            @click="selectCountryStep(country.id)"
                                            class="flex flex-1 items-center text-right">
                                        <span class="flex-1 truncate px-3" x-text="country.name"></span>
                                        <span class="ms-2 size-5 text-slate-400">
                                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M14 7L9 12L14 17" stroke="currentColor" stroke-width="1.8"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>
                                    <input type="checkbox"
                                           :checked="isCountrySelected(country.id)"
                                           @click.stop
                                           @change="toggleCountrySelectionLocal(country.id)"
                                           class="h-5 w-5 flex-shrink-0 cursor-pointer rounded border-slate-300 text-blue-700 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:focus:ring-blue-600">
                                </div>
                            </template>
                        </div>

                        <div x-show="currentStepLocal === 'provinces'" dir="rtl"
                             class="min-h-0 flex-1 overflow-y-auto border-t border-slate-200 dark:border-slate-700">
                            <template x-if="countriesCount > 1">
                                <button type="button"
                                        @click="goBackStepLocal()"
                                        class="flex w-full items-center border-b border-slate-200 px-3 py-3 text-right text-sm text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                    <span class="me-2 size-5 flex-shrink-0 text-slate-400">
                                        <svg class="rtl:rotate-180" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 7L9 12L14 17" stroke="currentColor" stroke-width="1.8"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="flex-1 truncate">بازگشت به لیست کشورها</span>
                                </button>
                            </template>

                            <button type="button"
                                    @click="toggleCountrySelectionLocal(currentCountryId)"
                                    class="flex w-full items-center border-b border-slate-200 px-3 py-3 text-right text-base text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-800">
                                <span
                                    class="inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded border"
                                    :class="isCountrySelected(currentCountryId) ? 'border-blue-700 bg-blue-700 text-white' : 'border-slate-300 bg-white text-transparent dark:border-slate-600 dark:bg-slate-800'">
                                    <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M16.704 5.29a1 1 0 010 1.414l-7.415 7.415a1 1 0 01-1.414 0L3.296 9.54a1 1 0 011.414-1.414l3.872 3.872 6.708-6.708a1 1 0 011.414 0z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <span class="flex-1 truncate px-3" x-text="`کل ${currentCountryName}`"></span>
                            </button>

                            <template x-for="province in filteredProvinces" :key="`province-${province.id}`">
                                <div>
                                    <button type="button"
                                            @click="selectProvinceStep(province.id)"
                                            class="flex w-full items-center border-b border-slate-200 px-3 py-3 text-right text-base text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-800">
                                        <span class="flex-1 truncate"
                                              x-text="provinceSearchQuery ? `همه شهرهای ${province.name}` : province.name"></span>
                                        <span class="ms-2 size-5 text-slate-400">
                                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M14 7L9 12L14 17" stroke="currentColor" stroke-width="1.8"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>

                                    <template x-if="provinceSearchQuery">
                                        <div>
                                            <template x-for="city in matchedCitiesForProvince(province.id)"
                                                      :key="`matched-${province.id}-${city.id}`">
                                                <label
                                                    class="flex w-full cursor-pointer items-center border-b border-slate-200 py-3 pe-7 text-right text-sm text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                                    <input type="checkbox"
                                                           :checked="isCitySelected(city.id)"
                                                           @click="toggleCityLocal(city.id)"
                                                           class="h-4 w-4 flex-shrink-0 cursor-pointer rounded border-slate-300 text-blue-700 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:focus:ring-blue-600">
                                                    <span class="flex-1 truncate px-3"
                                                          x-text="`${city.name} (${province.name})`"></span>
                                                </label>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div x-show="currentStepLocal === 'cities'"
                             class="min-h-0 flex-1 overflow-y-auto border-t border-slate-200 dark:border-slate-700">
                            <button type="button"
                                    @click="goBackStepLocal()"
                                    class="flex w-full items-center border-b border-slate-200 px-3 py-3 text-right text-base text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                <span class="me-2 size-5 flex-shrink-0 text-slate-400">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 6L16 12L10 18" stroke="currentColor" stroke-width="1.8"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="flex-1 truncate"
                                      x-text="countriesCount > 1 ? 'بازگشت به استان‌ها' : 'ایران'"></span>
                            </button>

                            <template x-if="currentProvinceName">
                                <button type="button"
                                        @click="setProvinceSelectionLocal(currentProvinceId, !isProvinceFullySelected(currentProvinceId))"
                                        class="flex w-full items-center border-b border-slate-200 py-3 pe-2 text-right text-base text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-800">
                                    <span class="flex flex-1 items-center truncate px-3">
                                        <svg class="me-2 size-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M2 14L5.23309 16.4248C5.66178 16.7463 6.26772 16.6728 6.60705 16.2581L15 6"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M9.87441 15.7802L11.603 17.163C12.4588 17.8477 13.7063 17.716 14.4003 16.8678L22.774 6.63327C23.1237 6.20582 23.0607 5.5758 22.6332 5.22607C22.2058 4.87635 21.5758 4.93935 21.226 5.36679L12.8524 15.6013L11.141 14.2322L9.87441 15.7802Z"
                                                  fill="currentColor"/>
                                        </svg>
                                        <span class="truncate" x-text="`همه شهرهای ${currentProvinceName}`"></span>
                                    </span>
                                    <span
                                        class="inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded border"
                                        :class="isProvinceFullySelected(currentProvinceId) || hasSomeProvinceSelection(currentProvinceId) ? 'border-blue-700 bg-blue-700 text-white' : 'border-slate-300 bg-white text-transparent dark:border-slate-600 dark:bg-slate-800'">
                                        <template x-if="isProvinceFullySelected(currentProvinceId)">
                                            <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                      d="M16.704 5.29a1 1 0 010 1.414l-7.415 7.415a1 1 0 01-1.414 0L3.296 9.54a1 1 0 011.414-1.414l3.872 3.872 6.708-6.708a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                        </template>
                                        <template
                                            x-if="!isProvinceFullySelected(currentProvinceId) && hasSomeProvinceSelection(currentProvinceId)">
                                            <span class="h-0.5 w-2.5 rounded-full bg-white"></span>
                                        </template>
                                    </span>
                                </button>
                            </template>

                            <template x-for="city in filteredCurrentProvinceCities" :key="`city-row-${city.id}`">
                                <label
                                    class="flex w-full cursor-pointer items-center border-b border-slate-200 py-3 pe-2 text-right text-base text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-800">
                                    <span class="flex-1 truncate px-3" x-text="city.name"></span>
                                    <input type="checkbox"
                                           :checked="isCitySelected(city.id)"
                                           @click="toggleCityLocal(city.id)"
                                           class="h-5 w-5 flex-shrink-0 cursor-pointer rounded border-slate-300 text-blue-700 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:focus:ring-blue-600">
                                </label>
                            </template>
                        </div>

                        <div
                            class="mt-3 border-t border-slate-200 bg-white/95 px-1 pt-3 backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900/95">
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="closeModal()"
                                        class="w-1/2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-center text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                    انصراف
                                </button>
                                <button type="button"
                                        @click="applyLocalSelection()"
                                        :disabled="!hasPendingChangesLocal"
                                        class="w-1/2 rounded-lg px-4 py-2.5 text-center text-sm font-medium text-white transition"
                                        :class="!hasPendingChangesLocal ? 'bg-slate-300 cursor-not-allowed opacity-70 dark:bg-slate-700' : 'bg-blue-700 hover:bg-blue-800'">
                                    تایید
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    window.locationFilterModalState = function (config) {
        return {
            show_location_filter_modal: false,
            rootStep: config.rootStep || 'provinces',
            countriesCount: Number(config.countriesCount || 1),
            countries: config.countries || [],
            provinces: config.provinces || [],
            persistedSelectedCityIds: [],
            persistedSelectedCountryIds: [],
            initialSelectedCityIds: [],
            initialSelectedCountryIds: [],
            selectedCityIdsLocal: [],
            selectedCountryIdsLocal: [],
            currentStepLocal: config.rootStep || 'provinces',
            selectedCountryId: '',
            selectedProvinceId: '',
            countrySearchQuery: '',
            provinceSearchQuery: '',
            citySearchQuery: '',
            countryNameMap: config.countryNameMap || {},
            countryCityIds: config.countryCityIds || {},
            defaultCountryLabel: config.defaultCountryLabel || 'ایران',
            cityMeta: config.cityMeta || {},
            provinceNames: config.provinceNames || {},
            provinceTotals: config.provinceTotals || {},
            provinceCityIds: config.provinceCityIds || {},
            wireId: null,

            init() {
                this.persistedSelectedCityIds = this.normalizeIds(config.persistedSelectedCityIds || []);
                this.persistedSelectedCountryIds = this.normalizeIds(config.persistedSelectedCountryIds || []);
                this.resetToPersisted();
                this.resetLocalUiState();
                var livewireRoot = this.$root && this.$root.closest ? this.$root.closest('[wire\\:id]') : null;
                this.wireId = livewireRoot ? livewireRoot.getAttribute('wire:id') : null;
                window.addEventListener('open-location-filter-modal', () => {
                    this.openModal();
                });
            },

            openModal() {
                this.resetToPersisted();
                this.resetLocalUiState();
                this.show_location_filter_modal = true;
            },

            closeModal() {
                this.show_location_filter_modal = false;
                this.resetLocalUiState();
            },

            resetLocalUiState() {
                this.currentStepLocal = this.rootStep;
                this.selectedCountryId = '';
                this.selectedProvinceId = '';
                this.countrySearchQuery = '';
                this.provinceSearchQuery = '';
                this.citySearchQuery = '';
            },

            resetToPersisted() {
                this.initialSelectedCityIds = this.normalizeIds(this.persistedSelectedCityIds);
                this.initialSelectedCountryIds = this.normalizeIds(this.persistedSelectedCountryIds);
                this.selectedCityIdsLocal = this.normalizeIds(this.persistedSelectedCityIds);
                this.selectedCountryIdsLocal = this.normalizeIds(this.persistedSelectedCountryIds);
            },

            normalizeText(value) {
                return (value || '')
                    .toString()
                    .toLowerCase()
                    .replace(/ك/g, 'ک')
                    .replace(/ي/g, 'ی')
                    .replace(/\s+/g, ' ')
                    .trim();
            },

            normalizeIds(ids) {
                return Array.from(new Set((ids || []).map(function (id) {
                    return String(id);
                }).filter(Boolean))).sort(function (a, b) {
                    return Number(a) - Number(b);
                });
            },

            get showHeaderBackButton() {
                return this.currentStepLocal === 'provinces' && this.countriesCount > 1;
            },

            get hasAnyLocalSelection() {
                return this.selectedCountryIdsLocal.length > 0 || this.selectedCityIdsLocal.length > 0;
            },

            get hasPendingChangesLocal() {
                return JSON.stringify(this.normalizeIds(this.selectedCountryIdsLocal)) !== JSON.stringify(this.initialSelectedCountryIds)
                    || JSON.stringify(this.normalizeIds(this.selectedCityIdsLocal)) !== JSON.stringify(this.initialSelectedCityIds);
            },

            get filteredCountries() {
                var query = this.normalizeText(this.countrySearchQuery);
                if (!query) {
                    return this.countries;
                }

                return this.countries.filter((country) => this.normalizeText(country.name).includes(query));
            },

            get filteredProvinces() {
                var selectedCountryId = String(this.selectedCountryId || '');
                var provinces = this.provinces.filter((province) => {
                    if (this.countriesCount > 1) {
                        return selectedCountryId !== '' && String(province.country_id || '') === selectedCountryId;
                    }

                    return true;
                });

                var query = this.normalizeText(this.provinceSearchQuery);
                if (!query) {
                    return provinces;
                }

                return provinces.filter((province) => {
                    if (this.normalizeText(province.name).includes(query)) {
                        return true;
                    }

                    return this.getProvinceCities(province.id).some((city) => this.normalizeText(city.name).includes(query));
                });
            },

            get currentProvinceId() {
                return String(this.selectedProvinceId || '');
            },

            get currentCountryId() {
                if (String(this.selectedCountryId || '') !== '') {
                    return String(this.selectedCountryId);
                }

                if (this.countriesCount === 1 && this.countries.length > 0) {
                    return String(this.countries[0].id || '');
                }

                return '';
            },

            get currentCountryName() {
                var countryId = this.currentCountryId;
                return this.countryNameMap[countryId] || this.defaultCountryLabel;
            },

            get currentProvinceName() {
                return this.provinceNames[this.currentProvinceId] || '';
            },

            get filteredCurrentProvinceCities() {
                var cities = this.getProvinceCities(this.currentProvinceId);
                var query = this.normalizeText(this.citySearchQuery);
                if (!query) {
                    return cities;
                }

                return cities.filter((city) => this.normalizeText(city.name).includes(query));
            },

            get selectedCountriesLocal() {
                return this.selectedCountryIdsLocal.map((id) => ({
                    id: String(id),
                    name: this.countryNameMap[String(id)] || this.defaultCountryLabel,
                }));
            },

            get selectedProvinceGroupsLocal() {
                var selectedCountryIds = new Set(this.selectedCountryIdsLocal.map(function (id) {
                    return String(id);
                }));
                var grouped = {};
                this.selectedCityIdsLocal.forEach((id) => {
                    var city = this.cityMeta[id];
                    if (!city || !city.province_id) {
                        return;
                    }

                    var provinceId = String(city.province_id);
                    var province = this.provinces.find(function (item) {
                        return String(item.id) === provinceId;
                    });
                    if (province && selectedCountryIds.has(String(province.country_id || ''))) {
                        return;
                    }

                    grouped[provinceId] = grouped[provinceId] || [];
                    grouped[provinceId].push(id);
                });

                return Object.keys(grouped).reduce((items, provinceId) => {
                    var provinceTotal = Number(this.provinceTotals[provinceId] || 0);
                    if (provinceTotal > 0 && grouped[provinceId].length === provinceTotal) {
                        items.push({
                            province_id: provinceId,
                            label: 'همه شهرهای ' + (this.provinceNames[provinceId] || ''),
                        });
                    }

                    return items;
                }, []);
            },

            get selectedSingleCitiesLocal() {
                var fullProvinceIds = new Set(this.selectedProvinceGroupsLocal.map(function (item) {
                    return String(item.province_id);
                }));
                var selectedCountryIds = new Set(this.selectedCountryIdsLocal.map(function (id) {
                    return String(id);
                }));

                return this.selectedCityIdsLocal.reduce((items, id) => {
                    var city = this.cityMeta[id];
                    if (!city || fullProvinceIds.has(String(city.province_id))) {
                        return items;
                    }

                    var province = this.provinces.find(function (item) {
                        return String(item.id) === String(city.province_id || '');
                    });
                    if (province && selectedCountryIds.has(String(province.country_id || ''))) {
                        return items;
                    }

                    items.push({
                        id: id,
                        name: city.name || '',
                        province_id: String(city.province_id || ''),
                    });

                    return items;
                }, []);
            },

            getProvinceCities(provinceId) {
                var provinceIds = this.provinceCityIds[String(provinceId)] || [];
                return provinceIds.map((id) => this.cityMeta[String(id)]).filter(Boolean);
            },

            matchedCitiesForProvince(provinceId) {
                var query = this.normalizeText(this.provinceSearchQuery);
                if (!query) {
                    return [];
                }

                return this.getProvinceCities(provinceId).filter((city) => this.normalizeText(city.name).includes(query));
            },

            selectCountryStep(countryId) {
                this.selectedCountryId = String(countryId);
                this.selectedProvinceId = '';
                this.provinceSearchQuery = '';
                this.citySearchQuery = '';
                this.currentStepLocal = 'provinces';
            },

            selectProvinceStep(provinceId) {
                this.selectedProvinceId = String(provinceId);
                this.citySearchQuery = '';
                this.currentStepLocal = 'cities';
            },

            goBackStepLocal() {
                if (this.currentStepLocal === 'cities') {
                    this.selectedProvinceId = '';
                    this.citySearchQuery = '';
                    this.currentStepLocal = 'provinces';
                    return;
                }

                if (this.currentStepLocal === 'provinces' && this.countriesCount > 1) {
                    this.selectedCountryId = '';
                    this.selectedProvinceId = '';
                    this.provinceSearchQuery = '';
                    this.currentStepLocal = 'countries';
                }
            },

            isCitySelected(cityId) {
                return this.selectedCityIdsLocal.includes(String(cityId));
            },

            isCountrySelected(countryId) {
                return this.selectedCountryIdsLocal.includes(String(countryId));
            },

            hasSomeProvinceSelection(provinceId) {
                return this.countSelectedInProvince(provinceId) > 0;
            },

            isProvinceFullySelected(provinceId) {
                var normalizedProvinceId = String(provinceId);
                var province = this.provinces.find(function (item) {
                    return String(item.id) === normalizedProvinceId;
                });
                if (province && this.isCountrySelected(province.country_id)) {
                    return true;
                }

                var provinceTotal = Number(this.provinceTotals[normalizedProvinceId] || 0);
                return provinceTotal > 0 && this.countSelectedInProvince(normalizedProvinceId) === provinceTotal;
            },

            countSelectedInProvince(provinceId) {
                var normalizedProvinceId = String(provinceId);
                var province = this.provinces.find(function (item) {
                    return String(item.id) === normalizedProvinceId;
                });
                if (province && this.isCountrySelected(province.country_id)) {
                    return Number(this.provinceTotals[normalizedProvinceId] || 0);
                }

                return this.selectedCityIdsLocal.filter((id) => {
                    var cityMeta = this.cityMeta[id] || null;
                    return String(cityMeta ? cityMeta.province_id : '') === normalizedProvinceId;
                }).length;
            },

            clearLocalSelection() {
                this.selectedCityIdsLocal = [];
                this.selectedCountryIdsLocal = [];
                this.selectedCountryId = '';
                this.selectedProvinceId = '';
                this.countrySearchQuery = '';
                this.provinceSearchQuery = '';
                this.citySearchQuery = '';
                this.currentStepLocal = this.rootStep;
            },

            removeCityLocal(cityId) {
                var normalizedCityId = String(cityId);
                this.selectedCityIdsLocal = this.selectedCityIdsLocal.filter(function (id) {
                    return id !== normalizedCityId;
                });
            },

            getCountryIdForCity(cityId) {
                var normalizedCityId = String(cityId);
                var city = this.cityMeta[normalizedCityId];
                if (!city) {
                    return '';
                }

                var provinceId = String(city.province_id || '');
                var province = this.provinces.find(function (item) {
                    return String(item.id) === provinceId;
                });

                return province ? String(province.country_id || '') : '';
            },

            toggleCityLocal(cityId) {
                var normalizedCityId = String(cityId);
                var cityCountryId = this.getCountryIdForCity(normalizedCityId);

                if (cityCountryId && this.selectedCountryIdsLocal.includes(cityCountryId)) {
                    this.selectedCountryIdsLocal = this.selectedCountryIdsLocal.filter(function (id) {
                        return id !== cityCountryId;
                    });
                }

                if (this.selectedCityIdsLocal.includes(normalizedCityId)) {
                    this.removeCityLocal(normalizedCityId);
                    return;
                }

                this.selectedCityIdsLocal = this.normalizeIds(this.selectedCityIdsLocal.concat([normalizedCityId]));
            },

            setProvinceSelectionLocal(provinceId, shouldSelect) {
                var normalizedProvinceId = String(provinceId);
                var provinceCityIds = (this.provinceCityIds[normalizedProvinceId] || []).map(function (id) {
                    return String(id);
                });

                if (shouldSelect) {
                    this.selectedCityIdsLocal = this.normalizeIds(this.selectedCityIdsLocal.concat(provinceCityIds));
                    return;
                }

                var provinceCityIdSet = new Set(provinceCityIds);
                this.selectedCityIdsLocal = this.selectedCityIdsLocal.filter(function (id) {
                    return !provinceCityIdSet.has(id);
                });
            },

            removeProvinceCitiesLocal(provinceId) {
                this.setProvinceSelectionLocal(provinceId, false);
            },

            toggleCountrySelectionLocal(countryId) {
                var normalizedCountryId = String(countryId || '');
                if (!normalizedCountryId) {
                    return;
                }

                if (this.selectedCountryIdsLocal.includes(normalizedCountryId)) {
                    this.selectedCountryIdsLocal = this.selectedCountryIdsLocal.filter(function (id) {
                        return id !== normalizedCountryId;
                    });
                    return;
                }

                this.selectedCountryIdsLocal = this.normalizeIds(this.selectedCountryIdsLocal.concat([normalizedCountryId]));
                var countryCityIdSet = new Set((this.countryCityIds[normalizedCountryId] || []).map(function (id) {
                    return String(id);
                }));
                this.selectedCityIdsLocal = this.selectedCityIdsLocal.filter(function (id) {
                    return !countryCityIdSet.has(String(id));
                });
            },

            applyLocalSelection() {
                if (!this.hasPendingChangesLocal) {
                    return;
                }

                var fullySelectedProvinceId = '';
                if (this.currentStepLocal === 'cities'
                    && this.currentProvinceId
                    && this.selectedProvinceGroupsLocal.length === 1
                    && this.selectedSingleCitiesLocal.length === 0
                    && this.isProvinceFullySelected(this.currentProvinceId)
                ) {
                    fullySelectedProvinceId = String(this.currentProvinceId);
                }

                var livewireInstance = this.wireId && window.Livewire ? window.Livewire.find(this.wireId) : null;
                if (livewireInstance && typeof livewireInstance.call === 'function') {
                    livewireInstance.call('applyFiltersFromClient', this.selectedCityIdsLocal, this.selectedCountryIdsLocal, fullySelectedProvinceId);
                    return;
                }

                if (this.$wire && typeof this.$wire.applyFiltersFromClient === 'function') {
                    this.$wire.applyFiltersFromClient(this.selectedCityIdsLocal, this.selectedCountryIdsLocal, fullySelectedProvinceId);
                }
            },
        };
    };

    (function () {
        if (typeof window.locationFilterModalSearch === 'function') {
            return;
        }

        function normalizeText(value) {
            return (value || '')
                .toString()
                .toLowerCase()
                .replace(/ك/g, 'ک')
                .replace(/ي/g, 'ی')
                .replace(/\s+/g, ' ')
                .trim();
        }

        window.locationFilterModalSearch = function (inputEl) {
            var input = inputEl && inputEl.nodeType === 1 ? inputEl : null;
            if (!input) {
                return;
            }

            var container = input.closest('[data-modal-search-container]');
            if (!container) {
                return;
            }

            var itemsContainer = container.querySelector('[data-modal-items]');
            if (!itemsContainer) {
                return;
            }

            var query = normalizeText(input.value);
            Array.prototype.forEach.call(itemsContainer.children, function (item) {
                var itemText = normalizeText(item.textContent);
                item.style.display = query === '' || itemText.indexOf(query) !== -1 ? '' : 'none';
            });
        };

        window.locationFilterModalReset = function (triggerEl) {
            var trigger = triggerEl && triggerEl.nodeType === 1 ? triggerEl : null;
            if (!trigger) {
                return;
            }

            var container = trigger.closest('[data-modal-search-container]');
            if (!container) {
                return;
            }

            var input = container.querySelector('[data-modal-search-input]');
            var itemsContainer = container.querySelector('[data-modal-items]');

            if (input) {
                input.value = '';
            }

            if (itemsContainer) {
                itemsContainer.scrollTop = 0;
                Array.prototype.forEach.call(itemsContainer.children, function (item) {
                    item.style.display = '';
                });
            }
        };
    })();
</script>
