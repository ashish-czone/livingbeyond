<?php

namespace Czone\Core\Users\Listeners;

use Czone\Core\Notifications\EventNotification;
use Czone\Core\Users\Events\LoginFinalAlertEvent;
use Notification;

class LoginFinalAlertEventListener
{

    public function handle(LoginFinalAlertEvent $event){

        $user = $event->getUsers();
        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));
        $confidants = [];
        foreach ($confidants as $confidant){
            $event = new LoginFinalAlertEvent($confidant, [
                'alias' => 'confidant_mail'
            ]);
            Notification::send($user, new EventNotification($event));
        }

    }
}