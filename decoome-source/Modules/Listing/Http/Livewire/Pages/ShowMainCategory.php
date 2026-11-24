<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use App\Models\City;
use Artesaos\SEOTools\Facades\SEOMeta;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\App\Models\MainCategory;

class ShowMainCategory extends Component
{
    public $city;

    public $endReached;

    public $query;

    public $ads;

    public $MainCategory;

    public $category;

    public $title;
    public $loadMoreButton = false;
    public $SEO_title;
    private $perPage = 21;

    public function Mount(MainCategory $MainCategory, ?City $city = null): void
    {
        $this->MainCategory = $MainCategory;
        if ($this->city) {
            $this->city = $city;
        }

        $this->title = (dynamic_text('ads.ads_of') . ' ' . $MainCategory->name . ' ' . $city->name);
        $this->SEO_title = (dynamic_text('ads.ads_of') . ' ' . $MainCategory->name . ' ' . $city->name);

        SEOMeta::setTitle($this->SEO_title);
        SEOMeta::setDescription(Configs::get('site_slogan', 'site_slogan'));
        $this->get_ads();

    }

    public function get_ads(): void
    {
        session()->reflash();
        $this->ads = Ad::where('main_category_id', $this->MainCategory->id)
            ->where('status', '=', 'published')
            ->when($this->city, function ($query) {
                return $query->where('city_id', '=', $this->city->id ?? $this->city);
            })
            ->when($this->category, function ($query) {
                return $query->where('category_id', '=', $this->category);
            })
            ->with('category:id,name')
            ->orderBy('published_at', 'desc')
            ->take($this->perPage)
            ->get();

        if ($this->ads->count() < 21) {
            $this->loadMoreButton = false;
            $this->endReached = true;
        } else {
            $this->loadMoreButton = true;
            $this->endReached = false;
        }
    }

    public function render()
    {
        return view('listing::category.main_category_index');
    }

    public function loadMore()
    {
        $this->perPage += 21;
        $newItems = Ad::where('main_category_id', $this->MainCategory->id)
            ->when($this->city, function ($query) {
                return $query->where('city_id', '=', $this->city->id ?? $this->city);
            })
            ->when($this->category, function ($query) {
                return $query->where('category_id', '=', $this->category);
            })
            ->when($this->query, function ($query) {
                return $query->where('title', 'like', '%' . $this->query . '%');
            })
            ->where('status', '=', 'published')
            ->orderBy('published_at', 'desc')
            ->latest()
            ->paginate(21, ['*'], 'page', $this->perPage / 21)
            ->items();

        $this->ads = $this->ads->merge($newItems);
        if (count($newItems) > 20) {
            $this->endReached = false;
            $this->loadMoreButton = true;
        } else {
            $this->endReached = true;
            $this->loadMoreButton = true;
        }
    }
}
