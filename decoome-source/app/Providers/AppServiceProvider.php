<?php

namespace App\Providers;

use Modules\Listing\App\Models\Ad;
use App\Policies\AdPolicy;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('path.public', function () {
            return base_path() . '/public_html';
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Ad::class, AdPolicy::class);
        Schema::defaultStringLength(191);
        URL::defaults(['archive' => 'category']);

        Blade::directive('configs', function ($expression) {
            $parts = explode(',', str_replace(['(', ')', ' '], '', $expression));
            $configName = trim($parts[0], "'\"");
            $defaultValue = isset($parts[1]) ? trim($parts[1], "'\"") : 'null';
            return "<?php echo App\\Helpers\\Configs::get('{$configName}') ?? {$defaultValue}; ?>";
});

// Blade directive for formatting dates based on locale
Blade::directive('formatDate', function ($expression) {
return "<?php
                \$__date = {$expression};
                \$__locale = app()->getLocale();
                if (\$__locale === 'fa' && class_exists('\\Hekmatinasser\\Verta\\Verta')) {
                    echo \\Hekmatinasser\\Verta\\Verta::instance(\$__date)->format('Y/m/d H:i');
                } elseif (\$__locale === 'ar') {
                    echo \$__date->locale('ar')->translatedFormat('Y/m/d H:i');
                } else {
                    echo \$__date->format('Y/m/d H:i');
                }
            ?>";
});

// Blade directive for human-readable dates based on locale
Blade::directive('formatDateHuman', function ($expression) {
return "<?php
                \$__date = {$expression};
                \$__locale = app()->getLocale();
                if (\$__locale === 'fa' && class_exists('\\Hekmatinasser\\Verta\\Verta')) {
                    echo \\Hekmatinasser\\Verta\\Verta::instance(\$__date)->formatDifference();
                } elseif (\$__locale === 'ar') {
                    echo \$__date->locale('ar')->diffForHumans();
                } else {
                    echo \$__date->diffForHumans();
                }
            ?>";
});

// Blade directive for direct date display based on locale
Blade::directive('formatDateDirect', function ($expression) {
return "<?php
                \$__date = {$expression};
                \$__locale = app()->getLocale();
                if (\$__locale === 'fa' && class_exists('\\Hekmatinasser\\Verta\\Verta')) {
                    echo \\Hekmatinasser\\Verta\\Verta::instance(\$__date)->format('Y/m/d H:i');
                } elseif (\$__locale === 'ar') {
                    echo \$__date->locale('ar')->translatedFormat('Y/m/d H:i');
                } else {
                    echo \$__date->format('Y/m/d H:i');
                }
            ?>";
});

}
}
