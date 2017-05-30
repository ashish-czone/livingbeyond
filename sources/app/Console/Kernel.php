<?php

namespace App\Console;

use Beyond\Documents\Console\Commands\RemoveWatermarksDir;
use Beyond\Epilogues\Console\Commands\SendEpilogues;
use Czone\Core\Users\Console\Commands\BirthdayReminder;
use Czone\Core\Users\Console\Commands\NotifyNotLoggedInUsers;
use Czone\Subscriptions\Console\Commands\SubscriptionExpired;
use Czone\Subscriptions\Console\Commands\SubscriptionExpiring;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        'Czone\Core\Users\Console\Commands\NotifyNotLoggedInUsers',
        'Czone\Core\Users\Console\Commands\BirthdayReminder',
        'Beyond\Documents\Console\Commands\RemoveWatermarksDir',
        'Czone\Subscriptions\Console\Commands\SubscriptionExpiring',
        'Czone\Subscriptions\Console\Commands\SubscriptionExpired',
        'Beyond\Epilogues\Console\Commands\SendEpilogues'
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command(NotifyNotLoggedInUsers::class, ['--force'])->daily();

        $schedule->command(BirthdayReminder::class)->dailyAt("05:00");

        $schedule->command(SubscriptionExpiring::class)->dailyAt("00:10");

        $schedule->command(SubscriptionExpired::class)->dailyAt("00:02");

        $schedule->command(RemoveWatermarksDir::class)->dailyAt("04:00");

        $schedule->command(SendEpilogues::class)->everyThirtyMinutes();
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        require base_path('routes/console.php');
    }
}
