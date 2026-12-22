<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

// Bersihkan akun email asal yang tidak pernah terverifikasi (>7 hari).
Schedule::command('users:prune-unverified')->daily();
