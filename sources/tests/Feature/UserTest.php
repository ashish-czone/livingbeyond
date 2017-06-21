<?php

namespace Tests\Feature;

use Beyond\Users\Services\UserService;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Core\Users\Models\User;
use Czone\Sales\Orders\Services\OrderService;
use Czone\Subscriptions\Services\SubscriptionService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\View;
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
        View::addLocation(resource_path('frontend/default/views/'));

        /**
         * @var $userService UserService
         */
        $userService = App::make(UserService::class);
        $user = [
            'name' => 'Ashish Goel',
            'email' => 'ashish@czonetechnologies.com',
            'mobile' => '5345343232',
            'password' => 'testing',
            'status' => 'active'
        ];
        $user = $userService->addUser($user);

        $userService->addPostSubscriptionInfo([
            'id' => $user->id,
            'revisit_interval' => 7,
            'confidants' => [
                [
                    'name' => 'Confidant1',
                    'email' => 'saurabh.sri@czonetechnologies.com',
                    'user_id' => $user->id,
                    'address' => ''
                ],
                [
                    'name' => 'Confidant2',
                    'email' => 'sachin.vishnoi@czonetechnologies.com',
                    'user_id' => $user->id,
                    'address' => ''
                ]
            ],
            'delete_confidants' => [],
            'children' => [],
            'delete_children' => []
        ]);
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

        $this->notLoggedInWithSubscriptionExpiryCommand($user);
        $this->notLoggedInCommand($user);
        $this->subscriptionCommand($user);

    }

    private function notLoggedInWithSubscriptionExpiryCommand($user)
    {
        $yearAhead = strtotime('1 year');

        $user->last_logged_in = date('Y-m-d H:i:s', strtotime('-5 days', $yearAhead));

        $user->save();


        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+2 days', $yearAhead)),
            'period' => -1
        ]);
        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for -1", $resultAsText);

        //////////////////
        $user->optout = 1;
        $user->save();

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+4 days', $yearAhead)),
            'period' => 1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("No user found", $resultAsText);

        $user->optout = 0;
        $user->save();
        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+4 days', $yearAhead)),
            'period' => 1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for 1", $resultAsText);

        /////////////
        $user->last_logged_in = date('Y-m-d H:i:s', strtotime('today', $yearAhead));
        $user->revisit_interval = 7;
        $user->save();

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+6 days', $yearAhead)),
            'period' => -1
        ]);
        // If you need result of console output
        $resultAsText = Artisan::output();
        //echo $resultAsText;
        $this->assertContains("No user found", $resultAsText);


        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+7 days', $yearAhead)),
            'period' => -1
        ]);
        // If you need result of console output
        $resultAsText = Artisan::output();
        //echo $resultAsText;
        $this->assertContains("No user found", $resultAsText);


        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+8 days', $yearAhead)),
            'period' => -1
        ]);
        // If you need result of console output
        $resultAsText = Artisan::output();
        //echo $resultAsText;
        $this->assertContains("No user found", $resultAsText);
    }

    private function notLoggedInCommand($user){
        $yearAhead = strtotime('+1 Year');

        $user->last_logged_in = date('Y-m-d H:i:s');

        $user->save();

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+5 days')),
            'period' => -3
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for -3", $resultAsText);

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+7 days')),
            'period' => -1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for -1", $resultAsText);

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+9 days')),
            'period' => 1
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for 1", $resultAsText);

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+15 days')),
            'period' => 7
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for 7", $resultAsText);

        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+22 days')),
            'period' => 14
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for 14", $resultAsText);


        Artisan::call('notifyNotLoggedInUsers', [
            'currentDate' => date('Y-m-d', strtotime('+23 days')),
            'period' => 15
        ]);

        // If you need result of console output
        $resultAsText = Artisan::output();
        echo $resultAsText;
        $this->assertContains("User did not log in for 15", $resultAsText);
    }

    private function subscriptionCommand($user){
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
        $this->assertContains("subscription has expired", $resultAsText);

        $this->assertDatabaseMissing('authorization_user_role', [
            'user_id' => $user->id,
            'role_id' => 9
        ]);
    }


}
