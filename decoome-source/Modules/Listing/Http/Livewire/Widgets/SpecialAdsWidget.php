<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use App\Helpers\Configs;
use App\Models\City;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;

class SpecialAdsWidget extends Component
{
    public $ads = [];

    public function placeholder()
    {
        if (file_exists(base_path('resources/views/custom/home.blade.php'))) {
            return <<<'HTML'
        <div></div>
        HTML;
        } else {
            return view('skeletons.vipAds');
        }
    }

    public function mount()
    {
        $selectedCities = $this->getSelectedCities();

        $ads = Ad::query()
            ->whereIn('status', ['published', 'pending_trade' , 'out_of_stock' , 'sold'])
            ->when(count($selectedCities) > 0, function ($query) use ($selectedCities) {
                return $query->whereIn('city_id', $selectedCities);
            })
            ->when(auth()->check() && auth()->user()->city_id && count($selectedCities) === 0, function ($query) {
                return $query->where('city_id', auth()->user()->city_id);
            })
            ->when(Cookie::has('city') && count($selectedCities) === 0, function ($query) {
                return $query->where('city_id', Cookie::get('city'));
            })
            ->join('specials', 'ads.id', '=', 'specials.ad_id')
            ->orderBy('specials.views', 'desc')
            ->take(20)
            ->inRandomOrder()
            ->get();

        $this->ads = $ads;
        $adIds = $ads->pluck('id')->toArray();

        if (!empty($adIds)) {
            DB::table('specials')
                ->whereIn('ad_id', $adIds)
                ->update(['views' => DB::raw('views + 1')]);
        }

        Cache::remember('update_special_ads_count', 300, function () {
            Configs::set('special_ads_count', DB::table('specials')->count());
        });

    }

    protected function getSelectedCities(): array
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

        return [];
    }

    public function render()
    {
        if (file_exists(base_path('resources/views/custom/specials_ads_widget.blade.php'))) {
            return view('custom.specials_ads_widget');
        } else {
            return view('listing::widgets.special-ads-widget');
        }
    }
}
