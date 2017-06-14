<?php

namespace Czone\Core\Users\Listeners;

use Beyond\Epilogues\Models\Epilogue;
use Beyond\Epilogues\Services\EpilogueService;
use Czone\Core\Notifications\EventNotification;
use Czone\Core\Users\Events\NotLoggedInEvent;
use Beyond\Users\Models\Confidant;
use Czone\Core\Users\Events\UserExpiredEvent;
use Notification;


class NotLoggedInEventListener
{
    protected $_epilogueService;

    public function __construct(EpilogueService $epilogueService)
    {
        parent::__construct();
        $this->_epilogueService =   $epilogueService;
    }

    public function handle(NotLoggedInEvent $event){

        $user = $event->getUsers();

        if($event->getAlias()   ==  'not_logged_in_15')
        {
            // code to send epilogue
            $confidants = Confidant::where('user_id', '=', $user->id)->get();

            // code here to generate epilogue
            // generate an epilogue req first
            $epilogue   =   $this->_epilogueService->registerLinkToGenerateEpilogueOfUser($user->id);
            $epilogue   =   $this->_epilogueService->generateEpilogueOfUser($epilogue->epilogue_id);
            // code here to generate epilogue

            foreach ($confidants as $confidant){

                $confidant_data  = $confidant->getPlaceholders();
                $user_data  =   $user->getPlaceholders();
                $data   = array_merge($confidant_data, $user_data);

                $data['epilogue_link']  =   route('user.download_epilogue', $epilogue->code);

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