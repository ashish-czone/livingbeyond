<?php

namespace Czone\Subscriptions\Services;

use Czone\Subscriptions\Models\Subscription;

class SubscriptionService
{

    protected $_subscription;

    public function __construct(Subscription $subscription)
    {
        $this->_subscription = $subscription;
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



}