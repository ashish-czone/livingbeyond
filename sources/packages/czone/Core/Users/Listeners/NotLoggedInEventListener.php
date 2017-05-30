<?php

namespace Czone\Core\Users\Listeners;

use Czone\Core\Notifications\EventNotification;
use Czone\Core\Users\Events\NotLoggedInEvent;
use Beyond\Users\Models\Confidant;
use Czone\Core\Users\Events\UserExpiredEvent;
use Notification;
use Beyond\Users\Services\EpilogueService;

class NotLoggedInEventListener
{

    public function handle(NotLoggedInEvent $event){

        $user = $event->getUsers();

        if($event->getAlias()   ==  'not_logged_in_15')
        {
            // code to send epilogue
            $confidants = Confidant::where('user_id', '=', $user->id)->get();

            // code here to generate epilogue
            $epilogueService    =   new EpilogueService();
            $file   =   $epilogueService->generateEpilogueOfUser($user->id);
            // code here to generate epilogue

            foreach ($confidants as $confidant){

                $confidant_data  = $confidant->getPlaceholders();
                $user_data  =   $user->getPlaceholders();
                $data   = array_merge($confidant_data, $user_data);

                $data['epilogue_link']  =   route('user.download_epilogue').'?path='.$file;

                $event = new NotLoggedInEvent($confidant, array_merge($data,[
                        'alias' => 'not_logged_in_15',
                        'channels' => ['mail']
                    ])
                );
                Notification::send($confidant, new EventNotification($event));

            }// end of foreach
        }else{
            // work for all not logged in event excepting last one '15' the day to epilogue shoot
            $event->setData(array_merge($user->getPlaceholders(), $event->getData()));
            Notification::send($user, new EventNotification($event));
        }

    }
}