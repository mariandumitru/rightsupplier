<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

//Artisan::command('inspire', function () {
//    $this->comment(Inspiring::quote());
//})->purpose('Display an inspiring quote');

//Schedule::command('company:remind')
//        ->dailyAt('07:00')
//        ->timezone('Europe/Bucharest')
//        ->sentryMonitor();
//
//Schedule::command('add-demand:remind')
//        ->weekly()
//        ->fridays()
//        ->at('07:00')
//        ->timezone('Europe/Bucharest')
//        ->sentryMonitor();

//Schedule::command('send:membership-invitations')->cron('0,30 2-5 * * *');

Schedule::command('app:generate-sitemap')
        ->daily()
        ->environments('production');
