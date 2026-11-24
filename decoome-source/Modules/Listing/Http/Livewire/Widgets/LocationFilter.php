<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use App\Helpers\Configs;
use App\Helpers\CountryUrl;
use App\Models\City;
use App\Models\State;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Modules\Listing\App\Models\MainCategory;

class LocationFilter extends Component
{
    public bool $compactMobile = false;

    public bool $showMobileButton = true;

    public bool $showDesktopButton = true;

    public $currentStep;

    public $selected_country_id = null;

    public $selected_country_ids = [];

    public $selected_province_id = null;

    #[Locked]
    public $countries = [];

    #[Locked]
    public $provinces = [];

    #[Locked]
    public $cities = [];

    #[Locked]
    public $all_provinces = [];

    #[Locked]
    public $all_cities_by_province = [];

    #[Locked]
    public $city_index = [];

    #[Locked]
    public $province_name_map = [];

    #[Locked]
    public $province_totals = [];

    public $selected_cities = [];

    public $province_search = '';

    #[Locked]
    public $user_cities = [];

    public $initial_selected_cities = [];

    public $initial_selected_country_ids = [];

    public $hasPendingChanges = false;

    protected $listeners = [];

    public function mount($compactMobile = false, $showMobileButton = true, $showDesktopButton = true)
    {
        $this->compactMobile = (bool) $compactMobile;
        $this->showMobileButton = (bool) $showMobileButton;
        $this->showDesktopButton = (bool) $showDesktopButton;
    }

    public function placeholder()
    {
        return view('listing::livewire.widgets.location-filter_place_holder');
    }

    public function render()
    {
        $this->ensureFilterDataLoaded();
        $this->countries = collect(Cache::remember('location_filter:countries:v1', now()->addHour(), function () {
            return DB::table('countries')
                ->selectRaw('id, COALESCE(localName, name) as display_name')
                ->orderBy('name')
                ->pluck('display_name', 'id')
                ->toArray();
        }));

        return view('listing::livewire.widgets.location-filter');
    }

    public function init()
    {
        $this->ensureFilterDataLoaded();
        $this->goToRootStep();
        $this->province_search = '';
        $this->hydrateSelectionsFromSession();
        $this->setInitialSelections();
    }

    public function select_country($id)
    {
        $this->selected_country_id = $id;
        $this->province_search = '';
        $this->currentStep = 'provinces';
        $this->provinces = [];
        $this->cities = [];
    }

    public function select_province($id)
    {
        $this->selected_province_id = (int) $id;
        $this->currentStep = 'cities';
        $this->cities = collect($this->all_cities_by_province[$this->selected_province_id] ?? []);

        $this->syncPendingChanges();
    }

    public function toggle_city($cityId)
    {
        $cityId = (string) $cityId;
        if (in_array($cityId, $this->selected_cities, true)) {
            $this->selected_cities = array_values(array_filter($this->selected_cities, fn ($id) => $id !== $cityId));
        } else {
            $this->selected_cities[] = $cityId;
        }

        $this->syncPendingChanges();
    }

    public function removeCity($cityId = null)
    {
        if ($cityId === null) {
            $this->selected_cities = [];
            $this->selected_country_ids = [];
        } else {
            $cityId = (string) $cityId;
            $this->selected_cities = array_values(array_filter($this->selected_cities, fn ($id) => $id !== $cityId));
        }

        $this->syncPendingChanges();
    }

    public function removeNeighborhood($id)
    {
        // Neighborhood filtering is disabled.
    }

    public function selectAllCities($shouldSelect)
    {
        $currentProvinceCityIds = $this->cities->pluck('id')->map(fn ($id) => (string) $id)->toArray();

        if ($shouldSelect) {
            $this->selected_cities = $this->normalizeSelection(array_merge(
                $this->selected_cities,
                $currentProvinceCityIds
            ));
        } else {
            $this->selected_cities = array_values(array_diff($this->selected_cities, $currentProvinceCityIds));
        }
        $this->syncPendingChanges();
    }

    public function removeProvinceCities($provinceId)
    {
        $provinceCityIds = collect($this->all_cities_by_province[(int) $provinceId] ?? [])->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->selected_cities = array_values(array_diff($this->selected_cities, $provinceCityIds));
        $this->syncPendingChanges();
    }

    public function selectProvinceCities($provinceId, $shouldSelect)
    {
        $provinceCityIds = collect($this->all_cities_by_province[(int) $provinceId] ?? [])->pluck('id')->map(fn ($id) => (string) $id)->toArray();

        if ($shouldSelect) {
            $this->selected_cities = $this->normalizeSelection(array_merge($this->selected_cities, $provinceCityIds));
        } else {
            $this->selected_cities = array_values(array_diff($this->selected_cities, $provinceCityIds));
        }

        $this->syncPendingChanges();
    }

    public function clearLocationFilters()
    {
        // Keep changes local until user confirms with applyFilters().
        $this->selected_cities = [];
        $this->selected_country_ids = [];
        $this->province_search = '';
        $this->syncPendingChanges();
    }

    public function applyFilters()
    {
        $provinceId = $this->resolveFullySelectedProvinceId();
        $this->persistLocationFilters($provinceId);
        $this->goToRootStep();
        $this->setInitialSelections();
        $this->js('show_location_filter_modal = false');
        $this->js($this->buildRedirectJs());
    }

    protected function resolveFullySelectedProvinceId(): ?int
    {
        if (empty($this->selected_cities) || ! is_array($this->selected_cities)) {
            return null;
        }

        $cityIds = array_values(array_unique(array_filter($this->selected_cities, fn ($id) => ctype_digit((string) $id))));
        if (empty($cityIds)) {
            return null;
        }

        $provinceIds = City::query()
            ->whereIn('id', $cityIds)
            ->pluck('province_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (count($provinceIds) !== 1) {
            return null;
        }

        $provinceId = (int) $provinceIds[0];
        $totalInProvince = City::query()->where('province_id', $provinceId)->count();
        if ($totalInProvince > 0 && $totalInProvince === count($cityIds)) {
            return $provinceId;
        }

        return null;
    }

    public function applyFiltersFromClient($selectedCities = [], $selectedCountryIds = [], $selectedProvinceId = null)
    {
        $this->selected_cities = $this->normalizeSelection(is_array($selectedCities) ? $selectedCities : []);
        $this->selected_country_ids = $this->normalizeSelection(is_array($selectedCountryIds) ? $selectedCountryIds : []);
        $this->selected_country_id = $this->selected_country_ids[0] ?? null;

        $this->syncPendingChanges();

        $provinceId = null;
        if ($selectedProvinceId !== null && ctype_digit((string) $selectedProvinceId)) {
            $candidateProvinceId = (int) $selectedProvinceId;
            $provinceCityIds = $this->normalizeSelection(City::query()
                ->where('province_id', $candidateProvinceId)
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all());

            if ($provinceCityIds === $this->selected_cities) {
                $provinceId = $candidateProvinceId;
            } else {
                $provinceId = $this->resolveFullySelectedProvinceId();
            }
        } else {
            $provinceId = $this->resolveFullySelectedProvinceId();
        }

        $this->persistLocationFilters($provinceId);
        $this->goToRootStep();
        $this->setInitialSelections();
        $this->js('show_location_filter_modal = false');
        $this->js($this->buildRedirectJs());
    }

    public function show_all_ads()
    {
        $this->clearPreviousLocationFilters();
        $this->selected_cities = [];
        $this->selected_country_ids = [];
        $this->js('show_location_filter_modal = false');
        $this->js($this->buildRedirectJs());
    }

    protected function buildRedirectJs(): string
    {
        // Livewire requests hit the /livewire endpoint; we need the real page URL.
        $sourceUrl = (string) (request()->headers->get('referer') ?: request()->fullUrl());
        $path = (string) parse_url($sourceUrl, PHP_URL_PATH);
        if ($path === '') {
            $path = '/';
        }

        $normalizedPath = rtrim($path, '/');
        if ($normalizedPath === '') {
            $normalizedPath = '/';
        }

        $hasActiveLocationFilter = ! empty($this->selected_cities)
            || ! empty($this->selected_country_ids)
            || request()->session()->has('selected_province_id');

        if (! $hasActiveLocationFilter && $this->isLocationHomePath($normalizedPath)) {
            return "window.location.assign('/');";
        }

        // Outside archive pages, keep location filtering in the session.
        // City-specific URLs require a main category: /c/{city}/{MainCategory}.
        if (! str_starts_with($normalizedPath, '/c/')) {
            if (! $hasActiveLocationFilter) {
                return 'window.location.reload();';
            }

            if (count($this->selected_cities) > 1) {
                return 'window.location.assign('.json_encode($this->buildMultiCityLocationTarget()).');';
            }

            return "window.location.assign('/');";
        }

        $countriesCount = (int) Configs::get('countries_count', 1);
        $selectedProvinceId = request()->session()->get('selected_province_id');

        if (count($this->selected_cities) === 1) {
            $cityId = (string) $this->selected_cities[0];
            $citySlug = (string) (City::query()->whereKey($cityId)->value('slug') ?? '');
            if ($citySlug === '') {
                return 'window.location.reload();';
            }

            $parts = array_values(array_filter(explode('/', trim($normalizedPath, '/'))));
            $locationHomeTarget = '/c/city/'.$citySlug;
            $isLocationHome = (count($parts) === 3 && ($parts[1] ?? null) === 'city'
                    && City::query()->where('slug', (string) $parts[2])->exists())
                || (isset($parts[1])
                    && City::query()->where('slug', (string) $parts[1])->exists()
                    && (
                        count($parts) === 2
                        || (count($parts) === 3 && ($parts[2] ?? null) === 'home')
                    ));

            if ($isLocationHome) {
                return 'window.location.assign('.json_encode($locationHomeTarget).');';
            }

            // If the current URL is already /c/{city}/..., replace the city segment.
            // To avoid collisions (city slug == main-category slug), verify both city and main-category slugs exist.
            $isAlreadyCityUrl = isset($parts[1], $parts[2])
                && MainCategory::query()->where('slug', (string) $parts[2])->exists();

            $isCategoryArchiveUrl = isset($parts[1])
                && MainCategory::query()->where('slug', (string) $parts[1])->exists();

            if (! $isAlreadyCityUrl && ! $isCategoryArchiveUrl) {
                return 'window.location.assign('.json_encode($locationHomeTarget).');';
            }

            $rest = implode('/', array_slice($parts, $isAlreadyCityUrl ? 2 : 1));

            if ($rest === '') {
                return 'window.location.assign('.json_encode($locationHomeTarget).');';
            }

            $target = '/c/'.$citySlug.($rest ? '/'.$rest : '');

            return 'window.location.assign('.json_encode($target).');';
        }

        if (count($this->selected_cities) > 1) {
            // Multi-city: don't write cities into URL.
            // If currently on /c/{city}/..., strip city segment so session-based filtering applies.
            $parts = array_values(array_filter(explode('/', trim($normalizedPath, '/'))));
            $isAlreadyCityUrl = isset($parts[1], $parts[2])
                && MainCategory::query()->where('slug', (string) $parts[2])->exists();

            if ($selectedProvinceId) {
                $stateSlug = (string) (State::query()->whereKey((int) $selectedProvinceId)->value('slug') ?? '');
                if ($stateSlug !== '') {
                    $restSegments = [];
                    if (isset($parts[1]) && $this->isCountryArchiveToken((string) $parts[1])) {
                        $restSegments = array_slice($parts, 2);
                    } elseif (isset($parts[1]) && str_ends_with((string) $parts[1], '-province')) {
                        $restSegments = array_slice($parts, 2);
                    } elseif ($isAlreadyCityUrl) {
                        $restSegments = array_slice($parts, 2);
                    } else {
                        $restSegments = array_slice($parts, 1);
                    }

                    $rest = implode('/', $restSegments);
                    $target = '/c/'.$stateSlug.'-province'.($rest ? '/'.$rest : '');

                    return 'window.location.assign('.json_encode($target).');';
                }
            }

            if ($countriesCount <= 1 || count($this->selected_country_ids) > 0) {
                $restSegments = [];
                if (isset($parts[1]) && $this->isCountryArchiveToken((string) $parts[1])) {
                    $restSegments = array_slice($parts, 2);
                } elseif (isset($parts[1]) && str_ends_with((string) $parts[1], '-province')) {
                    $restSegments = array_slice($parts, 2);
                } elseif ($isAlreadyCityUrl) {
                    $restSegments = array_slice($parts, 2);
                } else {
                    $restSegments = array_slice($parts, 1);
                }

                $rest = implode('/', $restSegments);
                $target = '/c/'.($rest ? $rest : '');

                return 'window.location.assign('.json_encode($this->withSelectedCitiesQuery($target)).');';
            }

            if ($isAlreadyCityUrl) {
                $target = '/'.implode('/', array_merge(['c'], array_slice($parts, 2)));

                return 'window.location.assign('.json_encode($this->withSelectedCitiesQuery($target)).');';
            }

            return 'window.location.assign('.json_encode($this->withSelectedCitiesQuery('/c/')).');';
        }

        // No explicit city selection. Keep archive path, remove cities query.
        $parts = array_values(array_filter(explode('/', trim($normalizedPath, '/'))));
        $isAlreadyCityUrl = isset($parts[1], $parts[2])
            && MainCategory::query()->where('slug', (string) $parts[2])->exists();

        if ($isAlreadyCityUrl) {
            $target = '/'.implode('/', array_merge(['c'], array_slice($parts, 2)));

            return 'window.location.assign('.json_encode($target).');';
        }

        if ($selectedProvinceId) {
            $stateSlug = (string) (State::query()->whereKey((int) $selectedProvinceId)->value('slug') ?? '');
            if ($stateSlug !== '') {
                $restSegments = [];
                if (isset($parts[1]) && $this->isCountryArchiveToken((string) $parts[1])) {
                    $restSegments = array_slice($parts, 2);
                } elseif (isset($parts[1]) && str_ends_with((string) $parts[1], '-province')) {
                    $restSegments = array_slice($parts, 2);
                } elseif ($isAlreadyCityUrl) {
                    $restSegments = array_slice($parts, 2);
                } else {
                    $restSegments = array_slice($parts, 1);
                }

                $rest = implode('/', $restSegments);
                $target = '/c/'.$stateSlug.'-province'.($rest ? '/'.$rest : '');

                return 'window.location.assign('.json_encode($target).');';
            }
        }

        if ($countriesCount <= 1 || count($this->selected_country_ids) > 0) {
            $restSegments = [];
            if (isset($parts[1]) && $this->isCountryArchiveToken((string) $parts[1])) {
                $restSegments = array_slice($parts, 2);
            } elseif (isset($parts[1]) && str_ends_with((string) $parts[1], '-province')) {
                $restSegments = array_slice($parts, 2);
            } elseif ($isAlreadyCityUrl) {
                $restSegments = array_slice($parts, 2);
            } else {
                $restSegments = array_slice($parts, 1);
            }

            $rest = implode('/', $restSegments);
            $target = $this->buildCountryTarget($rest);

            return 'window.location.assign('.json_encode($target).');';
        }

        return 'window.location.assign('.json_encode($this->buildEverywhereTarget($parts, $countriesCount)).');';
    }

    protected function buildEverywhereTarget(array $parts, ?int $countriesCount = null): string
    {
        $isAlreadyCityUrl = isset($parts[1], $parts[2])
            && MainCategory::query()->where('slug', (string) $parts[2])->exists();

        if (isset($parts[1]) && $this->isCountryArchiveToken((string) $parts[1])) {
            $restSegments = array_slice($parts, 2);
        } elseif (isset($parts[1]) && str_ends_with((string) $parts[1], '-province')) {
            $restSegments = array_slice($parts, 2);
        } elseif ($isAlreadyCityUrl) {
            $restSegments = array_slice($parts, 2);
        } else {
            $restSegments = array_slice($parts, 1);
        }

        $rest = implode('/', $restSegments);

        if (($countriesCount ?? (int) Configs::get('countries_count', 1)) <= 1) {
            return $this->buildCountryTarget($rest);
        }

        return '/c/everwhere'.($rest ? '/'.$rest : '');
    }

    protected function buildCountryTarget(string $rest = ''): string
    {
        return '/c/'.CountryUrl::singleCountrySlug().($rest ? '/'.$rest : '');
    }

    protected function buildMultiCityLocationTarget(): string
    {
        $provinceId = request()->session()->get('selected_province_id');
        if ($provinceId && ($stateSlug = State::query()->whereKey((int) $provinceId)->value('slug'))) {
            return '/c/'.$stateSlug.'-province';
        }

        return $this->withSelectedCitiesQuery('/c/');
    }

    protected function withSelectedCitiesQuery(string $target): string
    {
        $cityIds = array_values(array_filter(
            $this->selected_cities,
            fn ($id) => ctype_digit((string) $id)
        ));

        if (count($cityIds) <= 1) {
            return $target;
        }

        $citySlugs = City::query()
            ->whereIn('id', $cityIds)
            ->orderBy('id')
            ->pluck('slug')
            ->filter()
            ->all();

        if (count($citySlugs) <= 1) {
            return $target;
        }

        return $target.(str_contains($target, '?') ? '&' : '?').'cities='.implode(',', $citySlugs);
    }

    protected function isCountryArchiveToken(string $token): bool
    {
        return $token === 'everwhere' || CountryUrl::isCountryToken($token);
    }

    protected function isLocationHomePath(string $path): bool
    {
        if ($path === '/c') {
            return true;
        }

        $parts = array_values(array_filter(explode('/', trim($path, '/'))));
        if (($parts[0] ?? null) !== 'c') {
            return false;
        }

        if (count($parts) === 3 && ($parts[1] ?? null) === 'city') {
            return City::query()->where('slug', (string) $parts[2])->exists();
        }

        if (count($parts) !== 2) {
            return false;
        }

        return $this->isCountryArchiveToken((string) $parts[1])
            || str_ends_with((string) $parts[1], '-province');
    }

    public function backToProvinces()
    {
        $this->currentStep = 'provinces';
        $this->selected_province_id = null;
        $this->cities = [];
    }

    public function backToCountries()
    {
        $this->currentStep = 'countries';
        $this->selected_country_id = null;
        $this->selected_province_id = null;
        $this->province_search = '';
        $this->provinces = [];
        $this->cities = [];
    }

    public function backToCities()
    {
        $this->currentStep = 'cities';
    }

    public function goBackStep()
    {
        if ($this->currentStep === 'cities') {
            $this->backToProvinces();

            return;
        }

        if ($this->currentStep === 'provinces' && Configs::get('countries_count', 1) > 1) {
            $this->backToCountries();
        }
    }

    public function openSelectedLocationsStep()
    {
        $this->currentStep = 'selected_locations';
    }

    public function backFromSelectedLocationsStep()
    {
        if ($this->cities && $this->cities->count() > 0) {
            $this->currentStep = 'cities';

            return;
        }

        $this->goToRootStep();
    }

    public function removeCityFromSelectedStep($cityId)
    {
        $this->removeCity($cityId);
    }

    protected function hydrateSelectionsFromSession(): void
    {
        $sessionCities = $this->normalizeSelection(explode('|', (string) request()->session()->get('selected_cities', '')));
        $sessionCountryIds = $this->normalizeSelection(explode('|', (string) request()->session()->get('selected_country_ids', '')));
        if (empty($sessionCountryIds) && request()->session()->get('selected_all_country') && request()->session()->has('selected_country_id')) {
            $sessionCountryIds = $this->normalizeSelection([(string) request()->session()->get('selected_country_id')]);
        }
        $this->selected_country_ids = $sessionCountryIds;
        $this->selected_country_id = $sessionCountryIds[0] ?? null;
        $this->user_cities = $sessionCities;
        $this->selected_cities = $sessionCities;
    }

    protected function persistLocationFilters(?int $fullySelectedProvinceId = null): void
    {
        $this->selected_cities = $this->normalizeSelection($this->selected_cities);
        $this->selected_country_ids = $this->normalizeSelection($this->selected_country_ids);
        $this->selected_country_id = $this->selected_country_ids[0] ?? null;

        $this->clearPreviousLocationFilters();

        if ($fullySelectedProvinceId) {
            request()->session()->put('selected_province_id', $fullySelectedProvinceId);
            $provinceCityIds = City::query()
                ->where('province_id', $fullySelectedProvinceId)
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            $this->selected_cities = $this->normalizeSelection($provinceCityIds);
            request()->session()->put('selected_cities', implode('|', $this->selected_cities));
            Cookie::expire('city_name');
            Cookie::expire('city');
        } elseif (count($this->selected_cities) > 0) {
            request()->session()->forget('selected_province_id');
            request()->session()->put('selected_cities', implode('|', $this->selected_cities));

            $firstCity = $this->city_index[$this->selected_cities[0]] ?? null;
            if ($firstCity) {
                Cookie::queue('city', $firstCity['id'], 43200);
                Cookie::queue('city_name', $firstCity['name'], 43200);
            } else {
                $firstCityModel = City::find($this->selected_cities[0]);
                if ($firstCityModel) {
                    Cookie::queue('city', $firstCityModel->id, 43200);
                    Cookie::queue('city_name', $firstCityModel->name, 43200);
                }
            }
        } elseif (count($this->selected_country_ids) > 0) {
            Cookie::expire('city_name');
            Cookie::expire('city');
            if (auth()->check()) {
                auth()->user()->update(['city_name' => null, 'city_id' => null]);
            }
        } elseif (count($this->selected_cities) === 0) {
            request()->session()->forget('selected_cities');
            request()->session()->forget('selected_province_id');
            Cookie::expire('city_name');
            Cookie::expire('city');
            if (auth()->check()) {
                auth()->user()->update(['city_name' => null, 'city_id' => null]);
            }
        }

        if (count($this->selected_country_ids) > 0) {
            request()->session()->put('selected_country_ids', implode('|', $this->selected_country_ids));
        } else {
            request()->session()->forget('selected_country_ids');
        }

        request()->session()->forget('selected_all_country');
        request()->session()->forget('selected_country_id');

        $this->user_cities = $this->selected_cities;
        request()->session()->forget('selected_neighborhoods');
    }

    protected function clearPreviousLocationFilters(): void
    {
        request()->session()->forget([
            'selected_cities',
            'selected_country_ids',
            'selected_neighborhoods',
            'selected_all_country',
            'selected_country_id',
            'selected_province_id',
        ]);

        Cookie::expire('city_name');
        Cookie::expire('city');

        if (auth()->check()) {
            auth()->user()->update(['city_name' => null, 'city_id' => null]);
        }
    }

    protected function goToRootStep(): void
    {
        $countriesCount = Configs::get('countries_count', 1);
        $this->currentStep = $countriesCount > 1 ? 'countries' : 'provinces';
        $this->selected_province_id = null;
        $this->cities = [];
    }

    protected function normalizeSelection(array $items): array
    {
        $normalized = array_values(array_filter(array_map(fn ($id) => (string) $id, $items)));
        sort($normalized);

        return $normalized;
    }

    protected function ensureFilterDataLoaded(): void
    {
        if (! empty($this->all_provinces) && ! empty($this->all_cities_by_province)) {
            return;
        }

        $this->all_provinces = Cache::remember('location_filter:provinces:v1', now()->addHour(), function () {
            return DB::table('provinces')
                ->selectRaw('id, country_id, COALESCE(localName, name) as display_name')
                ->orderBy('display_name')
                ->get()
                ->map(fn ($province) => [
                    'id' => (int) $province->id,
                    'country_id' => (int) ($province->country_id ?? 0),
                    'name' => (string) $province->display_name,
                ])
                ->all();
        });

        $allCities = Cache::remember('location_filter:cities:v1', now()->addHour(), function () {
            return City::query()
                ->orderBy('province_id')
                ->orderBy('name')
                ->get(['id', 'province_id', 'name'])
                ->map(fn ($city) => [
                    'id' => (int) $city->id,
                    'province_id' => (int) $city->province_id,
                    'name' => (string) $city->name,
                ])
                ->all();
        });

        $this->all_cities_by_province = [];
        $this->city_index = [];
        $this->province_totals = [];
        foreach ($allCities as $city) {
            $provinceId = (int) $city['province_id'];
            $this->all_cities_by_province[$provinceId] ??= [];
            $this->all_cities_by_province[$provinceId][] = $city;
            $this->city_index[(string) $city['id']] = $city;
            $this->province_totals[$provinceId] = ($this->province_totals[$provinceId] ?? 0) + 1;
        }

        $this->province_name_map = collect($this->all_provinces)
            ->mapWithKeys(fn (array $province) => [$province['id'] => $province['name']])
            ->toArray();
    }

    protected function normalizeSearchText(?string $value): string
    {
        $normalized = mb_strtolower((string) $value);
        $normalized = str_replace(['ك', 'ي'], ['ک', 'ی'], $normalized);

        return trim(preg_replace('/\s+/u', ' ', $normalized) ?? '');
    }

    protected function setInitialSelections(): void
    {
        $this->initial_selected_cities = $this->normalizeSelection($this->selected_cities);
        $this->initial_selected_country_ids = $this->normalizeSelection($this->selected_country_ids);
        $this->syncPendingChanges();
    }

    protected function syncPendingChanges(): void
    {
        $currentCities = $this->normalizeSelection($this->selected_cities);
        $currentCountries = $this->normalizeSelection($this->selected_country_ids);
        $hasCityDiff = $currentCities !== $this->initial_selected_cities;
        $hasCountryDiff = $currentCountries !== $this->initial_selected_country_ids;
        $this->hasPendingChanges = $hasCityDiff || $hasCountryDiff;
    }
}

