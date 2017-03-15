<?php

namespace Czone\Subscriptions\Policies;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Subscriptions\Models\Subscription;
use Czone\Core\Users\Models\User;

class SubscriptionPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user, Subscription $subscription){

        if($user->id == $subscription->user_id){
            return true;
        }

        return $this->_authorizationService->hasPermission($user->id, Subscription::PERMISSION_CAN_EDIT_SUBSCRIPTIONS);
    }

    public function delete(User $user, Subscription $subscription){

        if($user->id == $subscription->user_id){
            return true;
        }

        return $this->_authorizationService->hasPermission($user->id, Subscription::PERMISSION_CAN_DELETE_SUBSCRIPTIONS);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Subscription::PERMISSION_CAN_VIEW_SUBSCRIPTIONS);
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, Subscription::PERMISSION_CAN_ADD_SUBSCRIPTIONS);
    }

}