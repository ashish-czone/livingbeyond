<?php

namespace Czone\Subscriptions\Policies;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Subscriptions\Models\SubscriptionType;
use Czone\Users\Models\User;

class SubscriptionTypePolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user, $subscriptionId){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_EDIT_SUBSCRIPTION_TYPES);
    }

    public function delete(User $user, $subscriptionTypeId){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_DELETE_SUBSCRIPTION_TYPES);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES);
    }

    public function add(User $user, $subscriptionTypeId = null){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_ADD_SUBSCRIPTION_TYPES);
    }

}