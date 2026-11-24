<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use App\Helpers\CountryUrl;
use App\Models\City;
use App\Models\State;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\App\Models\Category;
use Modules\Listing\App\Models\MainCategory;

class Home extends Component
{
    #[Locked]
    public $perPage = 36;

    public $ads = [];

    public $site_slogan;

    public $pinned_counts = 0;

    #[Locked]
    public $loadMoreButton = false;

    #[Locked]
    public $endReached = false;

    public $query;

    public $theme;

    #[Locked]
    public $main_cats;

    public $current_main_cat = '0';

    public $categories = [];

    public $category;

    #[Url]
    public $city;

    public $subCategories = [];

    public $subCategory;

    public $city_name;

    #[Locked]
    public $neighborhoods = [];

    public $pinned_ads = [];

    protected ?array $selectedCitiesCache = null;

    protected ?array $visibleMainCategoryIdsCache = null;

    public function mount($city = null)
    {
        SEOMeta::setCanonical(request()->url());

        if (request()->routeIs('home') && ($redirectUrl = $this->rootLocationRedirectUrl())) {
            $this->redirect($redirectUrl);

            return;
        }

        $use_custom_theme = file_exists(base_path('resources/views/custom/home.blade.php'));

        if (! $this->city && Configs::get('allow_user_to_city_filter', 1)) {
            $this->city = Cookie::get('city') ?? auth()->user()->city_id ?? null;
        }

        if ($this->city != null && ! is_numeric($this->city)) {
            $cityModel = City::where('slug', $this->city)->first();
            $this->city = $cityModel?->id;
        }

        if (request()->session()->get('selected_neighborhoods')) {
            $this->neighborhoods = explode('|', request()->session()->get('selected_neighborhoods'));
        }

        // Get selected cities from session or fallback to cookie
        $selectedCities = $this->getSelectedCities();
        if (count($selectedCities) == 1 && ! $this->city) {
            $this->city = $selectedCities[0];
        }

        try {
            if (! $use_custom_theme) {
                $this->get_ads();
            }
        } catch (\Exception $exception) {
            if (app()->environment() == 'init') {
                header('Location: /setup/init');
                exit();
            }
        }
        try {
            if (! $use_custom_theme) {
                $this->main_cats = MainCategory::where('visibility', 'visible')->ordered()->select('name', 'slug', 'id', 'svg', 'image_link')->get();
            }
        } catch (\Exception $exception) {
            if (app()->environment() == 'update') {
                header('Location: /settings/optimize');
            }
        }

        if (! $use_custom_theme) {
            $this->theme = 'listing::pages.home.themes.'.(Configs::get('APP_THEME', 'default'));
            if (app()->environment() == 'demo' && request()->session()->get('theme')) {
                $this->theme = 'listing::pages.home.themes.'.request()->session()->get('theme');
            }

            if (Configs::get('Wholesale_module', 0) == 1 && request()->route()->named('home')) {
                $this->theme = 'wholesale::livewire.home';
            } elseif (Configs::get('CustomModuleJonobGardi_module', 0)) {
                $this->theme = 'custommodulejonobgardi::livewire.home';
            }
        } else {
            $this->theme = 'custom.home';
        }

        $this->setSeoForLocation($city);
    }

    protected function rootLocationRedirectUrl(): ?string
    {
        $session = request()->session();
        $provinceId = $session->get('selected_province_id');

        if ($provinceId && ($provinceSlug = State::query()->whereKey($provinceId)->value('slug'))) {
            return '/c/'.$provinceSlug.'-province';
        }

        $cityIds = array_values(array_filter(
            explode('|', (string) $session->get('selected_cities', '')),
            fn ($id) => ctype_digit((string) $id)
        ));

        if (count($cityIds) === 1 && ($citySlug = City::query()->whereKey($cityIds[0])->value('slug'))) {
            return '/c/city/'.$citySlug;
        }

        $citySlugs = count($cityIds) > 1
            ? City::query()->whereIn('id', $cityIds)->orderBy('id')->pluck('slug')->filter()->all()
            : [];
        $citiesQuery = ! empty($citySlugs) ? '?cities='.implode(',', $citySlugs) : '';

        if (count($citySlugs) > 1) {
            return '/c/'.$citiesQuery;
        }

        $countryIds = array_values(array_filter(explode('|', (string) $session->get('selected_country_ids', ''))));

        if (! empty($countryIds)) {
            return (int) Configs::get('countries_count', 1) <= 1
                ? '/c/'.CountryUrl::singleCountrySlug().$citiesQuery
                : '/c/everwhere'.$citiesQuery;
        }

        return null;
    }

    protected function setSeoForLocation(?string $citySlug): void
    {
        $route = request()->route();
        $routeName = $route?->getName();
        $locationName = null;
        $locationSlug = $route?->parameter('province') ?? $citySlug;
        $allCitySlugs = collect(explode(',', (string) request()->query('cities', '')))
            ->filter(fn ($slug) => preg_match('/^[A-Za-z0-9-]+$/', (string) $slug))
            ->unique()
            ->values();
        $citySlugs = $allCitySlugs->take(3);

        if ($citySlugs->count() > 1) {
            $citiesBySlug = City::query()
                ->whereIn('slug', $citySlugs)
                ->pluck('name', 'slug');

            $cityNames = $citySlugs
                ->map(fn ($slug) => $citiesBySlug->get($slug))
                ->filter()
                ->all();

            if (! empty($cityNames)) {
                $locationName = implode('، ', $cityNames).($allCitySlugs->count() > 3 ? ' و ...' : '');
            }
        }

        if (! $locationName && (in_array($routeName, ['country_home', 'legacy_country_home'], true)
            || CountryUrl::isCountryToken($locationSlug))) {
            $locationName = CountryUrl::singleCountryName();
        } elseif ($routeName === 'province_home' || $locationSlug) {
            $province = State::query()
                ->select(['localName', 'name'])
                ->where('slug', $locationSlug)
                ->first();

            // Keep the Persian province name even when the incoming URL has a
            // small slug typo, such as "thran-province" instead of "tehran".
            if (! $province && $routeName === 'province_home') {
                $normalizedSlug = Str::of((string) $locationSlug)
                    ->beforeLast('-province')
                    ->toString();

                $province = State::query()
                    ->select(['slug', 'localName', 'name'])
                    ->get()
                    ->first(fn ($item) => levenshtein($normalizedSlug, (string) $item->slug) <= 1);
            }

            $locationName = trim((string) ($province?->localName ?? ''));
            if ($locationName === '') {
                $locationName = trim((string) ($province?->name ?? ''));
            }

            if (! $locationName && $routeName === 'province_home') {
                $locationName = Str::of((string) $locationSlug)
                    ->beforeLast('-province')
                    ->replace('-', ' ')
                    ->title()
                ->toString();
            }
        }

        if (! $locationName && $routeName === 'location_home' && $citySlug) {
            $locationName = City::query()->where('slug', $citySlug)->value('name');
        }

        if (! $locationName) {
            $citySlugs = collect(explode(',', (string) request()->query('cities', '')))
                ->filter(fn ($slug) => preg_match('/^[A-Za-z0-9-]+$/', (string) $slug))
                ->unique()
                ->take(3)
                ->values();

            if ($citySlugs->isNotEmpty()) {
                $citiesBySlug = City::query()
                    ->whereIn('slug', $citySlugs)
                    ->pluck('name', 'slug');

                $cityNames = $citySlugs
                    ->map(fn ($slug) => $citiesBySlug->get($slug))
                    ->filter()
                    ->all();

                if (! empty($cityNames)) {
                    $locationName = implode('، ', $cityNames);
                }
            }
        }

        // The home themes use this property for their visible H1.
        $this->city_name = $locationName;

        $defaultDescription = Configs::get('meta_description', Configs::get('site_slogan', 'site_slogan'));

        if (! $locationName) {
            SEOMeta::setTitle(Configs::get('home_title'), false);
            SEOMeta::setDescription($defaultDescription);

            return;
        }

        $locationTitle = dynamic_text('ads.ads_of').' '.$locationName;
        $locationDescription = str_replace(
            [':city', '{city}', ':location', '{location}'],
            $locationName,
            $defaultDescription
        );

        if ($locationDescription === $defaultDescription) {
            $locationDescription = $locationTitle.' - '.$defaultDescription;
        }

        SEOMeta::setTitle($locationTitle);
        SEOMeta::setDescription($locationDescription);
        SEOMeta::setCanonical(request()->url());
    }

    protected function getSelectedCities(): array
    {
        if ($this->selectedCitiesCache !== null) {
            return $this->selectedCitiesCache;
        }

        $selectedCities = session()->get('selected_cities');
        $cityIds = [];
        if ($selectedCities && is_string($selectedCities) && strlen($selectedCities) > 0) {
            $cityIds = array_filter(explode('|', $selectedCities), fn ($id) => ! empty($id));
        }

        $selectedCountryIds = session()->get('selected_country_ids');
        if ($selectedCountryIds && is_string($selectedCountryIds) && strlen($selectedCountryIds) > 0) {
            $countryCityIds = DB::table('cities')
                ->join('provinces', 'cities.province_id', '=', 'provinces.id')
                ->whereIn('provinces.country_id', array_filter(explode('|', $selectedCountryIds), fn ($id) => ! empty($id)))
                ->pluck('cities.id')
                ->map(fn ($id) => (string) $id)
                ->all();

            $cityIds = array_values(array_unique(array_merge($cityIds, $countryCityIds)));
        }

        if (! empty($cityIds)) {
            $validCityIds = City::query()
                ->whereIn('id', $cityIds)
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            $validCityIds = array_values(array_unique($validCityIds));

            if (count($validCityIds) !== count(array_unique($cityIds))) {
                if (! empty($validCityIds)) {
                    session()->put('selected_cities', implode('|', $validCityIds));
                } else {
                    session()->forget('selected_cities');
                }
            }

            if (! empty($validCityIds)) {
                return $this->selectedCitiesCache = $validCityIds;
            }
        }

        // Fallback to cookie for backward compatibility
        if (Cookie::has('city')) {
            $cookieCityId = Cookie::get('city');
            if (City::whereKey($cookieCityId)->exists()) {
                return $this->selectedCitiesCache = [(string) $cookieCityId];
            }

            Cookie::expire('city');
            Cookie::expire('city_name');
        }

        return $this->selectedCitiesCache = [];
    }

    public function get_ads(): void
    {
        $selectedCities = $this->getSelectedCities();

        $pinned_ads = $this->baseAdsQuery($selectedCities, false)
            ->join('pinned_ads', 'ads.id', '=', 'pinned_ads.ad_id')
            ->select('ads.*', 'pinned_ads.id as pinned_ad_row_id')
            ->when($this->query, function (Builder $query) {
                $query->where('title', 'like', '%'.$this->query.'%');
            })
            ->orderBy('pinned_ads.views', 'asc')
            ->take(2)
            ->get();

        $this->pinned_counts = $pinned_ads->count();
        $this->pinned_ads = $pinned_ads->pluck('id')->toArray();

        $pinnedAdRowIds = $pinned_ads->pluck('pinned_ad_row_id')->filter()->toArray();
        if (! empty($pinnedAdRowIds)) {
            DB::table('pinned_ads')
                ->whereIn('id', $pinnedAdRowIds)
                ->increment('views', 1);
        }

        $hasActiveFilters = $this->query || $this->current_main_cat || $this->city;
        if ($hasActiveFilters) {
            try {
                session()->reflash();
            } catch (\Exception $exception) {
            }
        }

        $items = $this->adsQuery($selectedCities, ! $hasActiveFilters)
            ->take($this->perPage)
            ->get();

        // $ads = $pinned_ads->merge($items);
        $ads = $pinned_ads->concat($items);

        $this->ads = $ads;
        // dd($this->ads);

        if ($this->ads->count() < 21) {
            $this->loadMoreButton = false;
            $this->endReached = true;
        } else {
            $this->loadMoreButton = true;
            $this->endReached = false;
        }

        Configs::loadConfigs(['HomePageContent', 'home_faq']);

        //        dump($pinned_ads->pluck('id')->toArray());
        //        dump($items->pluck('id')->toArray());
        //        dump($this->ads->pluck('id')->toArray());
        //        dd('hello');

    }

    public function render()
    {
        $this->js('getViewedAds();');

        try {
            return view(($this->theme ?? 'livewire.home'));
        } catch (\Exception $exception) {
            return view('listing::pages.home.themes.default');
        }
    }

    public function loadMore(): void
    {
        $selectedCities = $this->getSelectedCities();

        $loadedRegularAdsCount = max(0, count($this->ads) - $this->pinned_counts);
        $hasActiveFilters = $this->query || $this->current_main_cat || $this->city;
        $newItems = $this->adsQuery($selectedCities, ! $hasActiveFilters)
            ->skip($loadedRegularAdsCount)
            ->take(21)
            ->get();

        $this->perPage += 21;
        $this->ads = $this->ads->concat($newItems);

        if ($newItems->count() > 20) {
            $this->endReached = false;
            $this->loadMoreButton = true;
        } else {
            $this->endReached = true;
            $this->loadMoreButton = true;
        }
    }

    protected function baseAdsQuery(array $selectedCities, bool $includeCurrentCity = true): Builder
    {
        return Ad::query()
            ->with('neighborhood')
            ->whereIn('status', $this->adStatuses())
            ->when(Configs::get('VIPADS_module', 0) && Configs::get('hide_empty_tier_ads', '1'), function (Builder $query) {
                return $query->where('tier', '>', 0);
            })
            ->when($includeCurrentCity && $this->city, function (Builder $query) {
                return $query->where('city_id', '=', $this->city);
            })
            ->when($this->hasNeighborhoodFilter(), function (Builder $query) {
                return $query->whereIn('neighborhood_id', $this->neighborhoods);
            })
            ->when(count($selectedCities) > 0, function (Builder $query) use ($selectedCities) {
                return $query->whereIn('city_id', $selectedCities);
            })
            ->when(auth()->check() && auth()->user()->city_id && count($selectedCities) == 0, function (Builder $query) {
                return $query->where('city_id', auth()->user()->city_id);
            })
            ->when(Cookie::has('city') && count($selectedCities) == 0, function (Builder $query) {
                return $query->where('city_id', Cookie::get('city'));
            });
    }

    protected function adsQuery(array $selectedCities, bool $requireVisibleMainCategory): Builder
    {
        return $this->baseAdsQuery($selectedCities)
            ->when($requireVisibleMainCategory, function (Builder $query) {
                return $query->whereIn('main_category_id', $this->visibleMainCategoryIds());
            })
            ->when($this->current_main_cat != '0', function (Builder $query) {
                return $query->where('main_category_id', '=', $this->current_main_cat);
            })
            ->when($this->category, function (Builder $query) {
                return $query->where('category_id', '=', $this->category);
            })
            ->when($this->subCategory, function (Builder $query) {
                return $query->where('sub_category_id', '=', $this->subCategory);
            })
            ->when($this->query, function (Builder $query) {
                return $query->where('title', 'like', '%'.$this->query.'%');
            })
            ->when(! empty($this->pinned_ads), function (Builder $query) {
                return $query->whereNotIn('id', $this->pinned_ads);
            })
            ->orderBy('published_at', 'desc');
    }

    protected function hasNeighborhoodFilter(): bool
    {
        return isset($this->neighborhoods) && is_array($this->neighborhoods) && count($this->neighborhoods) > 0;
    }

    protected function adStatuses(): array
    {
        return ['published', 'pending_trade', 'out_of_stock', 'sold'];
    }

    protected function visibleMainCategoryIds(): array
    {
        if ($this->visibleMainCategoryIdsCache !== null) {
            return $this->visibleMainCategoryIdsCache;
        }

        return $this->visibleMainCategoryIdsCache = MainCategory::query()
            ->where('visibility', 'visible')
            ->pluck('id')
            ->all();
    }

    public function updateCategory($categoryId)
    {
        $this->current_main_cat = $categoryId; // Update the property value
        $this->get_ads();
    }

    public function get_categories()
    {
        $this->categories = DB::table('categories')->where('main_category_id', '=', $this->current_main_cat)->get();
        $this->subCategories = null;
    }

    public function get_Subcategories()
    {
        // $this->subCategories = DB::table('sub_categories')->where('category_id' , '=' , $this->category)->get();
        try {
            $this->subCategories = Category::find($this->category)->subcategories;
        } catch (\Exception $exception) {
            $this->subCategories = null;
        }
    }
}
