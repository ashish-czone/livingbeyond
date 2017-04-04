<?php

    namespace Beyond\Investments\Policies;

    use Czone\Core\Policies\ModelPolicy;
    use Czone\Core\Authorization\Services\AuthorizationService;
    use Czone\Core\Users\Models\User;
    use Beyond\Investments\Models\Investment;

    class InvestmentsPolicies extends ModelPolicy
    {
        protected $_authorizationService;

        public function __construct(AuthorizationService $authorizationService)
        {
            $this->_authorizationService = $authorizationService;
        }

        public function view(User $user){

            return $this->_authorizationService->hasPermission($user->id, Investment::PERMISSION_CAN_VIEW_FINCOSURES);
        }

        public function add(User $user){

            return $this->_authorizationService->hasPermission($user->id, Investment::PERMISSION_CAN_ADD_FINCOSURES);
        }

        public function edit(User $user, Investment $investment){

            if($this->isInvestmentOwner($user, $investment)){
                return true;
            }
            return $this->_authorizationService->hasPermission($user->id, Investment::PERMISSION_CAN_EDIT_FINCOSURES);
        }

        public function delete(User $user, Investment $investment){

            if($this->isInvestmentOwner($user, $investment)){
                return true;
            }
            return $this->_authorizationService->hasPermission($user->id, Investment::PERMISSION_CAN_DELETE_FINCOSURES);
        }

        private function isInvestmentOwner($user, $investment){

            if($investment->user_id == $user->id){
                return true;
            }
        }
    }