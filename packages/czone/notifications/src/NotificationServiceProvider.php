<?php

namespace Czone\Notifications;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

        include __DIR__.'/routes.php';
        $this->app->make('Czone\Notifications\Controllers\NotificationController');
    }
}