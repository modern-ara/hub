<?php

namespace App\Livewire\Sliders;

use App\Helpers\Configs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class HomeSlider extends Component
{
    public $slides = [];

    public function mount()
    {
        try {
            $query = DB::table('slides')->where('page', 'home');
            if (Configs::isMobile()) {
                $query->where('device', 'mobile');
            } else {
                $query->where('device', 'desktop');
            }

            if (Schema::hasColumn('slides', 'order')) {
                $query->orderBy('order')->orderByDesc('id');
            } else {
                $query->orderByDesc('id');
            }

            $this->slides = $query->get();
        } catch (\Exception $exception) {
            $this->slides = [];
        }

    }

    public function render()
    {
        return view('livewire.sliders.home-slider');
    }
}
