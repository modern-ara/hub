<?php

namespace Modules\Listing\Http\Livewire\Pages\Archive;

use App\Helpers\Configs;
use App\Helpers\CountryUrl;
use App\Http\Controllers\Settings\RedirectController;
use App\Models\City;
use App\Models\State;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;
use Modules\CarAgency\App\Models\CarPurchaseRequest;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\App\Models\Category;
use Modules\Listing\App\Models\MainCategory;
use Modules\Listing\App\Models\Neighborhood;
use Modules\Listing\App\Models\SubCategory;
use Modules\Wholesale\App\Models\PurchaseRequest;

class MainCategoryArchive extends Component
{
    // Categories

    public $MainCategory;

    public $Category;

    public $subCategory;

    public $ChildCategory;

    public $pinned_counts = 0;

    // SEO
    public $SEO_title;

    public $title;

    public $ads = [];

    public $description;

    #[Locked]
    public int $perPage = 21;

    public $loadMoreButton = false;

    #[Url]
    public $city = null;

    public $scope = null;

    public $query;

    public $level = 1;

    public $content;

    public bool $endReached = false;

    public $subCategories = [];

    public $requests = []; // For Category Selector by icon

    public $type = 'ad';

    #[Locked]
    public $neighborhoods = [];

    #[Locked]
    public array $neighborhoodFilterOptions = [];

    public $pinned_ads = [];

    public $top_content;

    public $fields = [];

    #[Url]
    public $filters = [];

    #[Url]
    public $sortBy = 'newest';

    #[Url]
    public $cities = null;

    public bool $archiveHasPrice = false;

    public int $activeAdsCount = 0;

    public string $archiveRobots = 'index, follow';

    public $city_model;

    private bool $cityLockedByRoute = false;

    public function Mount($MainCategory = null, $Category = null, $SubCategory = null, $city = null): mixed
    {
        RedirectController::checkRedirect();

        // Route parameters are more reliable than Livewire mount arg ordering,
        // because we have two /c/... routes with different parameter order.
        $route = request()->route();
        if ($route) {
            $city = $route->parameter('city') ?? $city;
            $province = $route->parameter('province');
            $MainCategory = $route->parameter('MainCategory') ?? $MainCategory;
            $Category = $route->parameter('Category') ?? $Category;
            $SubCategory = $route->parameter('SubCategory') ?? $SubCategory;

            if ($route->getName() === 'showMainCategoryCountry') {
                $this->scope = 'country';
            } elseif ($route->getName() === 'showMainCategoryEverywhere' && (int) Configs::get('countries_count', 1) <= 1) {
                $this->scope = 'country';
            } elseif ($route->getName() === 'showMainCategoryProvince' && $province) {
                $this->scope = 'province';
                $this->city = null;
                $this->cityLockedByRoute = false;
                $this->city_model = null;
                $this->setProvinceScopeFromSlug((string) $province);
            }
        }

        [$MainCategory, $Category, $SubCategory, $city] = $this->normalizeArchiveRouteParams($MainCategory, $Category, $SubCategory, $city);

        if ($redirect = $this->redirectToCanonicalArchiveUrlIfNeeded($MainCategory, $Category, $SubCategory, $city)) {
            return $redirect;
        }

        if ($redirect = $this->redirectToProvinceUrlIfNeeded($MainCategory, $Category, $SubCategory, $city)) {
            return $redirect;
        }

        if ($redirect = $this->redirectToSingleCityUrlIfNeeded($MainCategory, $Category, $SubCategory, $city)) {
            return $redirect;
        }

        $context = $this->resolveArchiveContext($Category, $SubCategory, $city);
        // City is ambiguous in /c/... routes; prefer the normalized $city value and
        // avoid falling back to the raw route parameter when it isn't a real city.
        $this->bootCityFromRoute($city, false);
        $this->level = $context['level'];

        try {
            $this->MainCategory = MainCategory::where('slug', $MainCategory)->first();
        } catch (\Exception $exception) {
            RedirectController::redirect();
        }

        if (request()->session()->get('selected_neighborhoods')) {
            $this->filters['neighborhoods'] = array_values(array_filter(
                explode('|', (string) request()->session()->get('selected_neighborhoods')),
                fn ($id) => $id !== ''
            ));
        }

        if (! $this->MainCategory) {
            RedirectController::redirect();
        }

        if ($this->level === 1) {
            try {
                $this->subCategories = Category::where('main_category_id', $this->MainCategory->id)->ordered()->get();
            } catch (\Exception $exception) {
                RedirectController::redirect();
            }

            $this->title = $this->MainCategory->seo_title ?? (dynamic_text('ads.ads_of').' '.$this->MainCategory->name);
            $this->description = $this->MainCategory->seo_description ?? Configs::get('meta_description');

            if (! $this->city) {
                $this->content = $this->MainCategory->content;
                $this->top_content = $this->MainCategory->top_content;
            }
        } elseif ($this->level === 2) {
            $this->Category = Category::where('slug', $context['category'])->first();
            if (! $this->Category) {
                RedirectController::redirect();
            }

            $this->subCategories = $this->Category->subCategories;
            $this->title = $this->Category->seo_title ?? (dynamic_text('ads.ads_of').' '.$this->Category->name);
            $this->description = $this->Category->seo_description ?? Configs::get('meta_description');

            if (! $this->city) {
                $this->content = $this->Category->content;
                $this->top_content = $this->Category->top_content;
            }
        } elseif ($this->level === 3) {
            $this->Category = Category::where('slug', $context['category'])->first();
            if (! $this->Category) {
                RedirectController::redirect();
            }

            $this->subCategory = SubCategory::where('slug', $context['sub_category'])->first();
            if (! $this->subCategory) {
                RedirectController::redirect();
            }

            $this->title = $this->subCategory->seo_title ?? (dynamic_text('ads.ads_of').' '.$this->subCategory->name);
            $this->description = $this->subCategory->seo_description ?? Configs::get('meta_description');

            if (! $this->city) {
                $this->content = $this->subCategory->content;
                $this->top_content = $this->subCategory->top_content;
            }

            if (Configs::get('ChildCategory_module', 0)) {
                $this->subCategories = $this->subCategory->ChildCategories;
            }
        } else {
            abort(400);
        }

        if ($this->city) {
            $this->city_model = City::where('slug', $this->city)->first();
            if ($this->city_model) {
                $this->title = $this->title.' '.__('ui.in').' '.$this->city_model->name;
            } else {
                RedirectController::redirect();
            }
        }

        $this->applyCityPreference();
        $this->normalizeSortBy();

        SEOMeta::setCanonical($this->buildCleanArchiveUrl());
        SEOMeta::setTitle($this->title);
        SEOMeta::setDescription($this->description);
        $this->setBreadcrumbSchema();
        if ($this->type == 'ad') {
            $this->get_ads();
        }

        $this->getFields();

        return null;
    }

    private function setProvinceScopeFromSlug(string $provinceSlugWithSuffix): void
    {
        $clean = str_ends_with($provinceSlugWithSuffix, '-province')
            ? substr($provinceSlugWithSuffix, 0, -strlen('-province'))
            : $provinceSlugWithSuffix;

        $clean = trim($clean);
        if ($clean === '') {
            return;
        }

        $state = State::query()->where('slug', $clean)->first();
        if (! $state) {
            return;
        }

        session()->put('selected_province_id', $state->id);
    }

    private function redirectToSingleCityUrlIfNeeded($MainCategory, $Category, $SubCategory, $city): ?Redirector
    {
        $selectedCities = (string) session()->get('selected_cities', '');
        $ids = array_values(array_filter(explode('|', $selectedCities), fn ($id) => $id !== ''));
        $ids = array_values(array_unique(array_filter($ids, fn ($id) => ctype_digit((string) $id))));

        if (count($ids) !== 1) {
            return null;
        }

        $cityModel = City::query()->find((int) $ids[0]);
        $targetCitySlug = (string) ($cityModel?->slug ?? '');
        if ($targetCitySlug === '') {
            return null;
        }

        $route = request()->route();
        $routeName = $route?->getName();
        $currentRouteCity = (string) ($route?->parameter('city') ?? '');

        if ($routeName === 'showMainCategoryCity' && $currentRouteCity === $targetCitySlug) {
            return null;
        }

        if (! $MainCategory) {
            return null;
        }

        $params = [
            'city' => $targetCitySlug,
            'MainCategory' => $MainCategory,
        ];

        if ($Category) {
            $params['Category'] = $Category;
        }

        if ($SubCategory) {
            $params['SubCategory'] = $SubCategory;
        }

        // Prevent redirect loops: if we're already on the target path, don't redirect.
        // Use a relative path to avoid host/scheme redirect loops.
        $targetPath = (string) route('showMainCategoryCity', $params, false);
        $currentPath = (string) request()->getPathInfo();

        $targetPath = rtrim($targetPath, '/');
        $currentPath = rtrim($currentPath, '/');

        if ($targetPath !== '' && $currentPath !== '' && $targetPath === $currentPath) {
            return null;
        }

        $query = request()->query();
        $url = $targetPath;
        if (! empty($query)) {
            $url .= '?'.http_build_query($query);
        }

        return redirect()->to($url);
    }

    private function redirectToCanonicalArchiveUrlIfNeeded($MainCategory, $Category, $SubCategory, $city): ?Redirector
    {
        if (! $MainCategory) {
            return null;
        }

        $queryCity = request()->query('city');
        if ($queryCity && City::query()->where('slug', (string) $queryCity)->exists()) {
            $city = (string) $queryCity;
        }

        $targetUrl = $this->buildCleanArchiveUrlFromSlugs($MainCategory, $Category, $SubCategory, $city, false);
        if ($targetUrl === null) {
            return null;
        }

        $currentPath = rtrim((string) request()->getPathInfo(), '/');
        $targetPath = rtrim((string) parse_url($targetUrl, PHP_URL_PATH), '/');
        $hasQuery = count(request()->query()) > 0;

        if ($currentPath === '') {
            $currentPath = '/';
        }
        if ($targetPath === '') {
            $targetPath = '/';
        }

        if ($currentPath === $targetPath && ! $hasQuery) {
            return null;
        }

        return redirect()->to($targetUrl, 301);
    }

    private function redirectToProvinceUrlIfNeeded($MainCategory, $Category, $SubCategory, $city): ?Redirector
    {
        if (! $MainCategory) {
            return null;
        }

        $selectedProvinceId = session()->get('selected_province_id');
        if (! $selectedProvinceId) {
            return null;
        }

        $stateSlug = (string) (State::query()->whereKey((int) $selectedProvinceId)->value('slug') ?? '');
        if ($stateSlug === '') {
            return null;
        }

        // If the route is already province-prefixed for the same province, don't redirect.
        $route = request()->route();
        $routeName = $route?->getName();
        $currentRouteProvince = (string) ($route?->parameter('province') ?? '');
        if ($routeName === 'showMainCategoryProvince' && $currentRouteProvince === $stateSlug.'-province') {
            return null;
        }

        // When province scope is active, never keep a city slug in the URL.
        if ($city) {
            $city = null;
        }

        $params = [
            'province' => $stateSlug.'-province',
            'MainCategory' => $MainCategory,
        ];

        if ($Category) {
            $params['Category'] = $Category;
        }

        if ($SubCategory) {
            $params['SubCategory'] = $SubCategory;
        }

        $targetPath = (string) route('showMainCategoryProvince', $params, false);
        $currentPath = (string) request()->getPathInfo();

        $targetPath = rtrim($targetPath, '/');
        $currentPath = rtrim($currentPath, '/');

        if ($targetPath !== '' && $currentPath !== '' && $targetPath === $currentPath) {
            return null;
        }

        $query = request()->query();
        $url = $targetPath;
        if (! empty($query)) {
            $url .= '?'.http_build_query($query);
        }

        return redirect()->to($url);
    }

    private function resolveArchiveContext($category, $subCategory, $city): array
    {
        if ($city) {
            return [
                'level' => $subCategory ? 3 : ($category ? 2 : 1),
                'category' => $category,
                'sub_category' => $subCategory,
                'city' => $city,
            ];
        }

        if ($subCategory) {
            return [
                'level' => 3,
                'category' => $category,
                'sub_category' => $subCategory,
                'city' => null,
            ];
        }

        if ($category) {
            return [
                'level' => 2,
                'category' => $category,
                'sub_category' => null,
                'city' => null,
            ];
        }

        return [
            'level' => 1,
            'category' => null,
            'sub_category' => null,
            'city' => null,
        ];
    }

    private function normalizeArchiveRouteParams($MainCategory, $Category, $SubCategory, $city): array
    {
        // Livewire route params may arrive as string slugs or as model-ish objects.
        $mainCategorySlug = $this->extractSlugFromRouteParam($MainCategory);
        $categorySlug = $this->extractSlugFromRouteParam($Category);
        $subCategorySlug = $this->extractSlugFromRouteParam($SubCategory);

        if ($mainCategorySlug === 'everwhere') {
            if ((int) Configs::get('countries_count', 1) <= 1) {
                $this->scope = 'country';
            }

            return [$categorySlug, $subCategorySlug, null, null];
        }

        if (CountryUrl::isCountryToken($mainCategorySlug)) {
            $this->scope = 'country';

            return [$categorySlug, $subCategorySlug, null, null];
        }

        if ($mainCategorySlug !== null && str_ends_with($mainCategorySlug, '-province')) {
            $this->scope = 'province';
            $this->setProvinceScopeFromSlug($mainCategorySlug);

            return [$categorySlug, $subCategorySlug, null, null];
        }

        // If a dedicated city route matched, keep it.
        if ($city) {
            $citySlug = (string) $city;

            // Guard: city segment can be anything. Only treat it as a city when it exists.
            // If it doesn't exist but it is a main-category slug, interpret as no-city URL:
            // /c/{MainCategory}/{Category?}/{SubCategory?} matched city-route.
            if (! City::query()->where('slug', $citySlug)->exists()) {
                if (MainCategory::query()->where('slug', $citySlug)->exists()) {
                    return [$citySlug, $mainCategorySlug, $categorySlug, null];
                }

                // Unknown "city" segment, ignore it and continue as no-city archive.
                return [$mainCategorySlug, $categorySlug, $subCategorySlug, null];
            }

            return [$mainCategorySlug, $categorySlug, $subCategorySlug, $citySlug];
        }

        // Support "single city in URL" for short paths:
        // /c/{city-slug}/{main-category-slug}
        // /c/{city-slug}/{main-category-slug}/{category-slug}
        //
        // These can be matched by the non-city route (because of ambiguity), so we detect and normalize here.
        if ($mainCategorySlug !== null && $categorySlug !== null) {
            $maybeCitySlug = $mainCategorySlug;
            $maybeMainCategorySlug = $categorySlug;

            $isCity = City::query()->where('slug', $maybeCitySlug)->exists();
            $isMainCategory = MainCategory::query()->where('slug', $maybeMainCategorySlug)->exists();

            if ($isCity && $isMainCategory) {
                $city = $maybeCitySlug;
                $MainCategory = $maybeMainCategorySlug;
                $Category = $subCategorySlug;
                $SubCategory = null;

                return [$MainCategory, $Category, $SubCategory, $city];
            }

            $isMainCategory = MainCategory::query()->where('slug', $mainCategorySlug)->exists();
            $isCategoryCity = City::query()->where('slug', $categorySlug)->exists();

            if ($isMainCategory && $isCategoryCity) {
                return [$mainCategorySlug, $subCategorySlug, null, $categorySlug];
            }
        }

        return [$mainCategorySlug, $categorySlug, $subCategorySlug, $city];
    }

    private function extractSlugFromRouteParam($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        if (is_object($value)) {
            if (isset($value->slug) && is_string($value->slug) && $value->slug !== '') {
                return $value->slug;
            }

            if (method_exists($value, '__toString')) {
                $stringValue = (string) $value;
                if ($stringValue !== '') {
                    return $stringValue;
                }
            }
        }

        return is_scalar($value) ? (string) $value : null;
    }

    private function bootCityFromRoute($routeCity = null, bool $fallbackToRouteParam = true): void
    {
        if ($routeCity === null && $fallbackToRouteParam) {
            $routeCity = request()->route('city');
        }

        if (! $routeCity) {
            return;
        }

        // Only lock when it is a real city slug.
        if (! City::query()->where('slug', (string) $routeCity)->exists()) {
            return;
        }

        $this->cityLockedByRoute = true;

        if ($routeCity instanceof City) {
            $this->city_model = $routeCity;
            $this->city = $routeCity->slug;

            return;
        }

        if (is_object($routeCity) && isset($routeCity->slug)) {
            $this->city = (string) $routeCity->slug;
            $this->city_model = City::where('slug', $this->city)->first();

            return;
        }

        $this->city = (string) $routeCity;
        $this->city_model = City::where('slug', $this->city)->first();
    }

    private function applyCityPreference(): void
    {
        if ($this->cityLockedByRoute) {
            if (! $this->city_model && $this->city) {
                $this->city_model = City::where('slug', $this->city)->first();
            }

            if ($this->city_model) {
                $this->city = $this->city_model->id;
            }

            return;
        }

        if (Configs::get('allow_user_to_city_filter', 1)) {
            $this->city = Cookie::get('city') ?? auth()->user()->city_id ?? null;
        } else {
            $this->city = null;
            $this->city_model = null;
        }
    }

    private function setBreadcrumbSchema(): void
    {
        $this->normalizeArchiveModels();

        if (! $this->MainCategory) {
            return;
        }

        $items = [];
        $position = 1;

        try {
            $items[] = $this->makeBreadcrumbItem($position++, Configs::get('site_name'), route('home'));
        } catch (\Exception $exception) {
            $items[] = $this->makeBreadcrumbItem($position++, Configs::get('site_name'), url('/'));
        }

        if ($this->cityLockedByRoute && $this->city_model) {
            $items[] = $this->makeBreadcrumbItem($position++, $this->city_model->name, $this->buildArchiveBreadcrumbUrl(0));
        } elseif ($this->scope === 'province') {
            $provinceId = session()->get('selected_province_id');
            $provinceName = $provinceId ? State::query()->whereKey((int) $provinceId)->value('name') : null;
            if ($provinceName) {
                $items[] = $this->makeBreadcrumbItem($position++, (string) $provinceName, $this->buildArchiveBreadcrumbUrl(0));
            }
        } elseif ($this->scope === 'country') {
            $items[] = $this->makeBreadcrumbItem($position++, CountryUrl::singleCountryName(), $this->buildArchiveBreadcrumbUrl(0));
        }

        $items[] = $this->makeBreadcrumbItem($position++, $this->MainCategory->name, $this->buildArchiveBreadcrumbUrl(1));

        if ($this->level >= 2 && $this->Category) {
            $items[] = $this->makeBreadcrumbItem($position++, $this->Category->name, $this->buildArchiveBreadcrumbUrl(2));
        }

        if ($this->level >= 3 && $this->subCategory) {
            $items[] = $this->makeBreadcrumbItem($position++, $this->subCategory->name, request()->url());
        }

        JsonLd::setType('BreadcrumbList');
        JsonLd::addValue('itemListElement', $items);
    }

    private function normalizeArchiveModels(): void
    {
        $this->MainCategory = $this->resolveArchiveModel($this->MainCategory, MainCategory::class);
        $this->Category = $this->resolveArchiveModel($this->Category, Category::class);
        $this->subCategory = $this->resolveArchiveModel($this->subCategory, SubCategory::class);
    }

    private function resolveArchiveModel($value, string $modelClass)
    {
        if ($value instanceof $modelClass) {
            return $value;
        }

        if (is_object($value) && isset($value->id) && is_numeric($value->id)) {
            return $modelClass::find((int) $value->id);
        }

        if (is_numeric($value)) {
            return $modelClass::find((int) $value);
        }

        if (is_string($value) && $value !== '') {
            return $modelClass::where('slug', $value)->first();
        }

        return null;
    }

    private function makeBreadcrumbItem(int $position, string $name, string $url): array
    {
        return [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $name,
            'item' => $url,
        ];
    }

    private function buildArchiveBreadcrumbUrl(int $targetLevel): string
    {
        if ($targetLevel === 0) {
            return $this->buildCleanArchiveUrlFromSlugs($this->MainCategory, null, null, $this->city_model, true) ?? request()->url();
        }

        $params = [
            'MainCategory' => $this->MainCategory,
        ];

        if ($targetLevel >= 2 && $this->Category) {
            $params['Category'] = $this->Category;
        }

        if ($targetLevel >= 3 && $this->subCategory) {
            $params['SubCategory'] = $this->subCategory;
        }

        if ($this->cityLockedByRoute && $this->city_model) {
            $params = ['city' => $this->city_model] + $params;
        }

        try {
            return $this->buildCleanArchiveUrlFromSlugs(
                $params['MainCategory'],
                $params['Category'] ?? null,
                $params['SubCategory'] ?? null,
                $params['city'] ?? null,
                true
            ) ?? request()->url();
        } catch (\Exception $exception) {
            return request()->url();
        }
    }

    private function buildCleanArchiveUrl(): string
    {
        return $this->buildCleanArchiveUrlFromSlugs(
            $this->MainCategory,
            $this->Category,
            $this->subCategory,
            $this->city_model,
            true
        ) ?? request()->url();
    }

    private function buildCleanArchiveUrlFromSlugs($MainCategory, $Category = null, $SubCategory = null, $city = null, bool $absolute = true): ?string
    {
        $mainCategorySlug = $this->extractSlugFromRouteParam($MainCategory);
        if (! $mainCategorySlug) {
            return null;
        }

        $params = ['MainCategory' => $mainCategorySlug];
        $categorySlug = $this->extractSlugFromRouteParam($Category);
        $subCategorySlug = $this->extractSlugFromRouteParam($SubCategory);

        if ($categorySlug) {
            $params['Category'] = $categorySlug;
        }

        if ($subCategorySlug) {
            $params['SubCategory'] = $subCategorySlug;
        }

        $citySlug = $this->extractSlugFromRouteParam($city);
        if ($citySlug && City::query()->where('slug', $citySlug)->exists()) {
            return route('showMainCategoryCity', ['city' => $citySlug] + $params, $absolute);
        }

        if ($this->scope === 'country') {
            return route('showMainCategoryCountry', $params, $absolute);
        }

        if ($this->scope === 'province') {
            $selectedProvinceId = session()->get('selected_province_id');
            $stateSlug = $selectedProvinceId
                ? (string) (State::query()->whereKey((int) $selectedProvinceId)->value('slug') ?? '')
                : '';

            if ($stateSlug !== '') {
                return route('showMainCategoryProvince', ['province' => $stateSlug.'-province'] + $params, $absolute);
            }
        }

        if ((int) Configs::get('countries_count', 1) <= 1) {
            return route('showMainCategoryCountry', $params, $absolute);
        }

        return route('showMainCategoryEverywhere', $params, $absolute);
    }

    public function get_ads(): void
    {
        $this->syncNeighborhoodFilter();

        $this->normalizeArchiveModels();
        $this->activeAdsCount = (clone $this->baseArchiveAdsQuery())->count();
        $this->archiveRobots = $this->activeAdsCount <= 3 ? 'noindex, follow' : 'index, follow';
        SEOMeta::addMeta('robots', $this->archiveRobots);

        $selectedCities = $this->getSelectedCities();
        $pinned_ads = Ad::with('Neighborhood')->where('status', 'published')
            ->orderBy('pinned_ads.views', 'asc')
            ->when($this->MainCategory, function ($query) {
                $query->where('main_category_id', $this->MainCategory->id);
            })
            ->when($this->Category, function ($query) {
                $query->where('category_id', $this->Category->id);
            })
            ->when($this->subCategory, function ($query) {
                $query->where('sub_category_id', $this->subCategory->id);
            })
            ->when(count($selectedCities) > 0, function ($query) use ($selectedCities) {
                return $query->whereIn('city_id', $selectedCities);
            })
            ->when(auth()->check() && auth()->user()->city_id && count($selectedCities) == 0, function ($query) {
                return $query->where('city_id', auth()->user()->city_id);
            })
            ->when(Cookie::has('city') && count($selectedCities) == 0, function ($query) {
                return $query->where('city_id', Cookie::get('city'));
            })
            ->when($this->query, function ($query) {
                $query->where('title', 'like', '%'.$this->query.'%');
            });

        $this->applyAdvancedFiltersToAdsQuery($pinned_ads);

        $pinned_ads = $pinned_ads
            ->join('pinned_ads', 'ads.id', '=', 'pinned_ads.ad_id')
            ->take(2)
            ->get();

        $pinned_ads = $pinned_ads instanceof Collection ? $pinned_ads : collect($pinned_ads);

        foreach ($pinned_ads as $ad) {
            DB::table('pinned_ads')
                ->where('id', $ad->id)
                ->increment('views', 1);
        }

        $this->pinned_counts = $pinned_ads->count();
        $this->pinned_ads = $pinned_ads->pluck('ad_id')->toArray();

        $ads = Ad::query();
        $ads->with('Neighborhood');
        $ads->where('status', 'published');
        if ($this->city_model) {
            $ads->where('city_id', $this->city_model->id);
        }

        if ($this->MainCategory) {
            $ads->where('main_category_id', $this->MainCategory->id);
        }

        if ($this->Category) {
            $ads->where('category_id', $this->Category->id);
        }

        if ($this->subCategory != null) {
            $ads->where('sub_category_id', $this->subCategory->id);
        }

        $selectedCities = $this->getSelectedCities();
        if (count($selectedCities) > 0) {
            $ads->whereIn('city_id', $selectedCities);
        } elseif (auth()->check() && auth()->user()->city_id) {
            $ads->where('city_id', auth()->user()->city_id);
        } elseif (Cookie::has('city')) {
            $ads->where('city_id', Cookie::get('city'));
        }

        if ($this->query) {
            $ads->where('title', 'like', '%'.$this->query.'%');
        }

        $this->applyAdvancedFiltersToAdsQuery($ads);

        if ($this->pinned_ads) {
            $ads->whereNotIn('id', $this->pinned_ads);
        }

        $this->applyAdsSorting($ads);
        $ads->take(21);

        // $ads = $pinned_ads->merge($ads->get());

        $ads = $pinned_ads->concat($ads->get());

        $this->ads = $ads;

        if ($this->ads->count() < 21) {
            $this->loadMoreButton = false;
            $this->endReached = true;
        } else {
            $this->loadMoreButton = true;
            $this->endReached = false;
        }

    }

    private function baseArchiveAdsQuery()
    {
        $ads = Ad::query()->where('status', 'published');

        if ($this->city_model) {
            $ads->where('city_id', $this->city_model->id);
        }

        if ($this->MainCategory) {
            $ads->where('main_category_id', $this->MainCategory->id);
        }

        if ($this->Category) {
            $ads->where('category_id', $this->Category->id);
        }

        if ($this->subCategory) {
            $ads->where('sub_category_id', $this->subCategory->id);
        }

        $selectedCities = $this->getSelectedCities();
        if (count($selectedCities) > 0) {
            $ads->whereIn('city_id', $selectedCities);
        } elseif (! $this->city_model && auth()->check() && auth()->user()->city_id) {
            $ads->where('city_id', auth()->user()->city_id);
        } elseif (! $this->city_model && Cookie::has('city')) {
            $ads->where('city_id', Cookie::get('city'));
        }

        return $ads;
    }

    protected function getSelectedCities()
    {
        $selectedProvinceId = session()->get('selected_province_id');
        if ($selectedProvinceId) {
            $provinceCityIds = City::query()
                ->where('province_id', (int) $selectedProvinceId)
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            if (! empty($provinceCityIds)) {
                return $provinceCityIds;
            }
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
                return $validCityIds;
            }
        }

        // Livewire requests don't carry the original archive route parameters,
        // so private route-lock flags won't survive. If the page has a single-city context
        // via the component's `city` property, respect it when there isn't an explicit
        // session-based selection.
        if ($this->city !== null && ctype_digit((string) $this->city)) {
            $cityId = (int) $this->city;
            if ($cityId > 0 && City::query()->whereKey($cityId)->exists()) {
                return [(string) $cityId];
            }
        }

        // Fallback to cookie for backward compatibility
        if (Cookie::has('city')) {
            $cookieCityId = Cookie::get('city');
            if (City::whereKey($cookieCityId)->exists()) {
                return [(string) $cookieCityId];
            }

            Cookie::expire('city');
            Cookie::expire('city_name');
        }

        return [];
    }

    private function applyAdvancedFiltersToAdsQuery($ads): void
    {
        $filters = is_array($this->filters) ? $this->filters : [];
        if (empty($filters)) {
            return;
        }

        if (array_key_exists('neighborhoods', $filters)) {
            $neighborhoodIds = $filters['neighborhoods'];
            if (is_string($neighborhoodIds)) {
                $neighborhoodIds = array_filter(explode('|', $neighborhoodIds), fn ($id) => $id !== '');
            }
            if (is_array($neighborhoodIds)) {
                $neighborhoodIds = array_values(array_unique(array_filter($neighborhoodIds, fn ($id) => ctype_digit((string) $id))));
                if (! empty($neighborhoodIds)) {
                    $ads->whereIn('neighborhood_id', array_map('intval', $neighborhoodIds));
                }
            }
        }

        if (array_key_exists('price_min', $filters) && $filters['price_min'] !== null && $filters['price_min'] !== '') {
            $normalizedPriceMin = $this->normalizeDigitsOnly($filters['price_min']);
            if ($normalizedPriceMin !== '') {
                $ads->whereRaw('CAST(price AS UNSIGNED) >= ?', [(int) $normalizedPriceMin]);
            }
        }

        if (array_key_exists('price_max', $filters) && $filters['price_max'] !== null && $filters['price_max'] !== '') {
            $normalizedPriceMax = $this->normalizeDigitsOnly($filters['price_max']);
            if ($normalizedPriceMax !== '') {
                $ads->whereRaw('CAST(price AS UNSIGNED) <= ?', [(int) $normalizedPriceMax]);
            }
        }

        $fieldsCollection = $this->fields instanceof Collection ? $this->fields : collect($this->fields);
        foreach ($filters as $field_unique_id => $value) {
            if ($value === null || $value === '' || $value === []) {
                continue;
            }

            if ($field_unique_id === 'price_min' || $field_unique_id === 'price_max') {
                continue;
            }

            if ($field_unique_id === 'neighborhoods') {
                continue;
            }

            $field_id = str_replace(['_min', '_max', '_from', '_to'], '', $field_unique_id);
            $jsonPath = '$."'.$field_id.'"';
            $normalizedDbExpr = $this->buildNormalizedJsonExtractExpr($jsonPath);
            $fieldDefinition = $fieldsCollection->firstWhere('unique_id', $field_id);
            $fieldType = $fieldDefinition->type ?? null;

            if (in_array($fieldType, ['checkBox', 'feature'], true) && ! in_array($value, [true, 'true', 1, '1'], true)) {
                continue;
            }

            if (str_ends_with($field_unique_id, '_min')) {
                $normalizedMin = $this->normalizeDigitsOnly($value);
                if ($normalizedMin === '') {
                    continue;
                }
                $ads->whereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) AS UNSIGNED) >= ?", [$normalizedMin]);

                continue;
            }

            if (str_ends_with($field_unique_id, '_max')) {
                $normalizedMax = $this->normalizeDigitsOnly($value);
                if ($normalizedMax === '') {
                    continue;
                }
                $ads->whereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) AS UNSIGNED) <= ?", [$normalizedMax]);

                continue;
            }

            if (str_ends_with($field_unique_id, '_from')) {
                if ($fieldType === 'timeRange') {
                    $ads->whereRaw("TIME(TRIM(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')),'-',1))) >= ?", [$value]);
                } else {
                    $ads->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) >= ?", [$value]);
                }

                continue;
            }

            if (str_ends_with($field_unique_id, '_to')) {
                if ($fieldType === 'timeRange') {
                    $ads->whereRaw("TIME(TRIM(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')),'-',-1))) <= ?", [$value]);
                } else {
                    $ads->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) <= ?", [$value]);
                }

                continue;
            }

            if (is_array($value)) {
                $normalizedValues = array_values(array_filter(array_map('strval', $value), fn ($val) => $val !== ''));
                if (empty($normalizedValues)) {
                    continue;
                }

                $ads->where(function ($query) use ($jsonPath, $normalizedValues, $fieldType, $field_id, $normalizedDbExpr) {
                    foreach ($normalizedValues as $val) {
                        if (in_array($fieldType, ['select', 'twoSteps'], true)) {
                            $normalizedValue = $this->normalizeFilterText($val);
                            $query->orWhere(function ($q) use ($field_id, $jsonPath, $val, $normalizedValue) {
                                $normalizedDbExpr = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(TRIM(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}'))), 'ي', 'ی'), 'ك', 'ک'), '‌', ' '), '  ', ' '), '  ', ' ')";
                                $q->whereJsonContains('details->'.$field_id, (string) $val)
                                    ->orWhereRaw("TRIM(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}'))) = TRIM(?)", [(string) $val])
                                    ->orWhereRaw("{$normalizedDbExpr} = ?", [$normalizedValue]);
                            });
                        } else {
                            $normalizedValue = $this->normalizeFilterText($val);
                            $query->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) LIKE ?", ["%{$val}%"])
                                ->orWhereRaw("{$normalizedDbExpr} LIKE ?", ["%{$normalizedValue}%"]);
                        }
                    }
                });

                continue;
            }

            if (in_array($fieldType, ['checkBox', 'feature'], true) && ($value === '1' || $value === true || $value === 'true')) {
                $ads->whereRaw("(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) = 'true' OR JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) = '1')");

                continue;
            }

            if (in_array($fieldType, ['select', 'twoSteps'], true)) {
                $normalizedValue = $this->normalizeFilterText($value);
                $ads->where(function ($query) use ($field_id, $jsonPath, $value, $normalizedValue, $normalizedDbExpr) {
                    $query->whereJsonContains('details->'.$field_id, (string) $value)
                        ->orWhereRaw("TRIM(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}'))) = TRIM(?)", [(string) $value])
                        ->orWhereRaw("{$normalizedDbExpr} = ?", [$normalizedValue]);
                });
            } else {
                $normalizedValue = $this->normalizeFilterText($value);
                $ads->where(function ($query) use ($jsonPath, $value, $normalizedDbExpr, $normalizedValue) {
                    $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}')) LIKE ?", ["%{$value}%"])
                        ->orWhereRaw("{$normalizedDbExpr} LIKE ?", ["%{$normalizedValue}%"]);
                });
            }
        }
    }

    private function normalizeFilterText($value): string
    {
        $value = trim((string) $value);
        $value = str_replace(['ي', 'ك', '‌'], ['ی', 'ک', ' '], $value);
        $value = strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
        $value = preg_replace('/\s+/u', ' ', $value);

        return trim((string) $value);
    }

    private function buildNormalizedJsonExtractExpr(string $jsonPath): string
    {
        return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(TRIM(JSON_UNQUOTE(JSON_EXTRACT(details, '{$jsonPath}'))), 'ي', 'ی'), 'ك', 'ک'), '‌', ' '), '۰', '0'), '۱', '1'), '۲', '2'), '۳', '3'), '۴', '4'), '۵', '5'), '۶', '6'), '۷', '7'), '۸', '8'), '۹', '9'), '٠', '0'), '١', '1'), '٢', '2'), '٣', '3'), '٤', '4'), '٥', '5'), '٦', '6'), '٧', '7'), '٨', '8'), '٩', '9'), '  ', ' '), '  ', ' ')";
    }

    private function normalizeDigitsOnly($value): string
    {
        $value = strtr((string) $value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
        $value = str_replace([',', '،', ' '], '', $value);

        return trim($value);
    }

    private function getFields()
    {
        $this->normalizeArchiveModels();
        $fields = new Collection;
        if (Configs::get('show_search_filters', 1)) {
            $excludedTypes = [
                'textarea',
                'iranMobile',
                'iranLandline',
                'email',
                'url',
                'multipleSelect',
                'persianDate',
                'pDateUNow',
            ];

            $main_category_fields = $this->MainCategory?->fields;
            $category_fields = $this->Category?->fields;
            $subcategory_fields = $this->subCategory?->fields;
            if (Configs::get('ChildCategory_module', 0)) {
                $childCategory_fields = $ad->childCategory->fields ?? null;
            }

            if ($main_category_fields) {
                $fields = $fields->merge($main_category_fields);
            }
            if ($category_fields) {
                $fields = $fields->merge($category_fields);
            }
            if ($subcategory_fields) {
                $fields = $fields->merge($subcategory_fields);
            }
            if (Configs::get('ChildCategory_module', 0)) {
                $fields = $fields->merge($childCategory_fields);
            }

            $fields = $fields
                ->filter(function ($field) {
                    return (bool) ($field->searchable ?? true);
                })
                ->whereNotIn('type', $excludedTypes)
                ->sortBy('order')
                ->values();

            $this->archiveHasPrice = $this->archiveHasPriceFilter();

            $this->syncNeighborhoodFilter();
            if (empty($this->neighborhoodFilterOptions)) {
                unset($this->filters['neighborhoods']);
            }

            if (! $this->archiveHasPrice) {
                unset($this->filters['price_min'], $this->filters['price_max']);
            }

            $fixedFields = [];
            if ($this->archiveHasPrice) {
                $fixedFields[] = (object) [
                    'unique_id' => 'price',
                    'name' => __('forms.price'),
                    'type' => 'price',
                    'validations' => null,
                    'icon' => null,
                    'searchable' => true,
                    'conditional_logic' => null,
                ];
            }

            if (! empty($this->neighborhoodFilterOptions)) {
                $fixedFields[] = (object) [
                    'unique_id' => 'neighborhoods',
                    'name' => __('ui.neighborhoods'),
                    'type' => 'neighborhood',
                    'validations' => null,
                    'icon' => null,
                    'searchable' => true,
                    'conditional_logic' => null,
                ];
            }

            if (! empty($fixedFields)) {
                $fields = collect($fixedFields)->merge($fields)->values();
            }

            $this->normalizeSortBy();
            $this->fields = $fields;
        }
    }

    private function archiveHasPriceFilter(): bool
    {
        if ($this->subCategory) {
            $subValue = (string) ($this->subCategory->hasPrice ?? 'follow_parents');
            if ($subValue !== 'follow_parents') {
                return $subValue === '1';
            }
        }

        if ($this->Category) {
            $categoryValue = (string) ($this->Category->hasPrice ?? 'follow_parents');
            if ($categoryValue !== 'follow_parents') {
                return $categoryValue === '1';
            }
        }

        return (string) ($this->MainCategory->hasPrice ?? '1') === '1';
    }

    private function normalizeSortBy(): void
    {
        $allowedSorts = ['newest', 'oldest'];
        if (Configs::get('VIPADS_module', 0)) {
            $allowedSorts[] = 'tier_popular';
        }
        if (Configs::get('allow_like', 1)) {
            $allowedSorts[] = 'likes_desc';
        }
        if ($this->archiveHasPriceFilter()) {
            $allowedSorts[] = 'price_desc';
            $allowedSorts[] = 'price_asc';
        }

        if (! in_array($this->sortBy, $allowedSorts, true)) {
            $this->sortBy = 'newest';
        }
    }

    private function applyAdsSorting($ads): void
    {
        $this->normalizeSortBy();

        if ($this->sortBy === 'oldest') {
            $ads->orderBy('published_at', 'asc');

            return;
        }

        if ($this->sortBy === 'tier_popular' && Configs::get('VIPADS_module', 0)) {
            $ads->orderBy('tier', 'desc')
                ->orderBy('published_at', 'desc');

            return;
        }

        if ($this->sortBy === 'likes_desc' && Configs::get('allow_like', 1)) {
            $ads->orderByRaw('COALESCE(likes_count, 0) DESC')
                ->orderBy('published_at', 'desc');

            return;
        }

        if ($this->sortBy === 'price_desc' && $this->archiveHasPriceFilter()) {
            $ads->orderByRaw('CASE WHEN price IS NULL OR price = 0 THEN 1 ELSE 0 END')
                ->orderByRaw('CAST(price AS UNSIGNED) DESC')
                ->orderBy('published_at', 'desc');

            return;
        }

        if ($this->sortBy === 'price_asc' && $this->archiveHasPriceFilter()) {
            $ads->orderByRaw('CASE WHEN price IS NULL OR price = 0 THEN 1 ELSE 0 END')
                ->orderByRaw('CAST(price AS UNSIGNED) ASC')
                ->orderBy('published_at', 'desc');

            return;
        }

        $ads->orderBy('published_at', 'desc');
    }

    public function render()
    {
        $this->js('getViewedAds();');
        $this->getFields();
        if (file_exists(base_path('resources/views/custom/archivePage.blade.php'))) {
            return view('custom.archivePage');
        } elseif (Configs::get('APP_THEME') == 'shop_1') {
            return view('listing::category.main_category_index_shop1');
        } else {
            return view('listing::category.main_category_index');
        }
    }

    public function loadMore()
    {
        $this->normalizeArchiveModels();
        if ($this->type == 'request') {

            if (Configs::get('Wholesale_module', 0)) {
                $items = PurchaseRequest::with(PurchaseRequest::relationsForList())
                    ->where('status', 'confirmed')
                    ->when($this->MainCategory, function ($query) {
                        $query->where('main_category_id', $this->MainCategory->id);
                    })
                    ->when($this->Category, function ($query) {
                        $query->where('category_id', $this->Category->id);
                    })
                    ->when($this->subCategory, function ($query) {
                        $query->where('sub_category_id', $this->subCategory->id);
                    })
                    ->orderBy('updated_at', 'desc')
                    ->take(20)->skip(count($this->requests))->get();
            }

            if (Configs::get('CarAgency_module', 0)) {
                $items = CarPurchaseRequest::where('status', 'confirmed')
                    ->when($this->MainCategory, function ($query) {
                        $query->where('main_category_id', $this->MainCategory->id);
                    })
                    ->when($this->Category, function ($query) {
                        $query->where('category_id', $this->Category->id);
                    })
                    ->when($this->subCategory, function ($query) {
                        $query->where('sub_category_id', $this->subCategory->id);
                    })
                    ->orderBy('updated_at', 'desc')
                    ->take(20)->skip(count($this->requests))->get();
            }

            $this->requests = $this->requests->concat($items);

            if (count($this->requests) < 19) {
                $this->loadMoreButton = false;
            }
        }

        if ($this->type == 'ad') {
            $ads = Ad::query();
            $ads->with('Neighborhood');
            $ads->where('status', 'published');

            if ($this->city_model) {
                $ads->where('city_id', $this->city_model->id);
            }

            if ($this->subCategory != null) {
                $ads->where('sub_category_id', $this->subCategory->id);
            } elseif ($this->Category) {
                $ads->where('category_id', $this->Category->id);
            } elseif ($this->MainCategory) {
                $ads->where('main_category_id', $this->MainCategory->id);
            }

            $selectedCities = $this->getSelectedCities();
            if (count($selectedCities) > 0) {
                $ads->whereIn('city_id', $selectedCities);
            } elseif (auth()->check() && auth()->user()->city_id) {
                $ads->where('city_id', auth()->user()->city_id);
            } elseif (Cookie::has('city')) {
                $ads->where('city_id', Cookie::get('city'));
            }

            if (isset($this->neighborhoods) && is_array($this->neighborhoods) && count($this->neighborhoods) > 0) {
                $ads->whereIn('neighborhood_id', $this->neighborhoods);
            }

            if ($this->query) {
                $ads->where('title', 'like', '%'.$this->query.'%');
            }

            $this->applyAdvancedFiltersToAdsQuery($ads);

            $this->applyAdsSorting($ads);
            $ads->skip($this->perPage)
                ->take(21)
                ->get();

            $newItems = $ads->get();

            $this->perPage = $this->perPage + 21;
            $this->ads = $this->ads->merge($newItems);

            if (count($newItems) < 21) {
                $this->endReached = true;
                $this->loadMoreButton = false;
            } else {
                $this->loadMoreButton = true;
            }
        }
    }

    public function changeType()
    {
        $this->requests = [];
        $this->ads = [];
        $this->loadMoreButton = true;

        if ($this->type === 'ad') {
            $this->get_ads();
        }

        if ($this->type === 'request') {
            $this->get_requests();
        }
    }

    public function get_requests()
    {
        $this->normalizeArchiveModels();
        if (! $this->MainCategory) {
            $this->requests = collect();

            return;
        }

        if (Configs::get('Wholesale_module', 0)) {
            $this->requests = PurchaseRequest::with(PurchaseRequest::relationsForList())
                ->where('status', 'confirmed')
                ->where('main_category_id', $this->MainCategory->id)
                ->orderBy('updated_at', 'desc')
                ->take(20)
                ->get();
        }

        if (Configs::get('CarAgency_module', 0)) {
            $this->requests = CarPurchaseRequest::where('status', 'confirmed')->where('main_category_id', $this->MainCategory->id)->orderBy('updated_at', 'desc')->take(20)->get();
        }
    }

    public function updatedQuery()
    {
        $this->perPage = 21;
        $this->ads = [];
        $this->loadMoreButton = false;
        $this->endReached = false;

        if ($this->type == 'ad') {
            $this->get_ads();
        }
    }

    public function updatedFilters()
    {
        $this->sanitizeFilters();
        $this->applyFilters();
    }

    public function updatedSortBy()
    {
        $this->applyFilters();
    }

    public function applyFilters()
    {
        $this->perPage = 21;
        $this->ads = [];
        $this->loadMoreButton = false;
        $this->endReached = false;

        if ($this->type == 'ad') {
            $this->get_ads();
        }
    }

    public function clearFilters()
    {
        $this->filters = [];
        $this->perPage = 21;
        $this->ads = [];
        $this->loadMoreButton = false;
        $this->endReached = false;

        if ($this->type == 'ad') {
            $this->get_ads();
        }
    }

    private function sanitizeFilters(): void
    {
        if (! is_array($this->filters) || empty($this->filters)) {
            return;
        }

        $fieldsCollection = $this->fields instanceof Collection ? $this->fields : collect($this->fields);

        foreach ($this->filters as $key => $value) {
            if ($value === null || $value === '' || $value === []) {
                unset($this->filters[$key]);

                continue;
            }

            $fieldId = str_replace(['_min', '_max', '_from', '_to'], '', (string) $key);
            $fieldType = $fieldsCollection->firstWhere('unique_id', $fieldId)?->type;

            if (in_array($fieldType, ['checkBox', 'feature'], true) && ! in_array($value, [true, 'true', 1, '1'], true)) {
                unset($this->filters[$key]);
            }
        }
    }

    private function syncNeighborhoodFilter(): void
    {
        $selectedCities = $this->getSelectedCities();
        if (count($selectedCities) !== 1) {
            $this->neighborhoodFilterOptions = [];
            unset($this->filters['neighborhoods']);
            $this->neighborhoods = [];

            return;
        }

        $cityId = (int) $selectedCities[0];
        if ($cityId <= 0) {
            $this->neighborhoodFilterOptions = [];
            unset($this->filters['neighborhoods']);
            $this->neighborhoods = [];

            return;
        }

        $options = Neighborhood::query()
            ->where('city_id', $cityId)
            ->orderBy('name')
            ->get(['id', 'name', 'description'])
            ->map(fn (Neighborhood $neighborhood) => [
                'id' => (string) $neighborhood->id,
                'name' => (string) $neighborhood->name,
                'description' => (string) ($neighborhood->description ?? ''),
            ])
            ->all();

        if (empty($options)) {
            $this->neighborhoodFilterOptions = [];
            unset($this->filters['neighborhoods']);
            $this->neighborhoods = [];

            return;
        }

        $this->neighborhoodFilterOptions = $options;
        $allowedIds = array_values(array_unique(array_column($options, 'id')));

        $selected = $this->filters['neighborhoods'] ?? [];
        if (is_string($selected)) {
            $selected = array_filter(explode('|', $selected), fn ($id) => $id !== '');
        }
        if (! is_array($selected)) {
            $selected = [];
        }

        $selected = array_values(array_unique(array_filter($selected, fn ($id) => ctype_digit((string) $id))));
        $selected = array_values(array_intersect($selected, $allowedIds));

        if (empty($selected)) {
            unset($this->filters['neighborhoods']);
            $this->neighborhoods = [];

            return;
        }

        $this->filters['neighborhoods'] = $selected;
        $this->neighborhoods = $selected;
    }

    private function getSelectedNeighborhoodIds(): array
    {
        $selected = data_get($this->filters, 'neighborhoods', []);
        if (is_string($selected)) {
            $selected = array_filter(explode('|', $selected), fn ($id) => $id !== '');
        }
        if (! is_array($selected)) {
            return [];
        }

        $selected = array_values(array_unique(array_filter($selected, fn ($id) => ctype_digit((string) $id))));

        return array_map('intval', $selected);
    }
}
