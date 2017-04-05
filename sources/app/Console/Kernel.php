<?php

namespace App\Console;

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
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command(NotifyNotLoggedInUsers::class, ['--force'])
                  ->daily();

        $schedule->command(BirthdayReminder::class, ['--force'])
            ->daily();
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
