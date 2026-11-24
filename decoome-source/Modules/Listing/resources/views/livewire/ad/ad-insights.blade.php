@php
    use Carbon\Carbon;
    use Hekmatinasser\Verta\Verta;

    $periods = [
        'week' => ['label' => '۷ روز اخیر', 'data' => $viewStats['week'] ?? []],
        'month' => ['label' => 'یک ماه اخیر', 'data' => $viewStats['month'] ?? []],
        'year' => ['label' => 'یک سال اخیر', 'data' => $viewStats['year'] ?? []],
    ];

    $insightsChartConfigs = collect($periods)->mapWithKeys(function (array $period, string $key) {
        $data = collect($period['data'])->map(function (array $item) use ($key) {
            $date = Carbon::parse($item['date'] . ($key === 'year' ? '-01' : ''));

            return [
                'date' => app()->getLocale() === 'fa'
                    ? (new Verta($date))->format($key === 'year' ? 'Y/m' : 'Y/m/d')
                    : $date->format($key === 'year' ? 'Y-m' : 'Y-m-d'),
                'views' => $item['views'],
            ];
        });

        return [$key => [
            'type' => 'line',
            'data' => [
                'labels' => $data->pluck('date')->values(),
                'datasets' => [[
                    'label' => $period['label'],
                    'data' => $data->pluck('views')->values(),
                    'borderColor' => '#4f46e5',
                    'backgroundColor' => 'rgba(79, 70, 229, 0.14)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => $key === 'year' ? 3 : 2,
                ]],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'legend' => ['display' => false],
                    'tooltip' => [
                        'bodyFont' => ['family' => 'IRANSans, IranYekan, IranYekanX, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif', 'size' => 14],
                        'titleFont' => ['family' => 'IRANSans, IranYekan, IranYekanX, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif', 'size' => 14],
                    ],
                ],
                'scales' => [
                    'x' => ['ticks' => ['maxRotation' => 0, 'autoSkip' => true, 'font' => ['family' => 'IRANSans, IranYekan, IranYekanX, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif', 'size' => 12]]],
                    'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0, 'font' => ['family' => 'IRANSans, IranYekan, IranYekanX, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif', 'size' => 12]]],
                ],
            ],
        ]];
    })->all();
@endphp

<div class="mt-4 rounded-2xl bg-white p-4 dark:bg-slate-900">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-800 dark:text-white">آمار بازدید آگهی</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">نمایش بازدیدها در بازه‌های زمانی مختلف</p>
        </div>
    </div>

    <div wire:ignore id="ad-insights-chart-{{ $ad->id }}" data-chart-configs='@json($insightsChartConfigs)'
         class="border-t border-slate-100 pt-4 dark:border-slate-800">
        <div class="mb-3 flex flex-wrap gap-2" data-chart-controls role="tablist" aria-label="بازه زمانی آمار بازدید">
            @foreach($periods as $key => $period)
                <button type="button" data-chart-range="{{ $key }}"
                        @class([
                            'rounded-lg px-3 py-2 text-xs font-medium transition-colors',
                            'bg-indigo-600 text-white' => $key === 'month',
                            'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $key !== 'month',
                        ])
                        aria-label="نمایش آمار بازدید {{ $period['label'] }}">
                    {{ $period['label'] }}
                </button>
            @endforeach
        </div>

        <div data-chart-canvas class="h-72">
            <canvas class="h-full w-full"></canvas>
        </div>
    </div>
</div>

@script
<script>
    window.initializeAdInsightsChart = () => {
        const chartContainer = document.getElementById('ad-insights-chart-{{ $ad->id }}');
        if (!chartContainer) return;

        const chartConfigs = JSON.parse(chartContainer.dataset.chartConfigs);
        const canvas = chartContainer.querySelector('canvas');

        const renderChart = (range) => {
            const existingChart = typeof Chart.getChart === 'function' ? Chart.getChart(canvas) : null;
            if (existingChart) existingChart.destroy();

            new Chart(canvas.getContext('2d'), chartConfigs[range]);

            chartContainer.querySelectorAll('[data-chart-range]').forEach((button) => {
                const isActive = button.dataset.chartRange === range;
                button.classList.toggle('bg-indigo-600', isActive);
                button.classList.toggle('text-white', isActive);
                button.classList.toggle('bg-slate-100', !isActive);
                button.classList.toggle('text-slate-600', !isActive);
                button.classList.toggle('dark:bg-slate-800', !isActive);
                button.classList.toggle('dark:text-slate-300', !isActive);
            });
        };

        const initializeChart = () => {
            renderChart('month');
            chartContainer.querySelectorAll('[data-chart-range]').forEach((button) => {
                button.onclick = () => renderChart(button.dataset.chartRange);
            });
        };

        if (window.Chart) {
            initializeChart();
            return;
        }

        const currentScript = document.querySelector('script[data-chart-js]');
        if (currentScript) {
            currentScript.addEventListener('load', initializeChart, {once: true});
            return;
        }

        const chartScript = document.createElement('script');
        chartScript.src = '/assets/js/chart.js';
        chartScript.dataset.chartJs = 'true';
        chartScript.onload = initializeChart;
        document.head.appendChild(chartScript);
    };

    const scheduleAdInsightsChart = () => setTimeout(() => window.initializeAdInsightsChart(), 0);
    document.addEventListener('livewire:navigated', scheduleAdInsightsChart);
    scheduleAdInsightsChart();
</script>
@endscript
