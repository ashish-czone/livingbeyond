<?php
namespace Beyond\Documents\Policies;

use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Users\Models\User;
use Beyond\Documents\Models\Document;
use Czone\Core\Media\Models\Media;

class DocumentPolicy extends ModelPolicy
{
    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function view(User $user){

        return $this->_authorizationService->hasPermission($user->id, Document::PERMISSION_CAN_VIEW_DOCUMENTS);
    }

    public function display(User $user, Document $document){
        if($this->isDocumentOwner($user, $document)){
            return true;
        }
        return $this->_authorizationService->hasPermission($user->id, Document::PERMISSION_CAN_VIEW_DOCUMENTS);
    }

    public function add(User $user){

        return $this->_authorizationService->hasPermission($user->id, Document::PERMISSION_CAN_ADD_DOCUMENTS);
    }

    public function edit(User $user, Document $document){

        if($this->isDocumentOwner($user, $document) && $this->_authorizationService->hasPermission($user->id, Document::PERMISSION_CAN_EDIT_DOCUMENTS)){
            return true;
        }
    }

    public function delete(User $user, Document $document){

        if($this->isDocumentOwner($user, $document) && $this->_authorizationService->hasPermission($user->id, Document::PERMISSION_CAN_EDIT_DOCUMENTS)){
            return true;
        }
    }

    public function share(User $user, Document $document){

        if($this->isDocumentOwner($user, $document) && $this->_authorizationService->hasPermission($user->id, Document::PERMISSION_CAN_SHARE_DOCUMENTS)){
            return true;
        }
    }

    private function isMediaOwner($user,$media)
    {
        if($media->created_by == $user->id){
            return true;
        }
    }

    private function isDocumentOwner($user, $document){

        if($document->owner_id == $user->id){
            return true;
        }
    }
}