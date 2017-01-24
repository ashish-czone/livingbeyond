<?php

namespace Czone\Subscriptions\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Services\SubscriptionService;
use Request;
use Validator;

class SubscriptionController extends Controller
{

    protected $_subscriptionService;

    public function __construct(SubscriptionService $subscriptionService){

        $this->_subscriptionService = $subscriptionService;
    }

    public function index(){

        $subscriptions = $this->_subscriptionService->getSubscriptions();
        $saveUrl = route('admin.subscription.create');
        return view('subscriptions::admin.index', compact('subscriptions', 'saveUrl'));
    }

    public function create(){

        return response()->json(['success' => 1]);
    }

    public function store(Subscription $subscription = Null){
        $id = $subscription->subscription_id;
        $userId = \Auth::id();
        $request = Request::all();

        $validationRules = Subscription::$validationRules;

        $validator = Validator::make($request, $validationRules, Subscription::$validationMessages);

        if ($validator->passes()) {

            if($id){
                $subscription = $this->_subscriptionService->editSubscription($id, $request);
                $subscription = $this->_subscriptionService->getSubscriptionById($subscription->subscription_id);

            }else{
                $request['created_by'] = $userId;
                $subscription = $this->_subscriptionService->addSubscription($request);
            }
            $response = ['success' => 1, 'subscription' => $subscription];
        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return response()->json($response);
    }

    public function edit($id){

        $subscription = $this->_subscriptionService->getSubscriptionById($id);
        return response()->json(['success' => 1, 'subscription' => $subscription]);
    }

    public function destroy($id){

        $this->_subscriptionService->deleteSubscription($id);
        return response()->json(['success' => 1]);
    }

}