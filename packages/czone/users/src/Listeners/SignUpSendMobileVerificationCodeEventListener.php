<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\SignUpSendMobileVerificationCodeEvent;
use Notification;

class SignUpSendMobileVerificationCodeEventListener
{

    public function handle(SignUpSendMobileVerificationCodeEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));


    }
}