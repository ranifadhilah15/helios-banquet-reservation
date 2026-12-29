<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:release-expired-holds')
    ->everyThirtyMinutes()
    ->description('Lepaskan slot kalender PENDING_HOLD yang melewati batas waktu 24 jam');
