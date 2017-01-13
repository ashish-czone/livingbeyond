<?php

namespace Czone\Subscriptions\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionType;

class SubscriptionService
{

    protected $_subscription;
    protected $_authorizationService;

    public function __construct(Subscription $subscription, AuthorizationService $authorizationService)
    {
        $this->_subscription = $subscription;
        $this->_authorizationService = $authorizationService;
    }

    public function addSubscriptionType(array $subscriptionType){

    }

    public function editSubscriptionType(int $subscriptionTypeId, array $subscriptionType){

    }

    public function deleteSubscriptionType(int $subscriptionTypeId){

    }

    public function getSubscriptionTypes(array $criteria = []){

    }

    public function addSubscription(array $subscription){

    }

    public function getSubscriptionsExpiringWithin($days){

    }


    public function canViewSubscriptionTypes($user_id){

        return $this->_authorizationService->hasPermission($user_id, SubscriptionType::PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES);
    }



}