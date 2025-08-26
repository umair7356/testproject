<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;
use App\Models\Box;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Schedule::command('boxes:generate')->everyMinute();

Schedule::command('boxes:generate')
    ->everyMinute()
    ->when(function () {
        return Box::count() < 16;
    });
Schedule::call(function () {
    Log::info("✅ Scheduler heartbeat running at " . now());
})->everyMinute();





