<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Can also be run manually at any time: php artisan notifications:send-appointment-reminders
Schedule::command('notifications:send-appointment-reminders')->dailyAt('07:00');
