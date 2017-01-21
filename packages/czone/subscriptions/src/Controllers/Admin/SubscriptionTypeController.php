<?php

namespace Czone\Subscriptions\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Subscriptions\Models\SubscriptionType;
use Czone\Subscriptions\Services\SubscriptionService;
use Czone\Subscriptions\Services\SubscriptionTypeService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Validator;
use Response;

class SubscriptionTypeController extends Controller
{
    protected $_subscriptionTypeService;

    public function __construct(SubscriptionTypeService $subscriptionTypeService)
    {
        $this->_subscriptionTypeService = $subscriptionTypeService;
    }


    public function showTypes()
    {
        $user_id = \Auth::id();
        if($this->_subscriptionTypeService->canViewSubscriptionTypes($user_id)){
            $subscription_types = $this->_subscriptionTypeService->getSubscriptionTypes([]);
            $durationTypes = json_encode($this->_subscriptionTypeService->getDurationTypeOptions());
            $saveUrl = route('admin.subscriptionType.create');
            return view('subscriptions::admin.subscription_types', compact('subscription_types', 'saveUrl', 'durationTypes'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function create(){

        $user_id = \Auth::id();
        if($this->_subscriptionTypeService->canAddSubscriptionType($user_id)){
            return response()->json(['success' => 1]);
        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

    public function store($id = Null){

        $userId = \Auth::id();
        $request = Request::all();

        $validationRules = SubscriptionType::$validationRules;
        if($id){
            $validationRules = ['title'  => 'required'];
        }
        $validator = Validator::make($request, $validationRules, SubscriptionType::$validationMessages);

        if ($validator->passes()) {

            if($id){
                if($this->_subscriptionTypeService->canEditSubscriptionType($userId)){
                    $subscriptionType = $this->_subscriptionTypeService->editSubscriptionType($id, $request);
                    $response = ['success' => 1, 'subscriptionType' => $subscriptionType];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }

            }else{
                if($this->_subscriptionTypeService->canAddSubscriptionType($userId, $id)){
                    $request['created_by'] = $userId;
                    $subscriptionType = $this->_subscriptionTypeService->addSubscriptionType($request);
                    $response = ['success' => 1, 'subscriptionType' => $subscriptionType];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }
            }
        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return Response::json($response);
    }

    public function edit($id){

        $userId = \Auth::id();

        if($this->_subscriptionTypeService->canEditSubscriptionType($userId)){

            $subscriptionType = $this->_subscriptionTypeService->getSubscriptionTypeById($id);

            return response()->json(['success' => 1, 'subscriptionType' => $subscriptionType]);
        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

    public function destroy($id){

        $userId = \Auth::id();
        if($this->_subscriptionTypeService->canDeleteSubscriptionType($userId, $id)){
            $this->_subscriptionTypeService->deleteSubscriptionType($id);
            $response = ['success' => 1];
        }else{
            $response = ['success' => 0, 'message' => 'You are not authorized.'];
        }
        return response()->json($response);
    }


}