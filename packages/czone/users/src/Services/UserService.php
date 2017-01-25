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

    public function getUsers(array $criteria){

        $query = $this->getBaseQuery();
        $query->where('users.admin', 1);

        $result = $query->get();

        return $result;

    }

    public function getCustomers(array $criteria){

        $query = $this->getBaseQuery();
        $query->where('users.admin', 0);

        $result = $query->get()
        ;

        return $result;
    }

    protected function getBaseQuery(){

        return User::select('users.*');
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

    public function deleteUser($userId){

        $user = User::findOrFail($userId);
        $user->delete();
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

    public function adminLogin(){

    }

    protected function updateUserRole($user){

        UserRole::where('user_id', $user['id'])->delete();

        if(isset($user['user_role'])){

            UserRole::create(['role_id' => $user['user_role'], 'user_id' => $user['id']]);
        }
    }
}