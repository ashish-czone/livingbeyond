<?php

namespace Czone\Users\Services;

use Czone\Authorization\Models\UserRole;
use Czone\Authorization\Services\AuthorizationService;
use Czone\Users\Models\Otp;
use Czone\Users\Models\User;

class UserService{

    const MEDIA_COLLECTION_IMAGE = 1;
    const MEDIA_COLLECTION_PROFILE = 2;
    const MEDIA_COLLECTION_ATTACHMENT = 3;

    const UPLOADED_TYPE = 'users';

    public function getUsers(array $criteria = []){

        $query = $this->getBaseQuery();
        $query->where('users.admin', 1);

        if(isset($criteria['email'])){
            $query->where('users.email', 'like', '%'.$criteria['email'].'%');
        }

        if(isset($criteria['name'])){
            $query->where('users.name', 'like', '%'.$criteria['name'].'%');
        }

        $result = $query->get();

        return $result;

    }

    public function getCustomers(array $criteria = []){

        $query = $this->getBaseQuery();
        $query->where('users.admin', 0);

        if(isset($criteria['email'])){
            $query->where('users.email', 'like', '%'.$criteria['email'].'%');
        }

        if(isset($criteria['name'])){
            $query->where('users.name', 'like', '%'.$criteria['name'].'%');
        }

        $result = $query->get()
        ;

        return $result;
    }

    protected function getBaseQuery(){

        return User::select('users.*');
    }

    public function getUserById(int $userId){

        return User::select('users.*', 'media.file_path as file', 'media.thumbnails')
            ->leftJoin('media', 'media.uploadable_id', '=', 'users.id')
            ->where('users.id', $userId)
            ->first()
            ;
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

    public function updateUser($id, $user){

        $userObj = $this->updateProfile($id, $user);
        $this->updateUserRole($user);
        return $userObj;
    }

    public function updateProfile($id, $user){

        $userObj = User::findOrFail($id);
        $userObj->update($user);
        return $userObj;
    }

    public function addUser($user){

        $userRef = User::create($user);
        $this->updateUserRole($user);
        return $userRef;
    }

    public function adminLogin(array $user){

        $email = $user['email'];
        $adminUser = User::select('users.email')
            ->join('authorization_user_role', 'users.id', '=', 'authorization_user_role.user_id')
            ->join('authorization_role', 'authorization_role.role_id', '=', 'authorization_user_role.role_id')
            ->where('authorization_role.alias', '=', 'admin')
            ->where('users.email', '=', $email)
            ->first();
        if($adminUser)
        {
            $userObj = new User();
            if ($userObj->login($user)) {
                $redirect_url = route('dashboard');
                $results = ['success' => 1, 'redirect_url' => $redirect_url];
            }else{
                $results = ['success' => 0, 'details' => ["Invalid 'Password'."]];
            }
        }else{
            $results = ['success' => 0, 'details' => ["Invalid 'Email'."]];
        }
        return $results;
    }

    protected function updateUserRole($user){

        UserRole::where('user_id', $user['id'])->delete();

        if(isset($user['user_role'])){

            UserRole::create(['role_id' => $user['user_role'], 'user_id' => $user['id']]);
        }
    }

    public function createOtp(array $otp){

        $query = $this->getOtpBaseQuery($otp);

        $otpRef = $query
            ->first()
        ;

        if(!$otpRef){
            $this->deleteOtp($otp);

            $otpCode = $this->getOtp(4);
            $otp['code'] = $otpCode;
            $otpRef = Otp::create($otp);
        }

        return $otpRef;

    }

    public function verifyOtp($otp){

        $query = $this->getOtpBaseQuery($otp);

        $otpRef = $query
            ->where('code', $otp['code'])
            ->first()
        ;

        return $otpRef;
    }

    protected function getOtpBaseQuery($otp){

        $query = Otp::select('id', 'code');
        if(isset($otp['mobile'])){
            $query->where('mobile', '=', $otp['mobile']);
        }elseif(isset($otp['email'])){
            $query->where('email', '=', $otp['email']);
        }

        $query->where('created_at', '>=', date('Y-m-d H:i:s', (time() - 20*60)));

        return $query;
    }

    protected function getOtp($digits){

        return rand(pow(10, $digits - 1) - 1, pow(10, $digits) - 1);
    }

    protected function deleteOtp($otp){

        if(isset($otp['mobile'])){
           $otpRef =  Otp::where('mobile', '=', $otp['mobile']);
        }elseif(isset($otp['email'])){
            $otpRef = Otp::where('email', '=', $otp['email']);
        }
        $otpRef->delete();
    }
}