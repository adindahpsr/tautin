<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Pengecekan otomatis tautan kedaluwarsa & pengiriman email notifikasi
 */
Schedule::command('links:check-expired')->everyMinute()->withoutOverlapping();
Schedule::command('visits:prune --days=90')->daily()->withoutOverlapping();
