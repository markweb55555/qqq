<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Reset monthly usage counters on the 1st of each month
        $schedule->command('usage:reset-monthly')->monthlyOn(1, '00:00');

        // Clean up old temporary files
        $schedule->command('cleanup:temp-files')->daily();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
