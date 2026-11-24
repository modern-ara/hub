<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use App\Helpers\Configs;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\App\Models\Category;
use Modules\Listing\App\Models\MainCategory;
use Modules\Listing\App\Models\SubCategory;

class SearchWidget extends Component
{
    #[url]
    public $q;

    public $keyword;

    public $Main_categories_search_result = [];

    public $Categories_search_result = [];

    public $Sub_Categories_search_result = [];

    public $Ads_search_result = [];

    public $route;

    public function mount()
    {
        if ($this->q) {
            $this->keyword = $this->q;
            $this->search();
        }
    }

    public function render()
    {
        return view('livewire.search-widget');
    }

    public function updatedKeyword()
    {
        $this->search();
    }

    public function search()
    {
        if ($this->keyword) {
            $this->Main_categories_search_result = [];
            $this->Categories_search_result = [];
            $this->Sub_Categories_search_result = [];
            $this->Ads_search_result = [];
            // Search
            $this->Main_categories_search_result = MainCategory::where('name', 'like', '%' . $this->keyword . '%')->get();
            $this->Categories_search_result = Category::where('name', 'like', '%' . $this->keyword . '%')->get();
            $this->Sub_Categories_search_result = SubCategory::where('name', 'like', '%' . $this->keyword . '%')->get();
            $this->Ads_search_result = Ad::query()
                ->where(function ($query) {
                    $query->where('title', 'like', '%' . $this->keyword . '%');

                    if (Configs::get('search_in_ad_description', 1)) {
                        $query->orWhere('description', 'like', '%' . $this->keyword . '%');
                    }
                })
                ->get();
        } else {
            $this->Main_categories_search_result = [];
            $this->Categories_search_result = [];
            $this->Sub_Categories_search_result = [];
            $this->Ads_search_result = [];
        }
        $this->setRoute();
    }

    public function setRoute()
    {
        $this->route = route('search_result') . '?q=' . $this->keyword;
    }

    public function query()
    {
        $this->q = $this->keyword;
        $this->setRoute();
        $this->redirect($this->route);
    }
}
