<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\BirthdayReminderEvent;

class BirthdayReminderEventListener
{

    public function handle(BirthdayReminderEvent $event){

        $users = $event->getUsers();
        $data = $event->getData();

        foreach($users as $user){
            $data = array_merge($user->getNotifiableData(), $data);
            Notification::send($user, $data);
        }


    }
}