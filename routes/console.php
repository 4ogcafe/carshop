<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('bakuri:archive-sold')->dailyAt('03:00');
Schedule::command('bakuri:purge-sold')->dailyAt('03:15');
