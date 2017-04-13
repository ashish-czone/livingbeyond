<?php

namespace Czone\Subscriptions\Console\Commands;

use Czone\Subscriptions\Events\SubscriptionExpiringEvent;
use Czone\Core\Users\Models\User;
use Illuminate\Console\Command;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Subscriptions\Models\Subscription;
use DB;

class SubscriptionExpiring extends Command{

    /*
        php artisan subscriptionExpiring
    */

    protected $signature = 'subscriptionExpiring';

    protected $description = 'Send subscription expiring reminder to users';

    public function handle(){

        $duration = 10;
        //$days = date('Y-m-d H:i:s', strtotime("-$duration days"));
        $users = User::select('users.id', 'users.name', 'users.email', 'users.mobile')
            ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
            //->where('last_logged_in', '<', $days)
            ->whereNotNull('last_logged_in')
            ->get()
        ;

        foreach($users as $user){

            event(new SubscriptionExpiringEvent($user, [
                SubscriptionExpiringEvent::DATA_DURATION => $duration
            ]));
        }
        $this->verifySubscriptionExpirations();
    }

    private function verifySubscriptionExpirations()
    {
        $subscribers = Subscription::select('user_id')
                        ->where('expiring_at', '=', date('Y-m-d', strtotime('-1 day')))

                        ->pluck('user_id')
                        ->all();

        UserRole::whereIn('user_id', $subscribers)
                            ->delete();
        File::append('/home/livingb3/public_html/cron.txt', date("H:i:s").' expiration dir\n');

        //$this->line(json_encode($subscribers));
    }
}