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

        //$periods = [0, 2, 4, 15];
        $periods = [-3, -1, 1, 7, 14, 15];

        foreach ($periods as $period){
            $users = User::select('users.id', 'users.name', 'users.email', 'users.mobile', 'users.last_logged_in', 'users.revisit_interval')
                ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
                ->groupBy('subscriptions.user_id','users.id', 'users.name', 'users.email', 'users.mobile','users.last_logged_in', 'users.revisit_interval')

                //Check here that user is actually still a valid subscriber till the date sending notification

                //->havingRAW("MAX(subscriptions.expiring_at) >= '".date('Y-m-d')."'")
                ->havingRaw("MAX(subscriptions.expiring_at) > last_logged_in")
               // ->orHavingRaw("MAX(subscriptions.expiring_at) < DATE_ADD(last_logged_in, INTERVAL revisit_interval+$period day)")
                ->havingRaw('DATEDIFF(NOW() - INTERVAL 1 DAY, (CASE WHEN MAX(subscriptions.expiring_at) < DATE_ADD(last_logged_in,INTERVAL users.revisit_interval DAY) THEN MAX(subscriptions.expiring_at) ELSE DATE_ADD(last_logged_in,INTERVAL users.revisit_interval DAY) END )) = '.$period)

                ->whereNotNull('revisit_interval')
                ->whereNotNull('last_logged_in')

                // to exclude optout users
                ->where('optout', '<>', 1)
                ->get()
            ;

            //$this->line(NotLoggedInEvent::ALIAS.'_'.$period.'_'.count($users));

            foreach($users as $user){

                event(new NotLoggedInEvent($user, [
                    NotLoggedInEvent::DATA_DURATION => (int)$period?$period.' days':'today',
                    NotLoggedInEvent::DATA_USER_NAME=> $user->name,
                    NotLoggedInEvent::DATA_SCHEDULED_LOGIN_DATE =>  date_add(date_create($user->last_logged_in), date_interval_create_from_date_string($user->revisit_interval.' days'))->format('d/m/Y'),
                    NotLoggedInEvent::DATA_EPILOGUE_DATE    =>  date_add(date_add(date_create($user->last_logged_in), date_interval_create_from_date_string($user->revisit_interval.' days')), date_interval_create_from_date_string('15 days'))->format('d/m/Y'),
                    NotLoggedInEvent::DATA_OPTOUT_LINK  =>  route('user.optout'),
                    'alias'=> NotLoggedInEvent::ALIAS.'_'.$period,
                    'channels' => $period > 7 ? ['mail'] : ['sms','mail']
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