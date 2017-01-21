<?php

namespace Czone\Users\Services;

use Czone\Authorization\Models\UserRole;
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

        $query = User::select('users.id', 'users.name', 'users.email', 'authorization_role.title as role_title', 'authorization_role.role_id', 'authorization_user_role.user_role_id')
            ->join('authorization_user_role', 'users.id', '=', 'authorization_user_role.user_id')
            ->join('authorization_role', 'authorization_role.role_id', '=', 'authorization_user_role.role_id')
            ;

        $result = $query->get()
            ;

        return $result;

    }

    public function getCustomers(array $criteria){

        $query = User::select('users.id', 'users.name', 'users.email')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('authorization_user_role')
                    ->whereRaw('authorization_user_role.user_id = users.id');
            })
            ;

        $result = $query->get()
        ;

        return $result;
    }

    public function getUserById(int $userId){

        return User::find($userId);
    }

    public function getUserRole(int $userId){

        $query = User::select('authorization_role.title', 'authorization_role.role_id')
            ->join('authorization_user_role', 'users.id', '=', 'authorization_user_role.user_id')
            ->join('authorization_role', 'authorization_role.role_id', '=', 'authorization_user_role.role_id')
            ->where('users.id', $userId)
        ;

        return $query->first();
    }

    public function canDeleteUser($userId, $toBeDeletedUserId){

        return $this->_authorizationService->hasPermission($userId, 'users.can_delete_user');
    }

    public function deleteUser($userId){

        $user = User::findOrFail($userId);
        $user->delete();
    }

    public function canEditUser($userId, $toBeDeletedUserId){

        return $this->_authorizationService->hasPermission($userId, 'users.can_edit_user');
    }

    public function editUser($id, $user){

        $userObj = User::findOrFail($id);
        $userObj->update($user);
        $this->updateUserRole($user);
        return $userObj;
    }

    public function addUser($user){

        $userRef = User::create($user);
        $this->updateUserRole($user);
        return $userRef;
    }

    protected function updateUserRole($user){

        UserRole::where('user_id', $user['id'])->delete();

        if(isset($user['user_role'])){

            UserRole::create(['role_id' => $user['user_role'], 'user_id' => $user['id']]);
        }
    }
}