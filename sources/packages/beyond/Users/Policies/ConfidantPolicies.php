<?php
    namespace Beyond\Users\Policies;

    use Czone\Core\Policies\ModelPolicy;
    use Czone\Core\Authorization\Services\AuthorizationService;
    use Czone\Core\Users\Models\User;
    use Beyond\Users\Models\Confidant;

    class ConfidantPolicies extends ModelPolicy
    {
        protected $_authorizationService;

        public function __construct(AuthorizationService $authorizationService)
        {
            $this->_authorizationService = $authorizationService;
        }

        public function view(User $user){

            return $this->_authorizationService->hasPermission($user->id, Confidant::PERMISSION_CAN_VIEW_CONFIDANTS);
        }

        public function add(User $user){

            return $this->_authorizationService->hasPermission($user->id, Confidant::PERMISSION_CAN_ADD_CONFIDANTS);
        }

        public function edit(User $user, Confidant $confidant){

            if($this->isOwner($user, $confidant)){
                return true;
            }
            return $this->_authorizationService->hasPermission($user->id, Confidant::PERMISSION_CAN_EDIT_CONFIDANTS);
        }

        public function delete(User $user, Confidant $confidant){

            if($this->isOwner($user, $confidant)){
                return true;
            }
            return $this->_authorizationService->hasPermission($user->id, Confidant::PERMISSION_CAN_DELETE_CONFIDANTS);
        }

        private function isOwner($user, $confidant){

            if($confidant->user_id == $user->id){
                return true;
            }
        }
    }