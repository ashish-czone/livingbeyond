<?php
namespace Beyond\Epilogues\Policies;

use Beyond\Epilogues\Models\Epilogue;
use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Users\Models\User;

class EpiloguePolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function request(User $user){

        return $this->_authorizationService->hasPermission($user->id, Epilogue::PERMISSION_CAN_REQUEST_EPILOGUE);
    }

    private function isDocumentOwner($user, $document){

        if($document->owner_id == $user->id){
            return true;
        }
    }
}