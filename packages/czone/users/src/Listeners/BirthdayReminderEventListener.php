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
            $data['params'][$user->id]['User:name'] = $user->name;
        }

        Notification::send($users, $data);
    }
}