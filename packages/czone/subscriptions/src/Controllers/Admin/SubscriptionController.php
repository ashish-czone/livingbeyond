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

        $user_id = \Auth::id();
        if($this->_subscriptionService->canViewSubscriptions($user_id)){
            $subscriptions = $this->_subscriptionService->getSubscriptions([]);
            $saveUrl = route('admin.subscription.create');
            return view('subscriptions::admin.index', compact('subscriptions', 'saveUrl'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function create(){

        $user_id = \Auth::id();
        if($this->_subscriptionService->canAddSubscription($user_id)){
            return response()->json(['success' => 1]);
        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

    public function store($id = Null){
        $userId = \Auth::id();
        $request = Request::all();

        $validationRules = Subscription::$validationRules;

        $validator = Validator::make($request, $validationRules, Subscription::$validationMessages);

        if ($validator->passes()) {

            if($id){
                if($this->_subscriptionService->canEditSubscription($userId, $id)){
                    $response = $this->_subscriptionService->editSubscription($id, $request);
                    $subscription = $this->_subscriptionService->getSubscriptionById($response->subscription_id);
                    $response = ['success' => 1, 'subscription' => $subscription];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }

            }else{
                if($this->_subscriptionService->canAddSubscription($userId)){
                    $request['created_by'] = $userId;
                    $response = $this->_subscriptionService->addSubscription($request);
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }
            }
        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return response()->json($response);
    }

    public function edit($id){

        $userId = \Auth::id();

        if($this->_subscriptionService->canEditSubscription($userId, $id)){

            $subscription = $this->_subscriptionService->getSubscriptionById($id);

            return response()->json(['success' => 1, 'subscription' => $subscription]);
        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

    public function destroy($id){

        $userId = \Auth::id();
        if($this->_subscriptionService->canDeleteSubscription($userId, $id)){
            $this->_subscriptionService->deleteSubscription($id);
            $response = ['success' => 1];
        }else{
            $response = ['success' => 0, 'message' => 'You are not authorized.'];
        }
        return response()->json($response);
    }

}