<?php

namespace Czone\Core\Users\Console\Commands;

use Czone\Core\Users\Events\BirthdayReminderEvent;
use Czone\Core\Users\Models\User;
use Illuminate\Console\Command;

class BirthdayReminder extends Command{

    /*
        php artisan birthdayReminder
    */

    protected $signature = 'birthdayReminder';

    protected $description = 'Send birthday reminder to users';

    public function handle(){

        $users = User::select('id', 'name', 'email', 'mobile', 'device_token')
            //->whereRaw("DATE_FORMAT(date_of_birth,'%m-%d') = DATE_FORMAT(NOW(),'%m-%d')")
            ->whereNotNull('last_logged_in')
            ->get()
        ;

        foreach($users as $user){

            event(new BirthdayReminderEvent($user, []));
        }
    }
}