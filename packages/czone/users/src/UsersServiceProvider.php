<?php

namespace Czone\Users;

use Czone\Menu\Models\Menu;
use Czone\Notifications\NotificationEventRegistry;
use Czone\Users\Models\User;
use Czone\Users\Policies\UserPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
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
//        $this->app->router->group(['namespace' => 'Czone\Users\Controllers'],
//            function(){
//                require __DIR__.'/routes.php';
//            });
//
//        $this->loadViewsFrom(__DIR__.'/views', 'users');

        Event::listen(\Czone\Users\Events\NotLoggedInEvent::class,
            \Czone\Users\Listeners\NotLoggedInEventListener::class
            );

        Event::listen(\Czone\Users\Events\BirthdayReminderEvent::class,
            \Czone\Users\Listeners\BirthdayReminderEventListener::class
            );

        Event::listen(\Czone\Users\Events\SignUpSendOtpEvent::class,
            \Czone\Users\Listeners\SignUpSendOtpEventListener::class
            );

        Event::listen(\Czone\Users\Events\SignUpEmailVerificationCodeEvent::class,
            \Czone\Users\Listeners\SignUpEmailVerificationCodeEventListener::class
        );

        Event::listen(\Czone\Users\Events\SignUpMobileVerificationCodeEvent::class,
            \Czone\Users\Listeners\SignUpMobileVerificationCodeEventListener::class
        );

        Event::listen(\Czone\Users\Events\ResetPasswordEmailEvent::class,
            \Czone\Users\Listeners\ResetPasswordEmailEventListener::class
        );

        Event::listen(\Czone\Users\Events\SignUpCompletionEvent::class,
            \Czone\Users\Listeners\SignUpCompletionEventListener::class
        );

        Gate::policy(User::class, UserPolicy::class);

        $menu_items = self::menu();
        Menu::addItems($menu_items);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

        $this->mergeConfigFrom(
            __DIR__.'/config/users.php', 'users'
        );

    }

    protected function menu()
    {
        $menu_array = array(
          /*  array(
                'title' => 'Manage Users',
                'route_alias' => 'admin.user.index',
                'route_url' => route('admin.user.index'),
                'icon' => 'fa-table',
                'children' => array(
                ),
            ),
            array(
                'title' => 'Manage Customers',
                'route_alias' => 'admin.user.index',
                'route_url' => route('admin.user.index', ['type' => 'customer']),
                'icon' => 'fa-table',
                'children' => array(
                ),
            ),
            array(
                'title' => 'Log Out',
                'route_alias' => 'admin.logout',
                'route_url' => route('admin.logout'),
                'icon' => 'fa-power-off',
                'children' => array(
                ),
            ),*/
        );
        return $menu_array;
    }
}
