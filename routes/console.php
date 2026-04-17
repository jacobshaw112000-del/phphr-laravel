<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto sync attendance every 5 minutes
Schedule::command('attendance:sync')->everyFiveMinutes();
Schedule::command('attendance:summary')->dailyAt('09:15');