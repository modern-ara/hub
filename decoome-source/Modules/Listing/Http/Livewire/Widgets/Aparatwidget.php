<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use Livewire\Component;

class Aparatwidget extends Component
{
    public $video;

    public function mount($aparat_video_id)
    {
        try {
            $url = 'https://www.aparat.com/etc/api/video/videohash/' . $aparat_video_id;
            $json = json_decode(file_get_contents($url), true)['video'];
            $this->video = end($json['file_link_all'])['urls'][0];
        } catch (\Exception $exception) {
        }
    }

    public function render()
    {
        return view('livewire.aparatwidget');
    }
}