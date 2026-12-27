<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('insights:publish-scheduled')->everyMinute();
Schedule::command('renewals:process-reminders')->dailyAt('08:00');
Schedule::command('expenses:process-scheduled')->dailyAt('08:15');
