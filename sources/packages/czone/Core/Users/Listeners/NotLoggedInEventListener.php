<?php

namespace Czone\Core\Users\Listeners;

use Czone\Core\Notifications\EventNotification;
use Czone\Core\Users\Events\NotLoggedInEvent;
use Beyond\Users\Models\Confidant;
use Czone\Core\Users\Events\UserExpiredEvent;
use Notification;

class NotLoggedInEventListener
{

    public function handle(NotLoggedInEvent $event){

        echo 'listener working';

        $user = $event->getUsers();

        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));

        if($event->getAlias()   ==  'not_logged_in_10')
        {
            $confidants = Confidant::where('user_id', '=', $user->id)->get();

            foreach ($confidants as $confidant){
                $event = new NotLoggedInEvent($confidant, [
                    'alias' => 'confidant_mail',
                    'channels' => ['sms','mail','database']
                ]);
                Notification::send($confidant, new EventNotification($event));
            }
        }
    }
}