<?php

namespace Czone\Core\Users;

use Czone\Core\Notifications\NotificationEventRegistry;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Policies\UserPolicy;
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

        Event::listen(\Czone\Core\Users\Events\NotLoggedInEvent::class,
            \Czone\Core\Users\Listeners\NotLoggedInEventListener::class
            );

        Event::listen(\Czone\Core\Users\Events\BirthdayReminderEvent::class,
            \Czone\Core\Users\Listeners\BirthdayReminderEventListener::class
            );

        Event::listen(\Czone\Core\Users\Events\SignUpSendOtpEvent::class,
            \Czone\Core\Users\Listeners\SignUpSendOtpEventListener::class
            );

        Event::listen(\Czone\Core\Users\Events\SignUpEmailVerificationCodeEvent::class,
            \Czone\Core\Users\Listeners\SignUpEmailVerificationCodeEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\SignUpMobileVerificationCodeEvent::class,
            \Czone\Core\Users\Listeners\SignUpMobileVerificationCodeEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\ResetPasswordEmailEvent::class,
            \Czone\Core\Users\Listeners\ResetPasswordEmailEventListener::class
        );

        Event::listen(\Czone\Core\Users\Events\SignUpCompletionEvent::class,
            \Czone\Core\Users\Listeners\SignUpCompletionEventListener::class
        );

        Gate::policy(User::class, UserPolicy::class);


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


}
