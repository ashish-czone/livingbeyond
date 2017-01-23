<?php

namespace Czone\Subscriptions\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Subscriptions\Models\SubscriptionType;

class SubscriptionTypeService
{
    const DURATION_TYPE_YEAR = 'Y';
    const DURATION_TYPE_MONTH = 'M';
    const DURATION_TYPE_DAY = 'D';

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

    public function canViewSubscriptionTypes($user_id){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES);
    }

    public function canAddSubscriptionType($user_id){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_ADD_SUBSCRIPTION_TYPES);
    }

    public function addSubscriptionType($subscriptionType){

        $subscriptionTypeObj = SubscriptionType::create($subscriptionType);
        return $subscriptionTypeObj;
    }

    public function canEditSubscriptionType($user_id){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_EDIT_SUBSCRIPTION_TYPES);
    }

    public function editSubscriptionType(int $subscriptionTypeId, array $subscriptionType){

        $subscriptionTypeObj = SubscriptionType::findOrFail($subscriptionTypeId);
        $subscriptionTypeObj->update($subscriptionType);
        return $subscriptionTypeObj;
    }

    public function canDeleteSubscriptionType(int $user_id, int $subscriptionTypeId){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_DELETE_SUBSCRIPTION_TYPES);
    }

    public function deleteSubscriptionType(int $subscriptionTypeId){

        $subscriptionType = SubscriptionType::findOrFail($subscriptionTypeId);
        $subscriptionType->delete();
    }

    public function getDurationTypeOptions(){

        return [
            self::DURATION_TYPE_YEAR => 'Years',
            self::DURATION_TYPE_MONTH => 'Months',
            self::DURATION_TYPE_DAY => 'Days'
        ];
    }
}