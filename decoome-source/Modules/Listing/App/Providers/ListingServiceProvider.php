<?php

namespace Modules\Listing\App\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\Listing\App\Console\GenerateAdsThumbs;
use Modules\Listing\App\Console\SendAdRenewalReminders;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\Http\Livewire\Ad\AdFeatures;
use Modules\Listing\Http\Livewire\Ad\Components\SimilarAdsWidget;
use Modules\Listing\Http\Livewire\Ad\DashboardEditAdImages;
use Modules\Listing\Http\Livewire\Ad\Edit\ChangeCategoryAndCity;
use Modules\Listing\Http\Livewire\Widgets\ArchivesCategoriesSlider;
use Modules\Listing\Http\Livewire\Widgets\LocationFilter;
use Modules\Listing\Http\Livewire\Widgets\SpecialAdsWidget;
use Modules\Listing\Http\Livewire\Widgets\StatsWidget;
use Modules\Listing\Http\Livewire\Widgets\VisitStatsWidget;

class ListingServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Listing';

    protected string $moduleNameLower = 'listing';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {

        Ad::automaticallyEagerLoadRelationships();

        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        // $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/migrations'));

        Livewire::component('listing::widgets.LocationFilter', LocationFilter::class);
        Livewire::component('listing::ad.components.SimilarAdsWidget', SimilarAdsWidget::class);
        Livewire::component('listing::widgets.archives-categories-slider', ArchivesCategoriesSlider::class);
        Livewire::component('listing::ad.ad-features', AdFeatures::class);
        Livewire::component('listing::Ad\DashboardEditAdImages', DashboardEditAdImages::class);
        Livewire::component('listing::widgets.SpecialAdsWidget', SpecialAdsWidget::class);
        Livewire::component('listing::widgets.stats-widget', StatsWidget::class);
        Livewire::component('listing::widgets.visit-stats-widget', VisitStatsWidget::class);
        Livewire::component('listing::ad.edit.change-category-and-city', ChangeCategoryAndCity::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        $this->commands([
            GenerateAdsThumbs::class,
            SendAdRenewalReminders::class,
        ]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        $this->app->booted(function () {
            $schedule = $this->app->make(Schedule::class);
            $schedule->command('listing:send-ad-renewal-reminders')
                ->hourly()
                ->withoutOverlapping();
        });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'lang'));
        }
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->moduleNameLower);
        $sourcePath = module_path($this->moduleName, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);

        $componentNamespace = str_replace('/', '\\', config('modules.namespace').'\\'.$this->moduleName.'\\'.config('modules.paths.generator.component-class.path'));
        Blade::componentNamespace($componentNamespace, $this->moduleNameLower);
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->moduleNameLower)) {
                $paths[] = $path.'/modules/'.$this->moduleNameLower;
            }
        }

        return $paths;
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([module_path($this->moduleName, 'config/config.php') => config_path($this->moduleNameLower.'.php')], 'config');
        // $this->mergeConfigFrom(module_path($this->moduleName, 'config/config.php'), $this->moduleNameLower);
    }
}
