<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use App\Helpers\Configs;
use Livewire\Component;

class StatsWidget extends Component
{
    public $views;

    public bool $listingModuleEnabled = false;

    public function Mount()
    {
        $this->listingModuleEnabled = (bool) Configs::get('Listing_module', 0);

        if (!$this->listingModuleEnabled) {
            return;
        }

        $this->views = Configs::get('views', 1);
    }

    public function render()
    {
        if (!$this->listingModuleEnabled) {
            return view('livewire.stats-widget');
        }

        if (is_numeric($this->views)) {
            Configs::set('views', $this->views + 1);
        } else {
            Configs::set('views', rand(1, 1000));
            $this->views = 0;
        }

        return view('livewire.stats-widget');
    }
}
