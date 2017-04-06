<?php

    namespace Beyond\Consultants\Policies;

    use Czone\Core\Authorization\Services\AuthorizationService;
    use Czone\Core\Policies\ModelPolicy;
    use Czone\Core\Users\Models\User;
    use Beyond\Consultants\Models\Consultant;

    class ConsultantsPolicies extends ModelPolicy
    {
        protected $_authorizationService;

        public function __construct(AuthorizationService $authorizationService)
        {
            $this->_authorizationService = $authorizationService;
        }

        public function edit(User $user, Consultant $consultant){

            if($user->id == $consultant->user_id){
                return true;
            }

            return $this->_authorizationService->hasPermission($user->id, Consultant::PERMISSION_CAN_EDIT_CONSULTANTS);
        }

        public function delete(User $user, Consultant $consultant){

            if($user->id == $consultant->user_id){
                return true;
            }

            return $this->_authorizationService->hasPermission($user->id, Consultant::PERMISSION_CAN_DELETE_CONSULTANTS);
        }

        public function view(User $user){

            return $this->_authorizationService->hasPermission($user->id, Consultant::PERMISSION_CAN_VIEW_CONSULTANTS);
        }

        public function add(User $user){

            return $this->_authorizationService->hasPermission($user->id, Consultant::PERMISSION_CAN_ADD_CONSULTANTS);
        }
    }