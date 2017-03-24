<?php

namespace Czone\Core;

use Czone\Core\Admin\AdminServiceProvider;
use Czone\Core\Authorization\AuthorizationServiceProvider;
use Czone\Core\Media\MediaServiceProvider;
use Czone\Core\Theme\ThemeServiceProvider;
use Czone\Core\TokenAuth\TokenAuthServiceProvider;
use Czone\Core\Users\UsersServiceProvider;
use Czone\Subscriptions\SubscriptionServiceProvider;
use Illuminate\Notifications\NotificationServiceProvider;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->router->group(['namespace' => 'Czone\Core\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });

        $this->app->register(AdminServiceProvider::class);
        $this->app->register(AuthorizationServiceProvider::class);
        $this->app->register(MediaServiceProvider::class);
        $this->app->register(NotificationServiceProvider::class);
        $this->app->register(ThemeServiceProvider::class);
        $this->app->register(TokenAuthServiceProvider::class);
        $this->app->register(UsersServiceProvider::class);
        $this->app->register(SubscriptionServiceProvider::class);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

    }
}
