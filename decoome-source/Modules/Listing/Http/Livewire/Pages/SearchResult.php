<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use App\Models\City;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\App\Models\Category;
use Modules\Listing\App\Models\MainCategory;
use Modules\Listing\App\Models\SubCategory;

class SearchResult extends Component
{
    #[url]
    public $q;

    public $query;

    public $city;

    public $title;

    public $ads;

    public $pinned_counts;

    public $loadMoreButton = false;
    #[Locked]
    public $neighborhoods = [];
    public $pinned_ads = [];
    public $categorySuggestion = null;

    public function mount()
    {
        $this->query = is_string($this->q) ? trim($this->q) : $this->q;

        if ($redirectResponse = $this->resolveCategoryRedirect()) {
            return $redirectResponse;
        }

        $this->get_ads();
        $this->title = __('ui.search_result_for') . ' ' . $this->query;
        if (request()->session()->get('selected_neighborhoods')) {
            $this->neighborhoods = explode('|', request()->session()->get('selected_neighborhoods'));
        }

        // Get selected cities from session or fallback to cookie
        $selectedCities = $this->getSelectedCities();
        if (count($selectedCities) == 1 && !$this->city) {
            $this->city = $selectedCities[0];
        }

        if ($this->query) {
            SEOMeta::setTitle(__('ui.search_result_for') . ' ' . $this->query);
        } else {
            SEOMeta::setTitle(__('ui.search'));
        }
    }

    protected function resolveCategoryRedirect()
    {
        $term = trim((string) $this->query);
        if ($term === '') {
            return null;
        }

        $subCategory = SubCategory::query()
            ->with('category.mainCategory:id,slug')
            ->where('name', $term)
            ->first();

        if ($subCategory && $subCategory->category?->mainCategory) {
            return redirect()->route('showMainCategoryCountry', [
                'MainCategory' => $subCategory->category->mainCategory->slug,
                'Category' => $subCategory->category->slug,
                'SubCategory' => $subCategory->slug,
            ]);
        }

        $category = Category::query()
            ->with('mainCategory:id,slug')
            ->where('name', $term)
            ->first();

        if ($category && $category->mainCategory) {
            return redirect()->route('showMainCategoryCountry', [
                'MainCategory' => $category->mainCategory->slug,
                'Category' => $category->slug,
            ]);
        }

        $mainCategory = MainCategory::query()
            ->where('name', $term)
            ->first();

        if ($mainCategory) {
            return redirect()->route('showMainCategoryCountry', [
                'MainCategory' => $mainCategory->slug,
            ]);
        }

        return null;
    }

    protected function getSelectedCities()
    {
        $selectedCities = session()->get('selected_cities');
        $cityIds = [];
        if ($selectedCities && is_string($selectedCities) && strlen($selectedCities) > 0) {
            $cityIds = array_filter(explode('|', $selectedCities), fn($id) => !empty($id));
        }

        $selectedCountryIds = session()->get('selected_country_ids');
        if ($selectedCountryIds && is_string($selectedCountryIds) && strlen($selectedCountryIds) > 0) {
            $countryCityIds = DB::table('cities')
                ->join('provinces', 'cities.province_id', '=', 'provinces.id')
                ->whereIn('provinces.country_id', array_filter(explode('|', $selectedCountryIds), fn($id) => !empty($id)))
                ->pluck('cities.id')
                ->map(fn($id) => (string) $id)
                ->all();

            $cityIds = array_values(array_unique(array_merge($cityIds, $countryCityIds)));
        }

        if (!empty($cityIds)) {
            $validCityIds = City::query()
                ->whereIn('id', $cityIds)
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->all();

            $validCityIds = array_values(array_unique($validCityIds));

            if (count($validCityIds) !== count(array_unique($cityIds))) {
                if (!empty($validCityIds)) {
                    session()->put('selected_cities', implode('|', $validCityIds));
                } else {
                    session()->forget('selected_cities');
                }
            }

            if (!empty($validCityIds)) {
                return $validCityIds;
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

    public function get_ads(): void
    {
        $selectedCities = $this->getSelectedCities();
        // OLD
        /*
         $pinned_ads = AD::with('Neighborhood')->where('status', 'published')
            ->when(isset($this->neighborhoods) && is_array($this->neighborhoods) && count($this->neighborhoods) > 0, function ($query) {
                return $query->whereIn('neighborhood_id', $this->neighborhoods);
            })
            ->when(Cookie::has('city'), function ($query) {
                return $query->where('city_id', Cookie::get('city'));
            })
            ->orderBy('pinned_ads.views', 'asc')
            ->when($this->city, function ($query) {
                $query->where('city_id', $this->city);
            })
            ->when($this->query, function ($query) {
                $query->where('title', 'like', '%' . $this->query . '%')
                    ->orWhere('description', 'like', '%' . $this->query . '%');
            })
            ->join('pinned_ads', 'ads.id', '=', 'pinned_ads.ad_id')
            ->take(2)
            ->get();

        foreach ($pinned_ads as $ad) {
            DB::table('pinned_ads')
                ->where('id', $ad->id)
                ->increment('views', 1);
        }

        $this->pinned_counts = $pinned_ads->count();
        $this->pinned_ads = $pinned_ads->pluck('ad_id')->toArray();

        $ads = Ad::query();
        $ads->with('Neighborhood');
        $ads->whereIn('status', ['published', 'pending_trade' , 'out_of_stock' , 'sold'])->whereNotIn('id', $this->pinned_ads);

        if ($this->query) {
            $ads->where('title', 'like', '%' . $this->query . '%')
                ->orWhere('description', 'like', '%' . $this->query . '%');
        }


        if (isset($this->neighborhoods) && is_array($this->neighborhoods) && count($this->neighborhoods) > 0) {
            $ads->whereIn('neighborhood_id', $this->neighborhoods);
        }

        $ads->orderBy('published_at', 'desc')
            ->whereNotIn('id', $this->pinned_ads)
            ->take(21)
            ->get();


        $ads = $pinned_ads->concat($ads->get());
        $this->ads = $ads;

        if ($this->ads->count() < 21) {
            $this->loadMoreButton = false;
            $this->endReached = true;
        } else {
            $this->loadMoreButton = true;
            $this->endReached = false;
        }
         */

        // دریافت pinned ads
        $pinned_ads_query = Ad::with('Neighborhood')
            ->join('pinned_ads', 'ads.id', '=', 'pinned_ads.ad_id')
            ->where('ads.status', 'published')
            ->when(!empty($this->neighborhoods), function ($query) {
                $query->whereIn('ads.neighborhood_id', $this->neighborhoods);
            })
            ->when(count($selectedCities) > 0, function ($query) use ($selectedCities) {
                $query->whereIn('ads.city_id', $selectedCities);
            })
            ->when(Cookie::has('city') && count($selectedCities) == 0, function ($query) {
                $query->where('ads.city_id', Cookie::get('city'));
            })
            ->when($this->city, function ($query) {
                $query->where('ads.city_id', $this->city);
            })
            ->when($this->query, function ($query) {
                $this->applyAdSearch($query, 'ads.');
            })
            ->orderBy('pinned_ads.views', 'asc')
            ->take(2);

        $pinned_ads = $pinned_ads_query->get();


        DB::table('pinned_ads')
            ->whereIn('id', $pinned_ads->pluck('id'))
            ->increment('views');

        $this->pinned_counts = $pinned_ads->count();
        $this->pinned_ads = $pinned_ads->pluck('ad_id')->toArray();


        $ads = Ad::with('Neighborhood')
            ->whereIn('status', ['published', 'pending_trade' , 'out_of_stock' , 'sold'])
            ->whereNotIn('id', $this->pinned_ads)
            ->when($this->query, function ($query) {
                $this->applyAdSearch($query);
            })
            ->when(!empty($this->neighborhoods), function ($query) {
                $query->whereIn('neighborhood_id', $this->neighborhoods);
            })
            ->when(count($selectedCities) > 0, function ($query) use ($selectedCities) {
                $query->whereIn('city_id', $selectedCities);
            })
            ->when(Cookie::has('city') && count($selectedCities) == 0, function ($query) {
                $query->where('city_id', Cookie::get('city'));
            })
            ->orderBy('published_at', 'desc')
            ->take(21)
            ->get();

// ترکیب pinned و ads
        $this->ads = $pinned_ads->concat($ads);
        $this->updateCategorySuggestion();

// وضعیت دکمه "بارگذاری بیشتر"
        $count = $this->ads->count();
        $this->loadMoreButton = $count >= 21;
        $this->endReached = $count < 21;

    }

    public function render()
    {
        $this->js('getViewedAds();');
        return view('livewire.pages.search-result');
    }

    public function loadMore()
    {
        $selectedCities = $this->getSelectedCities();
        $ads = Ad::with('Neighborhood')
            ->where('status', 'published')
            ->whereNotIn('id', $this->pinned_ads)
            ->when($this->query, function ($query) {
                $this->applyAdSearch($query);
            })
            ->when(!empty($this->neighborhoods), function ($query) {
                $query->whereIn('neighborhood_id', $this->neighborhoods);
            })
            ->when(count($selectedCities) > 0, function ($query) use ($selectedCities) {
                $query->whereIn('city_id', $selectedCities);
            })
            ->when(Cookie::has('city') && count($selectedCities) == 0, function ($query) {
                $query->where('city_id', Cookie::get('city'));
            })
            ->orderBy('published_at', 'desc')
            ->skip($this->ads->count())
            ->take(21)
            ->get();

        $this->ads = $this->ads->merge($ads);
        $this->updateCategorySuggestion();

        if ($ads->count() < 21) {
            $this->loadMoreButton = false;
            $this->endReached = true;
        }
    }

    protected function applyAdSearch($query, string $columnPrefix = ''): void
    {
        $query->where(function ($searchQuery) use ($columnPrefix) {
            $searchQuery->where($columnPrefix . 'title', 'like', '%' . $this->query . '%');

            if (Configs::get('search_in_ad_description', 1)) {
                $searchQuery->orWhere($columnPrefix . 'description', 'like', '%' . $this->query . '%');
            }
        });
    }

    protected function updateCategorySuggestion(): void
    {
        $this->categorySuggestion = null;

        if (!($this->ads instanceof \Illuminate\Support\Collection)) {
            return;
        }

        $ads = $this->ads->filter(fn($ad) => $ad instanceof Ad)->values();
        if ($ads->count() <= 1) {
            return;
        }

        $subCategoryIds = $ads->pluck('sub_category_id');
        $categoryIds = $ads->pluck('category_id');
        $mainCategoryIds = $ads->pluck('main_category_id');

        $allHaveSubCategory = $subCategoryIds->every(fn($id) => !empty($id));
        $allHaveCategory = $categoryIds->every(fn($id) => !empty($id));
        $allHaveMainCategory = $mainCategoryIds->every(fn($id) => !empty($id));

        if ($allHaveSubCategory && $subCategoryIds->unique()->count() === 1) {
            $subCategory = SubCategory::query()
                ->with('category.mainCategory:id,slug')
                ->select(['id', 'name', 'slug', 'category_id'])
                ->find($subCategoryIds->first());

            if ($subCategory && $subCategory->category?->mainCategory) {
                $this->categorySuggestion = [
                    'url' => route('showMainCategoryCountry', [
                        'MainCategory' => $subCategory->category->mainCategory->slug,
                        'Category' => $subCategory->category->slug,
                        'SubCategory' => $subCategory->slug,
                    ]),
                    'label' => $subCategory->name,
                ];
                return;
            }
        }

        if ($allHaveCategory && $categoryIds->unique()->count() === 1) {
            $category = Category::query()
                ->with('mainCategory:id,slug')
                ->select(['id', 'name', 'slug', 'main_category_id'])
                ->find($categoryIds->first());

            if ($category && $category->mainCategory) {
                $this->categorySuggestion = [
                    'url' => route('showMainCategoryCountry', [
                        'MainCategory' => $category->mainCategory->slug,
                        'Category' => $category->slug,
                    ]),
                    'label' => $category->name,
                ];
                return;
            }
        }

        if ($allHaveMainCategory && $mainCategoryIds->unique()->count() === 1) {
            $mainCategory = MainCategory::query()
                ->select(['id', 'name', 'slug'])
                ->find($mainCategoryIds->first());

            if ($mainCategory) {
                $this->categorySuggestion = [
                    'url' => route('showMainCategoryCountry', [
                        'MainCategory' => $mainCategory->slug,
                    ]),
                    'label' => $mainCategory->name,
                ];
            }
        }
    }
}
