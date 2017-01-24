<?php

namespace Czone\Ticket\Policies;

use Czone\Authorization\Models\Role;
use Czone\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Users\Models\User;

class TicketPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Role::PERMISSION_CAN_VIEW_ROLES);
    }

    public function delete(User $user){

        return $this->_authorizationService->hasPermission($user->id, Role::PERMISSION_CAN_DELETE_ROLES);
    }
}