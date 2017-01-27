<?php

namespace Czone\Subscriptions\Controllers;

use App\Http\Controllers\Controller;
use Czone\Orders\Models\Order;
use Czone\Orders\Services\OrderService;
use Czone\Subscriptions\Services\SubscriptionTypeService;
use Request;
use Validator;

class SubscriptionTypeController extends Controller{

    protected $_subscriptionTypeService;
    protected $_orderService;

    public function __construct(SubscriptionTypeService $subscriptionTypeService, OrderService $orderService){

        $this->_subscriptionTypeService = $subscriptionTypeService;
        $this->_orderService = $orderService;
    }

    public function index(){

        $subscriptionTypes = $this->_subscriptionTypeService->getSubscriptionTypes();
        $durationTypes = json_encode($this->_subscriptionTypeService->getDurationTypeOptions());
        return view('subscriptions::index', compact('subscriptionTypes', 'durationTypes'));
    }

    public function store(){

        $user_id = \Auth::id();
        $request = Request::all();

        $validator = Validator::make($request, Order::$validationRules, Order::$validationMessages);

        if ($validator->passes()) {

            $subscriptionType = $this->_subscriptionTypeService->getSubscriptionTypeById($request['subscription_type_id']);
            $request['user_id'] = $user_id;
            $request['description'] = $subscriptionType->title . " Membership for " . $subscriptionType->duration . ' ' . $subscriptionType->duration_type;
            $request['amount'] = $subscriptionType->amount;
            $order = $this->_orderService->addOrder($request);
            return redirect()->route('payment.create', ['order_id' => $order->order_id]);

        }else{
            $response = ['success' => 0, 'message' => $validator];
        }

        return response()->json($response);
    }
}