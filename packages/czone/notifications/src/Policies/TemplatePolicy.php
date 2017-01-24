<?php

namespace Czone\Notifications\Policies;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Notifications\Models\NotificationTemplate;
use Czone\Users\Models\User;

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