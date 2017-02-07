<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\SignUpEmailVerificationCodeEvent;
use Notification;

class SignUpEmailVerificationCodeEventListener
{

    public function handle(SignUpEmailVerificationCodeEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));


    }
}