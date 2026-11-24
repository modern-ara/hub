<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // QUEUE
        /*
        Artisan::call('queue:work --queue=high,default,low --stop-when-empty');

        $schedule->command('queue:work --queue=high --stop-when-empty')->everyFiveMinutes();
        $schedule->command('queue:work --queue=high,default,low --stop-when-empty')->everyTenMinutes();

        // Delete Expired Data
        $schedule->command('app:remove_expired_data')->everyTenMinutes();

        // Site Map
        $schedule->command('sitemap:update')->hourly();

        // Cache
        $schedule->command('cache:clear')->daily();

        // organize ads ( Delete Expired Ads and ... )
        $schedule->command('app:organize_ads')->hourly();

        // Clear Caches
        $schedule->command('cache:clear')->daily();

        // Delete old Notifications and Notes
        $schedule->command('app:delete_old_notifications')->daily();

        // Clear Log
        $schedule->command('log:clear')->daily();

        // Disable Debug mode on production
        $schedule->command('app:disable_debug')->everyTwoHours();

        $schedule->command('app:auto-liker')->hourly();

        // Cron Job Checker
        \App\Http\Controllers\Core\ScheduleController::cron_job_checker();

        // Queue retry
        $schedule->command('queue:work --stop-when-empty')->everyTenMinutes()->withoutOverlapping();
        $schedule->command('queue:retry all')->everyFourHours()->withoutOverlapping();
        */
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}