<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Shared hosting cannot keep a worker alive, so cron empties the queue every minute.
Schedule::command('queue:work --stop-when-empty --timeout=3600')
    ->everyMinute()
    ->withoutOverlapping(60)
    ->runInBackground();
