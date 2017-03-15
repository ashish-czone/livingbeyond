<?php

namespace Czone\Core\Authorization\Policies;

use Czone\Core\Authorization\Models\Role;
use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Users\Models\User;

class AuthorizationPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user){

        return $this->_authorizationService->hasPermission($user->id, Role::PERMISSION_CAN_EDIT_ROLES);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Role::PERMISSION_CAN_VIEW_ROLES);
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, Role::PERMISSION_CAN_ADD_ROLES);
    }

    public function delete(User $user){

        return $this->_authorizationService->hasPermission($user->id, Role::PERMISSION_CAN_DELETE_ROLES);
    }
}