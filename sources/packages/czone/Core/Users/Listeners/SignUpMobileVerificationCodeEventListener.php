<?php

namespace Czone\Core\Users\Listeners;

use Czone\Core\Notifications\EventNotification;
use Czone\Core\Users\Events\SignUpMobileVerificationCodeEvent;
use Notification;

class SignUpMobileVerificationCodeEventListener
{

    public function handle(SignUpMobileVerificationCodeEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));


    }
}