<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule daily expiry check for websites
Schedule::command('websites:check-expiry')
    ->daily()
    ->at('00:00')
    ->timezone('UTC');

// Schedule daily check for websites expiring soon
Schedule::command('websites:check-expiring')
    ->daily()
    ->at('09:00')
    ->timezone('UTC');

// Schedule daily backups
Schedule::command('backup:create database')
    ->daily()
    ->at('02:00')
    ->timezone('UTC');

Schedule::command('backup:create media')
    ->weekly()
    ->sundays()
    ->at('03:00')
    ->timezone('UTC');
