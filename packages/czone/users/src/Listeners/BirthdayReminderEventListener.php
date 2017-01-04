<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\BirthdayReminderEvent;
use Czone\Users\Models\User;

class BirthdayReminderEventListener
{

    public function handle(BirthdayReminderEvent $event){

        $users = $event->getUsers();
        $data = $event->getData();
        $channels = $event->getChannels();

        foreach($users as $user){
            $placeholders = User::getPlaceholders();
            $data = array_merge(['placeholders' => $placeholders], $data);
            Notification::send($user, $data, $channels);
        }


    }
}