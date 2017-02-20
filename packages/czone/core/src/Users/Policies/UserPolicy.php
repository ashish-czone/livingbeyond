<?php

namespace Czone\Core\Users\Policies;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Users\Models\User;

class UserPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user, User $userObj){

        if($user->id == $userObj->id){
            return true;
        }

        return $this->_authorizationService->hasPermission($user->id, User::PERMISSION_CAN_EDIT_USERS);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, User::PERMISSION_CAN_VIEW_USERS);
    }

    public function delete(User $user, User $userObj){

        if($user->id == $userObj->id){
            return true;
        }

        return $this->_authorizationService->hasPermission($user->id, User::PERMISSION_CAN_DELETE_USERS);
    }
}