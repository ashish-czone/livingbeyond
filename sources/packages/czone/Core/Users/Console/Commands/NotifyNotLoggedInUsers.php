<?php

namespace Czone\Core\Users\Console\Commands;

use Czone\Core\Users\Events\LoginFinalAlertEvent;
use Czone\Core\Users\Events\UserExpiredEvent;
use Czone\Core\Users\Models\User;
use Illuminate\Console\Command;
use Czone\Core\Users\Events\NotLoggedInEvent;
use DB;

class NotifyNotLoggedInUsers extends Command
{

    /**
     * The console command name.
     *e
     * @var string
     */

    /*
        php artisan notifyNotLoggedInUsers
    */

    protected $signature = 'notifyNotLoggedInUsers';

    protected $description = 'Notifying not logged in users';

    public function handle(){

        $periods = [0, 2, 4, 10];

        foreach ($periods as $period){
            $users = User::select('users.id', 'users.name', 'users.email', 'users.mobile', 'users.last_logged_in', 'users.next_login', 'subscriptions.expiring_at')
                ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
                ->groupBy('subscriptions.user_id','users.id', 'users.name', 'users.email', 'users.mobile')

                //Check here that user is actually still a valid subscriber till the date sending notification

                ->havingRAW("MAX(subscriptions.expiring_at) >= '".date('Y-m-d')."'")
               // ->orHavingRaw("MAX(subscriptions.expiring_at) < DATE_ADD(last_logged_in, INTERVAL revisit_interval+$period day)")
                //->havingRaw('DATEDIFF(NOW(), (CASE WHEN MAX(subscriptions.expiring_at) < DATE_ADD(last_logged_in, revisit_interval) THEN MAX(subscriptions.expiring_at) ELSE last_logged_in END )) = (revisit_interval+'.$period.')')

                ->havingRaw('DATEDIFF(NOW(), (CASE WHEN MAX(subscriptions.expiring_at) < users.next_login THEN MAX(subscriptions.expiring_at) ELSE users.next_login END )) = '.$period)

                ->whereNotNull('revisit_interval')
                ->whereNotNull('last_logged_in')
                ->get()
            ;

            foreach($users as $user){

                event(new NotLoggedInEvent($user, [
                    NotLoggedInEvent::DATA_DURATION => (int)$period?$period.' days':'today',
                    NotLoggedInEvent::DATA_USER_NAME=> $user->name,
                    'alias'=> NotLoggedInEvent::ALIAS.'_'.$period,
                    'channels' => (int)$period>=4?['sms','mail','database']:['mail','database']
                ]));

                /*if($period == 10){
                    //Send Epilogue -> UserExpiredEvent
                    //Send notification to confidants, and user
                    event(new UserExpiredEvent($user, [
                        UserExpiredEvent::DATA_DURATION => $period,
                        UserExpiredEvent::DATA_USER_NAME=>  $user->name
                    ]));

                }elseif($period == 4){
                    //Send SMS reminder -> LoginFinalAlertEvent
                    $this->info('period: '.$period.' users: '.count($users));
                    event(new LoginFinalAlertEvent($user, [
                        LoginFinalAlertEvent::DATA_DURATION => $period,
                        LoginFinalAlertEvent::DATA_USER_NAME=> $user->name,
                        LoginFinalAlertEvent::DATA_USER_MOBILE=> $user->mobile,
                        LoginFinalAlertEvent::DATA_USER_EMAIL=> $user->email,
                    ]));

                }else{
                    event(new NotLoggedInEvent($user, [
                        NotLoggedInEvent::DATA_DURATION => $period,
                        'alias'=> NotLoggedInEvent::ALIAS.'_'.(int)$period
                    ]));
                }*/
            }
        }

    }// end of handle method
}