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

        $periods = ['-10', '', '+2', '+4'];
        foreach ($periods as $period){
            $users = User::select('id', 'name', 'email', 'mobile')
                //Check here that he is actually still a valid subscriber
                ->whereRaw('DATEDIFF(NOW() - last_logged_in) > (revisit_interval'.$period.')')
                ->whereNotNull('last_logged_in')
                ->get()
            ;

            foreach($users as $user){
                if($period == '-10'){
                    //Send Epilogue -> UserExpiredEvent
                    //Send notification to confidants, and user
                    event(new UserExpiredEvent($user, [
                        NotLoggedInEvent::DATA_DURATION => $period
                    ]));


                }elseif($period == ''){
                    //Send SMS reminder -> LoginFinalAlertEvent
                    event(new LoginFinalAlertEvent($user, [
                        NotLoggedInEvent::DATA_DURATION => $period
                    ]));


                }else{
                    event(new NotLoggedInEvent($user, [
                        NotLoggedInEvent::DATA_DURATION => $period
                    ]));
                }

            }
        }

    }
}