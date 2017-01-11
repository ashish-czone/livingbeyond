<?php

namespace Czone\Users\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Users\Models\User;
use DB;

class UserService{

    const MEDIA_COLLECTION_IMAGE = 1;
    const MEDIA_COLLECTION_PROFILE = 2;
    const MEDIA_COLLECTION_ATTACHMENT = 3;

    const UPLOADED_TYPE = 'users';

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService){

        $this->_authorizationService = $authorizationService;
    }

    public function canViewTickets($userId){

        return $this->_authorizationService->hasPermission($userId, 'users.can_view_user');
    }

    public function getUsers(array $criteria){

        $query = User::select('users.id', 'users.name', 'users.email', 'authorization_role.title as role_title', 'authorization_user_role.user_role_id')
            ->join('authorization_user_role', 'users.id', '=', 'authorization_user_role.user_id')
            ->join('authorization_role', 'authorization_role.role_id', '=', 'authorization_user_role.role_id')
            ;

        $result = $query->get()
            ;

        return $result;

    }

    public function getUserById($userId){

        return DB::table('users')
            ->select('id', 'name', 'email', 'mobile', 'date_of_birth')
            ->where('id', $userId)
            ->first()
            ;
    }

    public function canDeleteUser($userId, $toBeDeletedUserId){

        return $this->_authorizationService->hasPermission($userId, 'users.can_delete_user');
    }

    public function deleteUser($userId){

        $user = User::findOrFail($userId);
        try{
            $user->delete();
            $message = 'User successfully deleted!';
            $success = 1;
        }catch (Exception $e){
            $message = $e->getMessage();
            $success = 0;
        }
        return ['success' => $success, 'message' =>$message];
    }

    public function canEditUser($userId, $toBeDeletedUserId){

        return $this->_authorizationService->hasPermission($userId, 'users.can_edit_user');
    }

    public function updateUser($user, $id){

        try{
            $userRef = new User();
            $userRef->id = $id;
            $userRef->name = $user->name;
            $userRef->email = $user->email;
            $userRef->mobile = $user->mobile;
            $userRef->date_of_birth = $user->date_of_birth;
            $userRef->save();

            return ['success' => 0, 'message' => 'Role Permission successfully added!'];

        }catch (Exception $e){
            return ['success' => 0, 'message' => $e->getMessage()];
        }
    }
}