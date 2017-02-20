<?php

namespace Czone\Subscriptions\Policies;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Subscriptions\Models\SubscriptionType;
use Czone\Core\Users\Models\User;

class SubscriptionTypePolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_EDIT_SUBSCRIPTION_TYPES);
    }

    public function delete(User $user){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_DELETE_SUBSCRIPTION_TYPES);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_VIEW_SUBSCRIPTION_TYPES);
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, SubscriptionType::PERMISSION_CAN_ADD_SUBSCRIPTION_TYPES);
    }

}