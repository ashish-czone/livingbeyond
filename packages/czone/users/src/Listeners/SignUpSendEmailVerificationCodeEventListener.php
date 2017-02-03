<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\SignUpSendEmailVerificationCodeEvent;
use Notification;

class SignUpSendEmailVerificationCodeEventListener
{

    public function handle(SignUpSendEmailVerificationCodeEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));


    }
}