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

        $periods = [1, 7, 14];
        foreach ($periods as $period){
            $this->fireSubscriptionExpiringEvent($period);
        }

    }

    private function fireSubscriptionExpiringEvent($duration){

        $expiringAt = date('Y-m-d', strtotime('+'.$duration.' days', strtotime('-1 day')));
        $users = User::select('users.id', 'users.email', 'users.name', 'users.mobile', DB::raw('MAX(subscriptions.expiring_at) as expiring_at'))
                        ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
                        ->groupBy('users.id', 'users.email', 'users.name', 'users.mobile')
                        ->havingRAW("MAX(subscriptions.expiring_at) = '$expiringAt'")
                        ->get();

        foreach($users as $user){
            event(new SubscriptionExpiringEvent($user, [
                SubscriptionExpiringEvent::DATA_DURATION => $duration,
                SubscriptionExpiringEvent::DATA_USER_NAME=> $user->name,
                SubscriptionExpiringEvent::DATA_USER_EMAIL=> $user->email,
                SubscriptionExpiringEvent::DATA_USER_MOBILE=> $user->mobile,
                SubscriptionExpiringEvent::DATA_SUBSCRIPTION_EXPIRING_AT=> date('d/m/Y', strtotime($user->expiring_at)),
                SubscriptionExpiringEvent::DATA_SUBSCRIPTION_RENEW_URL  =>  route('subscriptions.createorrenew')
            ]));
        }
    }
}