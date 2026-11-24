<?php

namespace Modules\Listing\Http\Livewire\Widgets;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;

class VisitStatsWidget extends Component
{
    public int $todayViews = 0;

    public int $weeklyViews = 0;

    public int $monthlyViews = 0;

    public int $totalAdsRegistered = 0;

    public function mount(): void
    {
        $stats = Cache::remember('listing:visit-stats:hourly', now()->addHour(), function () {
            $now = Carbon::now();

            return [
                'today' => DB::table('views')
                    ->where('viewable_type', 'Modules\Listing\App\Models\Ad')
                    ->whereBetween('viewed_at', [Carbon::today(), $now])
                    ->count(),
                'weekly' => DB::table('views')
                    ->where('viewable_type', 'Modules\Listing\App\Models\Ad')
                    ->whereBetween('viewed_at', [Carbon::now()->startOfWeek(), $now])
                    ->count(),
                'monthly' => DB::table('views')
                    ->where('viewable_type', 'Modules\Listing\App\Models\Ad')
                    ->whereBetween('viewed_at', [Carbon::now()->startOfMonth(), $now])
                    ->count(),
                'total_ads_registered' => (int)(Ad::query()->latest('id')->value('id') ?? 0),
            ];
        });

        $this->todayViews = (int)($stats['today'] ?? 0);
        $this->weeklyViews = (int)($stats['weekly'] ?? 0);
        $this->monthlyViews = (int)($stats['monthly'] ?? 0);
        $this->totalAdsRegistered = (int)($stats['total_ads_registered'] ?? 0);
    }

    public function render()
    {
        return view('listing::livewire.widgets.visit-stats-widget');
    }
}
