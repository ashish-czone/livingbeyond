<?php

namespace Czone\Users\Console\Commands;

use Illuminate\Console\Command;
use Czone\Users\Events\NotLoggedInEvent;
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

    protected $description = 'Notifying not logged in useres';

    public function handle(){

        $duration = 15;
        $days = date('Y-m-d H:i:s', strtotime("-$duration days"));
        $users = DB::table('users')
            ->select('id', 'name', 'email', 'mobile')
            //->where('last_logged_in', '<', $days)
            ->whereNotNull('last_logged_in')
            ->get()
            ;

        event(new NotLoggedInEvent($users, ['duration' => $duration, 'event' => 'not_logged_in', 'type' => 'sms']));
    }
}