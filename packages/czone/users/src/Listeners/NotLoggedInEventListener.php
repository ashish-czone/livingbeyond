<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\EventNotification;
use Czone\Users\Events\NotLoggedInEvent;
use Notification;

class NotLoggedInEventListener
{
    protected $_notification;



    public function handle(NotLoggedInEvent $event){


        $user = $event->getUsers();
        $data = $event->getData();


            $placeholders = $user->getPlaceholders();
            $data = array_merge($placeholders, $data);
            Notification::send($user, new EventNotification($event));


    }
}