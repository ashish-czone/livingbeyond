<?php
namespace Czone\Subscriptions\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Subscriptions\Models\Subscription;

class SubscriptionService{

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function canViewSubscriptions($user_id){

        return $this->_authorizationService->hasPermission($user_id, Subscription::PERMISSION_CAN_VIEW_SUBSCRIPTIONS);
    }

    public function getSubscriptions(array $criteria = []){

        $query = Subscription::select('subscriptions.subscription_id', 'subscriptions.starting_from', 'subscriptions.expiring_at', 'subscriptions.remarks', 'subscriptions.created_by', 'subscriptions.created_at', 'users.email', 'subscription_types.title')
            ->join('users', 'users.id', '=', 'subscriptions.user_id')
            ->join('subscription_types', 'subscription_types.subscription_type_id', '=', 'subscriptions.subscription_type_id')
        ;

        $result = $query->get();

        return $result;
    }

    public function getSubscriptionTypeById($subscriptionId){

        return Subscription::find($subscriptionId);
    }

    public function addSubscription(array $subscription){

    }
}