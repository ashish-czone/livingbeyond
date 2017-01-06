<?php

namespace Czone\Users;

use Czone\Notifications\NotificationEventRegistry;
use Czone\Users\Events\NotLoggedInEvent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class UsersServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/views', 'users');
        Event::listen(\Czone\Users\Events\NotLoggedInEvent::class,
            \Czone\Users\Listeners\NotLoggedInEventListener::class
            );

        Event::listen(\Czone\Users\Events\BirthdayReminderEvent::class,
            \Czone\Users\Listeners\BirthdayReminderEventListener::class
            );

        Event::listen(\Czone\Users\Events\SignUpSendOtpEvent::class,
            \Czone\Users\Listeners\SignUpSendOtpEventListener::class
            );
        //$event = new NotLoggedInEvent(10, []);
        //NotificationEventRegistry::addEvent($event);

/*
        $this->publishes([
            __DIR__.'/views' => base_path('resources/views/czone/contact_us'),
        ]);

        $this->publishes([
            __DIR__.'/css' => public_path('css'),
        ], 'public');
        $this->publishes([
            __DIR__.'/js' => public_path('js'),
        ], 'public');*/

      /*  $this->publishes([
            __DIR__ . '/migrations' => $this->app->databasePath() . '/migrations'
        ], 'migrations');*/

    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

        $this->mergeConfigFrom(
            __DIR__.'/config/user.php', 'user'
        );

        include __DIR__.'/routes.php';
        $this->app->make('Czone\Users\Controllers\LoginController');
        $this->app->make('Czone\Users\Controllers\SignUpController');
        $this->app->make('Czone\Users\Controllers\WelcomeController');
        $this->app->make('Czone\Users\Controllers\UsersController');
        $this->app->make('Czone\Users\Controllers\ResetPasswordController');


        $this->app->make('Czone\Users\Controllers\Admin\LoginController');
        $this->app->make('Czone\Users\Controllers\Admin\SignUpController');
        $this->app->make('Czone\Users\Controllers\Admin\DashboardController');

    }
}
