<?php

namespace Czone\Subscriptions\Policies;

use Czone\Core\Policies\ModelPolicy;
use Czone\Subscriptions\Models\Subscription;
use Czone\Users\Models\User;

class SubscriptionPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user){

        return $this->_authorizationService->hasPermission($user->user_id, Subscription::PERMISSION_CAN_EDIT_SUBSCRIPTIONS);
    }

}