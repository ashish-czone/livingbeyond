<?php

namespace Czone\Ticket\Policies;

use Czone\Core\Authorization\Models\Role;
use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Ticket\Models\Ticket;
use Czone\Core\Users\Models\User;

class TicketPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, Ticket::PERMISSION_CAN_ADD_TICKETS);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Ticket::PERMISSION_CAN_VIEW_TICKETS);
    }

    public function edit(User $user){

        return $this->_authorizationService->hasPermission($user->id, Ticket::PERMISSION_CAN_EDIT_TICKETS);
    }

    public function delete(User $user){

        return $this->_authorizationService->hasPermission($user->id, Ticket::PERMISSION_CAN_DELETE_TICKETS);
    }
}