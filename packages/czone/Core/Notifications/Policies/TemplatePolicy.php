<?php

namespace Czone\Core\Notifications\Policies;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Core\Users\Models\User;

class TemplatePolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user){

        return $this->_authorizationService->hasPermission($user->id, NotificationTemplate::PERMISSION_CAN_EDIT_TEMPLATES);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, NotificationTemplate::PERMISSION_CAN_VIEW_TEMPLATES);
    }

}