<?php

namespace Czone\Users\Listeners;

use Czone\Notifications\Notification;
use Czone\Users\Events\BirthdayReminderEvent;

class BirthdayReminderEventListener
{

    public function handle(BirthdayReminderEvent $event){


        Notification::send($event->getUsers(), $event->getData());
    }
}