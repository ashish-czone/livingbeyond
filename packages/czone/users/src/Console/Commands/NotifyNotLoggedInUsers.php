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
        php artisan fetch-fb-place-id --limit=10 --batch=2
    */

    protected $signature = 'notifyNotLoggedInUsers';

    protected $description = 'Notifying not logged in useres';

    public function handle(){

        $users = DB::table('users')
            ->select('id', 'name', 'email')
            ->get()
            ;

        event(new NotLoggedInEvent($users, ['duration' => 15]));
    }
}