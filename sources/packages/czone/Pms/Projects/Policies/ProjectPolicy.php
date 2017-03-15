<?php

namespace Czone\Pms\Projects\Policies;

use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Pms\Projects\Models\Project;
use Czone\Core\Users\Models\User;

class ProjectPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function edit(User $user, Project $project){

        if($user->id == $project->created_by){
            return true;
        }

        return $this->_authorizationService->hasPermission($user->id, Project::PERMISSION_CAN_EDIT_PROJECTS);
    }

    public function delete(User $user, Project $project){

        if($user->id == $project->created_by){
            return true;
        }

        return $this->_authorizationService->hasPermission($user->id, Project::PERMISSION_CAN_DELETE_PROJECTS);
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Project::PERMISSION_CAN_VIEW_PROJECTS);
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, Project::PERMISSION_CAN_ADD_PROJECTS);
    }

}