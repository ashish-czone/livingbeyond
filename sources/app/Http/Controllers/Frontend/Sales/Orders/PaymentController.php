<?php

namespace App\Http\Controllers\Frontend\Sales\Orders;


use App\Http\Controllers\FrontendController;
use Czone\Sales\Orders\Models\Order;
use Czone\Sales\Payments\GatewayInterface;
use Czone\Subscriptions\Events\SubscriptionActivatedEvent;
use Czone\Subscriptions\Events\SubscriptionActivationErrorEvent;
use Czone\Subscriptions\Services\SubscriptionService;
use Beyond\Users\Services\UserService;
use Illuminate\Support\Facades\Input;
use Czone\Sales\Orders\Requests\OrderRequest;
use Request;

class PaymentController extends FrontendController
{
    protected $_gateway;
    protected $_subscriptionService;
    protected $_userService;

    public function __construct(GatewayInterface $gateway, SubscriptionService $subscriptionService, UserService $userService)
    {
        parent::__construct();
        $this->_gateway = $gateway;
        $this->_subscriptionService = $subscriptionService;
        $this->_userService = $userService;
    }

    //pay.php
    public function displayForm($orderId){
        $order = Order::find($orderId);
        $this->_gateway->setOrder($order);

        return view('sales.orders.payment_form', compact('order'));
    }

    //post.php
    public function postForm(OrderRequest $orderRequest){

        return view('sales.orders.payment_postform');
    }

    //response.php
    public function response(){
        return view('sales.orders.payment_response');
    }

    public function confirmation(){
        return view('sales.orders.payment_confirmation');
    }

    public function payment(){

       /* $request = Request::all();

        if(isset($request['Redirecturl'])){
            $response = ['order_id' => $request['Orderid'], 'amount' => $request['Amount'], 'Status' => 'AU'];
            return redirect()->route('payment.redirectUrl', $response);
        }*/
    }

    public function callback(){

        //$result = $this->_gateway->getPaymentResult(Input::all());

        //dd('i am in callback');

        session_start();
        $HASHING_METHOD = 'sha512';  // md5,sha1

// This confirm.php used to show payment status and response parameters.
        if(!isset($_SESSION['SECRET_KEY']) || empty($_SESSION['SECRET_KEY']))
            $_SESSION['SECRET_KEY'] = '4b5adbbb35c3e5b1ffa42aca78e405f5'; //set your secretkey here

        $hashData = $_SESSION['SECRET_KEY'];
        $response = array();
        //print_r($_POST);

        ksort($_POST);
        foreach ($_POST as $key => $value){
            if (strlen($value) > 0 && $key != 'SecureHash') {
                $hashData .= '|'.$value;
            }
        }
        if (strlen($hashData) > 0) {
            $secureHash = strtoupper(hash($HASHING_METHOD , $hashData));

            if($secureHash != $_POST['SecureHash']){
                echo '<h1>Error!</h1>';
                echo '<p>Hash validation failed</p>';
                exit;
            } else {
                $response = $_SESSION['paymentResponse'][$_POST['PaymentID']];
            }
        } else {
            echo '<h1>Error!</h1>';
            echo '<p>Invalid response</p>';
            exit;
        }

        if($response['paymentStatus']=='SUCCESS')
        {
            //$request = Request::all();
            $orderId = $response['MerchantRefNo'];

            $this->_subscriptionService->activateSubscription($orderId, \Auth::user(), $response);
            $response = ['success' => 1];

        }else{
            event(new SubscriptionActivationErrorEvent(\Auth::user(), []));
            $response = ['success' => 0, 'message' => 'Invalid request could not process.'];
        }
        $user = $this->_userService->getExtendedInfoById(\Auth::user()->id);
        //return view('sales.orders.payment_response', compact('response'));
        $revisitIntervals    =   $this->_userService->getRevisitIntervals();
        return redirect()->route('user.index', compact('response', 'user', 'revisitIntervals'));
        //return view('beyond.users.index', compact('response', 'user', 'revisitIntervals'));
    }

}