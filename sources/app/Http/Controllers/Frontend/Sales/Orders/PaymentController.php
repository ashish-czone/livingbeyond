<?php

namespace App\Http\Controllers\Frontend\Sales\Orders;


use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Czone\Sales\Orders\Models\Order;
use Czone\Sales\Orders\Services\OrderService;
use Czone\Sales\Payments\GatewayInterface;
use Czone\Subscriptions\Events\SubscriptionActivatedEvent;
use Czone\Subscriptions\Events\SubscriptionActivationErrorEvent;
use Czone\Subscriptions\Models\SubscriptionType;
use Czone\Subscriptions\Requests\SelectSubscriptionTypeRequest;
use Czone\Subscriptions\Services\SubscriptionService;
use Beyond\Users\Services\UserService;
use Czone\Subscriptions\Services\SubscriptionTypeService;
use Illuminate\Support\Facades\Input;
use Czone\Sales\Orders\Requests\OrderRequest;
use Illuminate\Support\Facades\Mail;
use Request;

class PaymentController extends FrontendController
{
    protected $_gateway;
    protected $_subscriptionService;
    protected $_userService;
    protected $_subscriptionTypeService;
    protected $_orderService;

    public function __construct(GatewayInterface $gateway, SubscriptionTypeService $subscriptionTypeService, SubscriptionService $subscriptionService, UserService $userService, OrderService $orderService)
    {
        parent::__construct();
        $this->_gateway = $gateway;
        $this->_subscriptionService = $subscriptionService;
        $this->_subscriptionTypeService =   $subscriptionTypeService;
        $this->_userService = $userService;
        $this->_orderService    =   $orderService;
    }

    public function postForm(SelectSubscriptionTypeRequest $request){

        $request = Request::all();

        $subscriptionType   =   SubscriptionType::findOrFail($request['subscription_type_id']);

        if($subscriptionType->trial){
            throw new \InvalidArgumentException("Invalid subscription type", 401);
        }

        $user = User::findOrFail(\Auth::id());


        $subscriptionType = $this->_subscriptionTypeService->getSubscriptionTypeById($request['subscription_type_id']);

         $order['user_id'] = $user->id;
         $durationType = $this->_subscriptionTypeService->getDurationTypeOptions();
         $order['description'] = $subscriptionType->title . " Membership for " . $subscriptionType->duration . ' ' . $durationType[$subscriptionType->duration_type];
         $order['amount'] = $subscriptionType->amount;
         $order['subscription_type_id'] = $subscriptionType->subscription_type_id;
         $order = $this->_orderService->addOrder($order);

        $_POST['reference_no']    =   $order->order_id;
        $_POST['amount']          =   $order->amount;
        $_POST['description']     =   $order->description;
        $_POST['return_url']      =   route('payment.response');

        /***
        code mail reff no to user and admin
         *
         **/

        Mail::send('sales.orders.order_initiation_user_mail',['user'=>$user->toArray(), 'order'=>$order->toArray()], function($message) use ($user, $order){
            $message->to($user->email);
            $message->subject('ORDER REF NO. '.$order->order_id. ' – SUBSCRIPTION PAYMENT INITIATED');
            $message->bcc(config("subscription_config.invoice.address", 'invoice@livingbeond.in'));
        });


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
                echo '<p>Hash validation failed</p><a href="'.route('home').'">Home</a>"';
                exit;
            } else {
                $response = $_SESSION['paymentResponse'][$_POST['PaymentID']];
            }
        } else {
            echo '<h1>Error!</h1>';
            echo '<p>Invalid response</p><a href="'.route('home').'">Home</a>"';
            exit;
        }


        $orderId = $response['MerchantRefNo'];
        $order    =   Order::findOrFail($orderId);

        if(!is_null($order->paymentStatus))
        {
            echo '<h1>Error</h1>';
            echo 'Invalid reference number: '.$response['MerchantRefNo']. '. <a href="'.route('home').'">Home</a>';
            exit;
        }


        if($response['paymentStatus']=='SUCCESS' && ($order->user_id==\Auth::id() && $order->amount==$response['Amount']))
        {
            //$request = Request::all();
            $this->_subscriptionService->activateSubscription($order->order_id, \Auth::user(), $response);
            session(['success' => 1, 'payment'=>['TransactionID'=>$response['TransactionID'], 'paymentStatus'=>$response['paymentStatus'], 'ResponseMessage'=>$response['ResponseMessage'], 'Amount'=>$response['Amount']]]);

        }else{
            $order->paymentStatus   =   'FAILED';
            $order->save();

            //event(new SubscriptionActivationErrorEvent(\Auth::user(), []));

            session(['success' => 0, 'message' => 'Your payment was unsuccessful. Please try again.', 'payment'=>['TransactionID'=>$response['TransactionID'], 'paymentStatus'=>$response['paymentStatus'], 'ResponseMessage'=>$response['ResponseMessage'], 'Amount'=>$response['Amount']]]);
            //return redirect()->route('myProfile');
        }

        return redirect()->route('payment.confirmation');
    }

}