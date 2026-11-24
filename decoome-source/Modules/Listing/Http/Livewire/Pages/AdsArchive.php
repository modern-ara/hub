<?php

namespace Modules\Listing\Http\Livewire\Pages;

use Livewire\Attributes\Locked;
use Livewire\Component;

class AdsArchive extends Component
{
    public $ads;

    #[Locked]
    public $loadMoreButton = false;

    public function Mount($ads)
    {
    }

    public function render()
    {
        return view('listing::livewire.pages.ads-archive');
    }
}
