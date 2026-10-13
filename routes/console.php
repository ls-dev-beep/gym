<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cada madrugada marca como vencidas las membresias cuya fecha de fin ya paso
Schedule::command('membresias:marcar-vencidas')->dailyAt('00:05');
