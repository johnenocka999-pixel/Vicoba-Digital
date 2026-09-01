<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('vicoba:remind-meetings')->dailyAt('06:00');
        $schedule->command('vicoba:backup')->weeklyOn(7, '02:00');
        $schedule->command('vicoba:process-contributions')->weeklyOn(1, '08:00');
        $schedule->command('vicoba:apply-penalties')->dailyAt('23:00');
        $schedule->command('vicoba:fine-reminders')->dailyAt('09:00');
        $schedule->command('vicoba:contribution-check')->weeklyOn(1, '09:00');
        $schedule->command('vicoba:cleanup-notifications --days=90')->weeklyOn(7, '03:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
