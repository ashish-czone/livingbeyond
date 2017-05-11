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

        $user = $event->getUsers();

        $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
        Notification::send($user, new EventNotification($event));

        if($event->getAlias()   ==  'not_logged_in_10')
        {
            $confidants = Confidant::where('user_id', '=', $user->id)->get();

            foreach ($confidants as $confidant){
                if($confidant->notify_confidant=='yes'){
                    $confidant_data  = $confidant->getPlaceholders();
                    $user_data  =   $user->getPlaceholders();
                    $data   = array_merge($confidant_data, $user_data);

                    $event = new NotLoggedInEvent($confidant, array_merge($data,[
                            'alias' => 'confidant_mail',
                            'channels' => ['mail', 'database']
                        ])
                    );
                    Notification::send($confidant, new EventNotification($event));
                }// end of if checking for notify confidant

            }// end of foreach
        }
    }
}