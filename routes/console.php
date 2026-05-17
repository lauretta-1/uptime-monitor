<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Dispatch check jobs every minute; withoutOverlapping prevents pile-up under load.
Schedule::command('monitors:dispatch')->everyMinute()->withoutOverlapping();
