<?php

namespace Custom\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class CustomServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (file_exists(__DIR__ . '/../routes/console.php')) {
            $this->app->booted(function (): void {
                require_once __DIR__ . '/../routes/console.php';
            });
        }

        // Register custom migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Register custom views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'custom');

        // Register anonymous blade components from custom/resources/views/components
        $componentsPath = __DIR__ . '/../resources/views/components';
        if (is_dir($componentsPath)) {
            Blade::anonymousComponentPath($componentsPath);
        }

        if (file_exists(base_path('custom/routes/web.php'))) {
            // Register custom routes
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        }

        // Load Livewire Components if file exists
        if (file_exists(__DIR__ . '/LivewireComponents.php')) {
            require __DIR__ . '/LivewireComponents.php';
        }

        // Make service provider available for require files
        $serviceProvider = $this;

        // Load runningInConsole file if exists (for console-specific code)
        if (file_exists(__DIR__ . '/runningInConsole.php')) {
            require __DIR__ . '/runningInConsole.php';
        }

        // Load custom boot file if exists (for general boot code)
        if (file_exists(__DIR__ . '/boot.php')) {
            require __DIR__ . '/boot.php';
        }
    }
}
