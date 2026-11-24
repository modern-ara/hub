<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use Illuminate\Support\Collection;
use Livewire\Component;

class LatestBlogPosts extends Component
{
    public Collection $posts;

    public function mount(): void
    {
        $this->posts = collect();

        if (!class_exists(\Modules\Blog\App\Models\Post::class)) {
            return;
        }

        $this->posts = \Modules\Blog\App\Models\Post::query()
            ->published()
            ->with('blogCategory:id,name,slug')
            ->latest()
            ->take(6)
            ->get();
    }

    public function render()
    {
        return view('listing::livewire.widgets.latest-blog-posts');
    }
}
