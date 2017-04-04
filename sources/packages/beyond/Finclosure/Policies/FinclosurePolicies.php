<?php
    namespace Beyond\Finclosure\Policies;

    use Czone\Core\Policies\ModelPolicy;
    use Czone\Core\Authorization\Services\AuthorizationService;
    use Czone\Core\Users\Models\User;
    use Beyond\Finclosure\Models\FinancialAccount;

    class FinclosurePolicies extends ModelPolicy
    {
        protected $_authorizationService;

        public function __construct(AuthorizationService $authorizationService)
        {
            $this->_authorizationService = $authorizationService;
        }

        public function view(User $user){

            return $this->_authorizationService->hasPermission($user->id, FinancialAccount::PERMISSION_CAN_VIEW_FINCOSURES);
        }

        public function add(User $user){

            return $this->_authorizationService->hasPermission($user->id, FinancialAccount::PERMISSION_CAN_ADD_FINCOSURES);
        }

        public function edit(User $user, FinancialAccount $financialAccount){

            if($this->isFinclosureOwner($user, $financialAccount)){
                return true;
            }
            return $this->_authorizationService->hasPermission($user->id, FinancialAccount::PERMISSION_CAN_EDIT_FINCOSURES);
        }

        public function delete(User $user, FinancialAccount $financialAccount){

            if($this->isFinclosureOwner($user, $financialAccount)){
                return true;
            }
            return $this->_authorizationService->hasPermission($user->id, FinancialAccount::PERMISSION_CAN_DELETE_FINCOSURES);
        }

        private function isFinclosureOwner($user, $financialAccount){

            if($financialAccount->user_id == $user->id){
                return true;
            }
        }
    }