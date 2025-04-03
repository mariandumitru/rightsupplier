<?php

namespace App\Console;

use App\Console\Commands\UserCompanyReminderCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        UserCompanyReminderCommand::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('company:remind')
                 ->dailyAt('07:00')
                 ->timezone('Europe/Bucharest')
                 ->sentryMonitor();

        $schedule->command('add-demand:remind')
                 ->weekly()
                 ->fridays()
                 ->at('07:00')
                 ->timezone('Europe/Bucharest')
                 ->sentryMonitor();

        $schedule->command('send:membership-invitations')->cron('0,30 2-5 * * *');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
