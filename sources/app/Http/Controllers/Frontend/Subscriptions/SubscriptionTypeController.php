<?php
namespace App\Http\Controllers\Frontend\Subscriptions;


use App\Http\Controllers\FrontendController;
use Czone\Sales\Orders\Models\Order;
use Czone\Sales\Orders\Services\OrderService;
use Czone\Subscriptions\Requests\SelectSubscriptionTypeRequest;
use Czone\Subscriptions\Services\SubscriptionService;
use Czone\Subscriptions\Services\SubscriptionTypeService;
use Czone\Core\Users\Services\UserService;
use Request;
use Validator;

class SubscriptionTypeController extends FrontendController{

    protected $_subscriptionTypeService;
    protected $_orderService;
    protected $_userService;
    protected $_subscriptionService;

    public function __construct(SubscriptionTypeService $subscriptionTypeService, OrderService $orderService, UserService $userService, SubscriptionService $subscriptionService){
        parent::__construct();
        $this->_subscriptionTypeService = $subscriptionTypeService;
        $this->_orderService = $orderService;
        $this->_userService = $userService;
        $this->_subscriptionService = $subscriptionService;
    }

    public function index(){

        $user = \Auth::user();
        $subscriptionTypes = $this->_subscriptionTypeService->getSubscriptionTypes();
        $subscriber =   $this->_subscriptionService->isActiveSubscriber($user->id);

        return $subscriber ? view('subscriptions.subscriber', compact('subscriber')) : view('subscriptions.index', compact('subscriptionTypes', 'user'));
    }

    public function subscribeOrRenew()
    {
        $user = \Auth::user();
        $subscriptionTypes = $this->_subscriptionTypeService->getSubscriptionTypes();

        return view('subscriptions.index', compact('subscriptionTypes', 'user'));
    }

    public function store(SelectSubscriptionTypeRequest $selectSubscriptionTypeRequest){

        //$userId = \Auth::id();
        $request = Request::all();

        //$this->_userService->updateProfile($userId, $request);
        /*$subscriptionType = $this->_subscriptionTypeService->getSubscriptionTypeById($request['subscription_type_id']);

        $order['user_id'] = $userId;
        $durationType = $this->_subscriptionTypeService->getDurationTypeOptions();
        $order['description'] = $subscriptionType->title . " Membership for " . $subscriptionType->duration . ' ' . $durationType[$subscriptionType->duration_type];
        $order['amount'] = $subscriptionType->amount;
        $order['subscription_type_id'] = $subscriptionType->subscription_type_id;
        $order = $this->_orderService->addOrder($order);*/

        $redirectUrl =  route('payment.create', ['subscription_type_id' => $request['subscription_type_id']]);
        //session(['order_id' => $order->order_id]);
        return response()->json(['success' => 1, 'redirect_url' => $redirectUrl]);
    }
}