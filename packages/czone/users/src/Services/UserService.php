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

        return User::select('users.id', 'users.name', 'users.email', 'users.mobile', 'users.date_of_birth')
            ->where('users.id', $userId)
            ->first()
            ;
    }

    public function getUserRole(int $userId){

        $query = User::select('authorization_role.title', 'authorization_role.role_id')
            ->join('authorization_user_role', 'users.id', '=', 'authorization_user_role.user_id')
            ->join('authorization_role', 'authorization_role.role_id', '=', 'authorization_user_role.role_id')
        ;

        return $query->first();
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

    public function editUser($id, $user){

        try{
            User::where('id', $id)
                ->update(['name' => $user['name'], 'email' => $user['email'], 'mobile' => $user['mobile'], 'date_of_birth' => $user['date_of_birth']]);

            $this->updateUserRole($user);

            $user = $this->getUserById($id);
            return ['success' => 1, 'message' => 'User successfully updated!', 'user' => $user];

        }catch (Exception $e){
            return ['success' => 0, 'message' => $e->getMessage()];
        }
    }

    public function addUser($user){

        try{
            User::create($user);
            $this->updateUserRole($user);

            $result = ['success' => 1, 'user' => $user];
        }catch (Exception $e){
            $result = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $result;
    }

    protected function updateUserRole($user){

        UserRole::where('user_id', $user['id'])->delete();

        if(isset($user['user_role'])){

            UserRole::create(['role_id' => $user['user_role'], 'user_id' => $user['id']]);
        }
    }
}