<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Simple log every minute to prove scheduler is alive
        $schedule->call(function () {
            Log::info("🔥 Scheduler is ALIVE at ".now());
        })->everyMinute();

        // Run your custom command every minute
        $schedule->command('boxes:generate')->everyMinute();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
