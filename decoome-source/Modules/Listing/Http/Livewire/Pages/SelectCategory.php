<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use Artesaos\SEOTools\Facades\SEOMeta;
use Livewire\Component;
use Modules\Listing\App\Models\Category;
use Modules\Listing\App\Models\MainCategory;
use Modules\Listing\App\Models\SubCategory;

class SelectCategory extends Component
{
    public $categories;

    public $keyword = '';

    public $categories_result = [];

    public $sub_categories_result = [];

    public function Mount()
    {
        if (
            Configs::get('DigitalFile_module', 0)
            && ! \Modules\DigitalFile\App\Support\DigitalFileSeller::canCreateAd(auth()->user())
        ) {
            session()->flash('info', __('digitalfile::digitalfile.seller_required'));
            $this->redirect(route('dashboard'), navigate: true);

            return;
        }

        SEOMeta::setTitle(__('ads.submit_ad_in', ['city' => $city->name ?? Configs::get('site_name')]));
        SEOMeta::setRobots('noindex,nofollow');
        $this->categories = MainCategory::select('name', 'slug', 'id', 'svg', 'allowed_users')->where('visibility', 'visible')->ordered()->get();
    }

    public function render()
    {
        return view('listing::ad.select_category');
    }

    public function search()
    {
        if ($this->keyword) {
            $this->categories = MainCategory::where('name', 'like', '%' . $this->keyword . '%')->where('visibility', 'visible')->get();
            $this->categories_result = [];
            $this->sub_categories_result = [];
            $this->categories_result = Category::where('name', 'like', '%' . $this->keyword . '%')->get();
            $this->sub_categories_result = SubCategory::where('name', 'like', '%' . $this->keyword . '%')->get();
        } else {
            $this->categories = MainCategory::ordered()->where('visibility', 'visible')->get();
            $this->categories_result = [];
            $this->sub_categories_result = [];
        }
    }
}
