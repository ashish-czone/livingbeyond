<?php

namespace Tests\Feature;

use Beyond\Users\Services\UserService;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Sales\Orders\Services\OrderService;
use Czone\Subscriptions\Services\SubscriptionService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class UserTest extends TestCase
{

    use DatabaseTransactions;

    /**
     * Tests whether the subscription expiry command will actually end user's subscription after the said period
     * This code tests it for 1 year subscription only
     *
     * @return void
     */
    public function testCommands()
    {

        /**
         * @var $userService UserService
         */
        $userService = App::make(UserService::class);
        $user = [
            'name' => 'Test User',
            'email' => 'xyz@czonetechnologies.com',
            'mobile' => '5345343232',
            'password' => 'testing',
            'status' => 'active'
        ];
        $user = $userService->addUser($user);

        try{
            /**
             * @var $orderService OrderService
             */
            $orderService = App::make(OrderService::class);
            $order = $orderService->addOrder([
                'user_id' => $user->id,
                'amount' => 899,
                'subscription_type_id' => 11
            ]);

            /**
             * @var $subscriptionService SubscriptionService
             */
            $subscriptionService = App::make(SubscriptionService::class);
            $subscriptionService->activateSubscription($order->order_id, $user, [
                'MerchantRefNo' => $order->order_id,
                'PaymentID' => 354,
                'RequestID' => 24332,
                'TransactionID' => 654645,
                'paymentStatus' => 'SUCCESS'
            ]);


        }catch(\InvalidArgumentException $exception){
            echo $exception->getMessage();
        }

        $this->assertDatabaseHas('authorization_user_role', [
            'user_id' => $user->id,
            'role_id' => 9
        ]);

        $yearAhead = strtotime('+1 Year');

        Artisan::call('subscriptionExpired', [
            'currentDate' => date('Y-m-d', strtotime('-1 day', $yearAhead)),
            'period' => -1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("No subscriptions expired", $resultAsText);

        Artisan::call('subscriptionExpired', [
            'currentDate' => date('Y-m-d', strtotime('+1 day', $yearAhead)),
            'period' => -1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("No subscriptions expired", $resultAsText);


        //////////

        Artisan::call('subscriptionExpired', [
            'currentDate' => date('Y-m-d', $yearAhead),
            'period' => -1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User Test User's subscription has expired", $resultAsText);

        $this->assertDatabaseMissing('authorization_user_role', [
            'user_id' => $user->id,
            'role_id' => 9
        ]);

    }


}
