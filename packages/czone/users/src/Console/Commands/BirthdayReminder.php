<?php

namespace Czone\Users\Console\Commands;

use Czone\Users\Events\BirthdayReminderEvent;
use Illuminate\Console\Command;
use DB;

class BirthdayReminder extends Command{

    /*
        php artisan birthdayReminder
    */

    protected $signature = 'birthdayReminder';

    protected $description = 'Send birthday reminder to users';

    public function handle(){

        $users = DB::table('users')
            ->select('id', 'name', 'email', 'mobile')
            ->whereRaw("DATE_FORMAT(date_of_birth,'%m-%d') = DATE_FORMAT(NOW(),'%m-%d')")
            ->get()
        ;

        event(new BirthdayReminderEvent($users, ['event' => 'birthday_reminder', 'type' => 'sms']));
    }
}