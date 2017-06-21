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

    protected $signature = 'notifyNotLoggedInUsers {currentDate?} {period?}';

    protected $description = 'Notifying not logged in users';

    public function handle(){
        $currentDate = $this->argument('currentDate') ? $this->argument('currentDate'): date('Y-m-d');
        $yesterdayDate = date('Y-m-d', strtotime('-1 day', strtotime($currentDate)));
        $periods    =   $this->argument('period') ? [$this->argument('period')]: [-3, -1, 1, 7, 14, 15];

        foreach ($periods as $period){
            $users = User::select('users.id', 'users.name', 'users.email', 'users.mobile', 'users.last_logged_in', 'users.revisit_interval')
                ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
                ->groupBy('subscriptions.user_id','users.id', 'users.name', 'users.email', 'users.mobile','users.last_logged_in', 'users.revisit_interval')

                //Check here that user is actually still a valid subscriber till the date sending notification

                //->havingRAW("MAX(subscriptions.expiring_at) >= '".date('Y-m-d')."'")
                ->havingRaw("MAX(subscriptions.expiring_at) > DATE(last_logged_in)")
                ->havingRaw("DATEDIFF('{$yesterdayDate}', DATE_ADD(last_logged_in,INTERVAL users.revisit_interval DAY)) = {$period}")
                ->whereNotNull('revisit_interval')
                ->whereNotNull('last_logged_in')
                // to exclude optout users
                ->where('optout', '<>', 1)
                ->get()
            ;

            if(count($users) == 0){
                $this->info('No user found!');
            }
            foreach($users as $user){
                $this->info("Last logged in:{$user->last_logged_in}, Current Date:{$currentDate}. User did not log in for $period days");
                event(new NotLoggedInEvent($user, [
                    NotLoggedInEvent::DATA_DURATION => (int)$period?$period.' days':'today',
                    NotLoggedInEvent::DATA_USER_NAME=> $user->name,
                    NotLoggedInEvent::DATA_SCHEDULED_LOGIN_DATE =>  date_add(date_create($user->last_logged_in), date_interval_create_from_date_string($user->revisit_interval.' days'))->format('d/m/Y'),
                    NotLoggedInEvent::DATA_EPILOGUE_DATE    =>  date_add(date_add(date_create($user->last_logged_in), date_interval_create_from_date_string($user->revisit_interval.' days')), date_interval_create_from_date_string('15 days'))->format('d/m/Y'),
                    NotLoggedInEvent::DATA_OPTOUT_LINK  =>  route('user.optout'),
                    'alias'=> NotLoggedInEvent::ALIAS.'_'.$period,
                    'channels' => $period > 7 ? ['mail'] : ['sms','mail']
                ]));


            }
        }

    }// end of handle method
}