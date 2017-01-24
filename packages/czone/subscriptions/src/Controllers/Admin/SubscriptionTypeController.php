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
        $subscription_types = $this->_subscriptionTypeService->getSubscriptionTypes([]);
        $durationTypes = json_encode($this->_subscriptionTypeService->getDurationTypeOptions());
        $saveUrl = route('admin.subscriptionType.create');
        return view('subscriptions::admin.subscription_types', compact('subscription_types', 'saveUrl', 'durationTypes'));
    }

    public function create(){

        return response()->json(['success' => 1]);
    }

    public function store(){

        $userId = \Auth::id();
        $request = Request::all();

        $validator = Validator::make($request, SubscriptionType::$validationRules, SubscriptionType::$validationMessages);

        if ($validator->passes()) {
            $request['created_by'] = $userId;
            $subscriptionType = $this->_subscriptionTypeService->addSubscriptionType($request);
            $response = ['success' => 1, 'subscriptionType' => $subscriptionType];

        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return Response::json($response);
    }

    public function edit(SubscriptionType $subscriptionType){

        $id = $subscriptionType->subscription_type_id;
        $subscriptionType = $this->_subscriptionTypeService->getSubscriptionTypeById($id);
        return response()->json(['success' => 1, 'subscriptionType' => $subscriptionType]);
    }

    public function update(SubscriptionType $subscriptionType){

        $id = $subscriptionType->subscription_type_id;
        $request = Request::all();
        $validationRules = ['title'  => 'required'];

        $validator = Validator::make($request, $validationRules, SubscriptionType::$validationMessages);

        if ($validator->passes()) {

            $subscriptionType = $this->_subscriptionTypeService->editSubscriptionType($id, $request);
            $response = ['success' => 1, 'subscriptionType' => $subscriptionType];
        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return Response::json($response);
    }

    public function destroy(SubscriptionType $subscriptionType){

        $id = $subscriptionType->subscription_type_id;
        $this->_subscriptionTypeService->deleteSubscriptionType($id);
        return response()->json(['success' => 1]);
    }


}