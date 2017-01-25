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
        return view('subscriptions::admin.index', compact('subscriptions'));
    }

    public function create(){

        return response()->json(['success' => 1]);
    }

    public function store(){

        $userId = \Auth::id();
        $request = Request::all();

        $validator = Validator::make($request, Subscription::$validationRules, Subscription::$validationMessages);

        if ($validator->passes()) {
            $request['created_by'] = $userId;
            $subscription = $this->_subscriptionService->addSubscription($request);
            $response = ['success' => 1, 'subscription' => $subscription];

        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return response()->json($response);
    }

    public function edit(Subscription $subscription){

        $id = $subscription->subscription_id;
        $subscription = $this->_subscriptionService->getSubscriptionById($id);
        return response()->json(['success' => 1, 'subscription' => $subscription]);
    }

    public function update(Subscription $subscription){

        $id = $subscription->subscription_id;
        $request = Request::all();

        $validator = Validator::make($request, Subscription::$validationRules, Subscription::$validationMessages);

        if ($validator->passes()) {

            $subscription = $this->_subscriptionService->editSubscription($id, $request);
            $subscription = $this->_subscriptionService->getSubscriptionById($subscription->subscription_id);
            $response = ['success' => 1, 'subscription' => $subscription];
        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return response()->json($response);
    }

    public function destroy(Subscription $subscription){

        $id = $subscription->subscription_id;
        $this->_subscriptionService->deleteSubscription($id);
        return response()->json(['success' => 1]);
    }

    public function search(){

        $request = Request::all();
        $subscriptions = $this->_subscriptionService->getSubscriptions($request);

        return response()->json(['success' => 1, 'subscriptions' => $subscriptions]);
    }

}