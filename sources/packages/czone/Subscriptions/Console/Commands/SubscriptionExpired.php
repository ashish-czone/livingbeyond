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

    /**
     * @var string currentDate format 'YY-mm-dd' eg., 2017-05-05
     */
    protected $signature = 'subscriptionExpired {currentDate?} {period?}';

    protected $description = 'remove users entry from role table';

    public function handle(){
        $currentDate = $this->argument('currentDate') ? $this->argument('currentDate'): date('Y-m-d');
        $periods    =   $this->argument('period') ? [$this->argument('period')]: [-1,-3];

        foreach ($periods as $period)
        {
            $this->process($period, $currentDate);
        }
    }

    private function process($period, $currentDate)
    {
        $users = User::select('users.id', 'users.email', 'users.name', 'users.mobile', DB::raw('MAX(subscriptions.expiring_at) as expiring_at'))
            ->join('subscriptions', 'subscriptions.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.email', 'users.name', 'users.mobile')
            // strtotime('-3 day') cron runs after one day and we have to send mail after 2days of subscription expired
            ->havingRAW("MAX(subscriptions.expiring_at) = '".date('Y-m-d', strtotime($period.' day', strtotime($currentDate)))."'")
            ->get();

        if(count($users) == 0){
            $this->info("No subscriptions expired today or 2 days ago. Current date: $currentDate");
        }
        foreach($users as $user){

            if($period!=-1){
                $this->info("User {$user->name}'s subscription expired 2 days ago, Current Date: $currentDate, Expiry: {$user->expiring_at}");
                event(new SubscriptionExpiredEvent($user, [
                    SubscriptionExpiredEvent::DATA_USER_NAME=> $user->name,
                    SubscriptionExpiredEvent::DATA_SUBSCRIPTION_EXPIRING_AT=> date("d/m/Y", strtotime($user->expiring_at)),
                    SubscriptionExpiredEvent::DATA_SUBSCRIPTION_RENEW_URL  =>  route('subscriptions.createorrenew')
                ]));

            }else{
                $this->info("User {$user->name}'s subscription has expired, Current Date: $currentDate, Expiry: {$user->expiring_at}");
                UserRole::where('user_id', $user->id)->delete();
            }
        }
    }
}