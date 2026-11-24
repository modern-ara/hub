<?php

namespace App\Livewire\Widgets;

use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class ProfileWidget extends Component
{
    public $has_notification = false;

    public $show_city;

    public function Mount()
    {
        if (auth()->check()) {
            if (auth()->user()->notifications_count && request()->route()->getName() == 'home') {
                $this->has_notification = true;
            } else {
                $this->has_notification = false;
            }
        }

        $this->show_city = Cookie::get('city') ?? auth()->user()->city_id ?? null;
    }

    public function render()
    {
        return view('listing::widgets.profile-widget');
    }

    public function notifications()
    {
        auth()->user()->update([
            'notifications_count' => 0,
        ]);

        $this->has_notification = false;

        $this->redirectRoute('notifications', navigate: true);

    }

    public function removeCity()
    {
        Cookie::expire('city_name');
        Cookie::expire('city');
        if (auth()->check()) {
            auth()->user()->update([
                'city_name' => null,
                'city_id' => null,
            ]);
        }

        $this->redirectRoute('home', navigate: true);
    }
}
