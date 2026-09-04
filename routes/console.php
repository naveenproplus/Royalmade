<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule the daily returns credit command to run daily at midnight
Schedule::command('credit:daily-returns')->daily();

// Schedule the referral commission credit command to run daily at 23:59 PM
Schedule::command('referral:credit')->dailyAt('23:59');
