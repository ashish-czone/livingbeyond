<?php

namespace Czone\Core\Users\Console\Commands;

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

        $duration = 15;
        $days = date('Y-m-d H:i:s', strtotime("-$duration days"));
        $users = User::select('id', 'name', 'email', 'mobile')
            //->where('last_logged_in', '<', $days)
            ->whereNotNull('last_logged_in')
            ->get()
            ;

        foreach($users as $user){

            event(new NotLoggedInEvent($user, [
                NotLoggedInEvent::DATA_DURATION => $duration
            ]));
        }
    }
}