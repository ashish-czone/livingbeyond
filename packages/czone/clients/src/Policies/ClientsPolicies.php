<?php

namespace Czone\Clients\Policies;

use Czone\Core\Policies\ModelPolicy;
use Czone\Authorization\Services\AuthorizationService;
use Czone\Users\Models\User;
use Czone\Clients\Models\Client;

class ClientsPolicies extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Client::PERMISSION_CAN_VIEW_CLIENTS);
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, Client::PERMISSION_CAN_ADD_CLIENTS);
    }

    public function edit(User $user){

        return $this->_authorizationService->hasPermission($user->id, Client::PERMISSION_CAN_EDIT_CLIENTS);
    }

    public function delete(User $user){

        return $this->_authorizationService->hasPermission($user->id, Client::PERMISSION_CAN_DELETE_CLIENTS);
    }


}
