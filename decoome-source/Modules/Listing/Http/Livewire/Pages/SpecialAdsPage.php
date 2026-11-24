<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;

class SpecialAdsPage extends Component
{
    public $ads = [];

    public $pinned_counts = 0;

    public $perPage = 20;

    public $page = 1;

    public $loadMoreButton = false;

    public function mount()
    {
        SEOMeta::setTitle(__('ads.special_ads') . ' ' . Configs::get('site_name'));
        $this->loadAds();
    }

    public function loadAds()
    {
        $this->ads = AD::whereIn('status', ['published', 'pending_trade' , 'out_of_stock' , 'sold'])
            ->orderBy('specials.views', 'asc')
            ->join('specials', 'ads.id', '=', 'specials.ad_id')
            ->take($this->perPage * $this->page)
            ->inRandomOrder()
            ->get();
    }

    public function render()
    {
        if (count($this->ads) % 20 || count($this->ads) > 20) {
            $this->loadMoreButton = false;
        }

        foreach ($this->ads as $ad) {
            DB::table('specials')
                ->where('ad_id', $ad->id)
                ->increment('views', 1);
        }

        return view('livewire.special-ads-page');
    }

    public function loadMore()
    {
        $this->page++;
        $this->loadAds();
    }
}
