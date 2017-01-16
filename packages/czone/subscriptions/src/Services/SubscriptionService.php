<?php

namespace Czone\Subscriptions\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Subscriptions\Models\SubscriptionType;

class SubscriptionService
{

    protected $_subscription;
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function getSubscriptionTypes(array $criteria = []){

        $query = SubscriptionType::select('subscription_types.subscription_type_id', 'subscription_types.title', 'subscription_types.description', 'subscription_types.duration_type', 'subscription_types.duration', 'subscription_types.amount')
            ;

        $result = $query->get();

        return $result;
    }

    public function getSubscriptionTypeById($subscriptionTypeId){

        return SubscriptionType::find($subscriptionTypeId);
    }

    public function addSubscription(array $subscription){

    }

    public function getSubscriptionsExpiringWithin($days){

    }


    public function canViewSubscriptionTypes($user_id){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES);
    }

    public function canAddSubscriptionType($user_id){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_ADD_SUBSCRIPTION_TYPES);
    }

    public function addSubscriptionType($subscriptionType){

        try{
            $subscriptionType = SubscriptionType:: create($subscriptionType);
            $result = ['success' => 1, 'subscriptionType' => $subscriptionType];
        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    public function canEditSubscriptionType($user_id, $subscriptionTypeId){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_EDIT_SUBSCRIPTION_TYPES);
    }

    public function editSubscriptionType(int $subscriptionTypeId, array $subscriptionType){

        try{
            SubscriptionType::where('subscription_type_id', $subscriptionTypeId)
                ->update(['title' => $subscriptionType['title'], 'description' => $subscriptionType['description'], 'duration_type' => $subscriptionType['duration_type'], 'duration' => $subscriptionType['duration'], 'amount' => $subscriptionType['amount']])
                ;

            $subscriptionType = $this->getSubscriptionTypeById($subscriptionTypeId);
            $result = ['success' => 1, 'subscriptionType' => $subscriptionType];

        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    public function canDeleteSubscriptionType(int $user_id, int $subscriptionTypeId){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_DELETE_SUBSCRIPTION_TYPES);
    }

    public function deleteSubscriptionType(int $subscriptionTypeId){

        $subscriptionType = User::findOrFail($subscriptionTypeId);
        try{
            $subscriptionType->delete();
            return ['success' => 0];
        }catch (Exception $e){
            $message = $e->getMessage();
            return ['success' => 1, 'message' =>$message];
        }
    }
}