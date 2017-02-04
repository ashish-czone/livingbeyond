<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\SignUpCompletionEvent;
use Notification;

class SignUpCompletionEventListener
{

    public function handle(SignUpCompletionEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));


    }
}