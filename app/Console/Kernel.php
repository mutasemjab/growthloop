<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Run AI suggestions every Monday at 8am
        $schedule->command('growthloop:suggestions')
            ->weeklyOn(1, '08:00')
            ->withoutOverlapping()
            ->runInBackground();

        // Generate weekly growth plans every Monday at 9am
        $schedule->command('growthloop:growth-plans')
            ->weeklyOn(1, '09:00')
            ->withoutOverlapping()
            ->runInBackground();

        // Refresh customer segments daily at midnight
        $schedule->call(function () {
            \App\Models\Business::where('is_active', true)->each(function ($business) {
                app(\App\Services\LoyaltyService::class)->refreshSegments($business);
            });
        })->daily()->name('refresh-segments')->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
