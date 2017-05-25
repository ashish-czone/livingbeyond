<?php

namespace Czone\Subscriptions\Console\Commands;

use Czone\Subscriptions\Events\SubscriptionExpiredEvent;
use Czone\Subscriptions\Events\SubscriptionExpiringEvent;
use Czone\Core\Users\Models\User;
use Illuminate\Console\Command;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Subscriptions\Models\Subscription;
use DB;
use Illuminate\Support\Facades\URL;

class SubscriptionExpired extends Command{

    /*
        php artisan subscriptionExpiring
    */

    protected $signature = 'subscriptionExpired';

    protected $description = 'remove users entry from role table';

    public function handle(){
        /*$subscribers = Subscription::select('subscriptions.user_id')
            ->join('users', 'users.id', '=', 'subscriptions.user_id')
            ->where('expiring_at', '=', date('Y-m-d', strtotime('-1 day')))
            ->pluck('user_id')
            ->all();*/

        $users = User::select('users.id', 'users.email', 'users.name', 'users.mobile', DB::raw('MAX(subscriptions.expiring_at) as expiring_at'))
            ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.email', 'users.name', 'users.mobile')
            // strtotime('-3 day') cron runs after one day and we have to send mail after 2days of subscription expired
            ->havingRAW("MAX(subscriptions.expiring_at) = '".date('Y-m-d', strtotime('-3 day'))."'")
            ->get();

        foreach($users as $user){
            event(new SubscriptionExpiredEvent($user, [
                SubscriptionExpiredEvent::DATA_USER_NAME=> $user->name,
                SubscriptionExpiredEvent::DATA_SUBSCRIPTION_EXPIRING_AT=> date("d/m/Y", strtotime($user->expiring_at)),
                SubscriptionExpiredEvent::DATA_SUBSCRIPTION_RENEW_URL  =>  route('subscriptions.createorrenew')
            ]));

            //UserRole::where('user_id', $user->id)->delete();
        }
    }
}