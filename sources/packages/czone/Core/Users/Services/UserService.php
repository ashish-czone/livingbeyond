<?php

namespace Czone\Core\Users\Services;

use Czone\Core\Api\Search\Criteria;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Models\VerificationCode;
use Illuminate\Database\Eloquent\Collection;

class UserService{

    const MEDIA_COLLECTION_IMAGE = 1;
    const MEDIA_COLLECTION_PROFILE = 2;
    const MEDIA_COLLECTION_ATTACHMENT = 3;

    const UPLOADED_TYPE = 'users';

    public function getList(Criteria $criteria = null): \Eloquent{
        $query = User::select('users.*');

        if($criteria){
            $filters = $criteria->getFilters();
            foreach ($filters as $filter){
                $query::where($filter->getField(), $filter->getValue(), $filter->getConditionType());
            }
            $sortOrders = $criteria->getSortOrders();
            foreach ($sortOrders as $sortOrder){
                $query::orderBy($sortOrder->getField(), $sortOrder->getDirection());
            }
        }


        return $query;
    }

    public function getUsers(Criteria $criteria = null):Collection{

        $query = User::select('users.*');

        $filters = $criteria->getFilters();
        foreach ($filters as $filter){
            $query::where($filter->getField(), $filter->getValue(), $filter->getConditionType());
        }
        if(isset($criteria['email'])){
            $query::where('users.email', 'like', '%'.$criteria['email'].'%');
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

        $result = $query->get();

        return $result;
    }

    protected function getBaseQuery(){

        return User::select('users.*');
    }

    public function getUserById($userId){

        return User::select('users.*', 'media.id as media_id', 'media.file_path as profile_pic', 'media.thumbnails')
            ->leftJoin('media', function($join){
                $join->on('media.uploadable_id', '=', 'users.id');
                $join->on('media.uploadable_type', '=', \DB::raw("'".addslashes(User::class)."'"));
            })
            ->where('users.id', $userId)
            ->first();
    }

    public function getUserByEmail($email){

        $query = $this->getBaseQuery();

        return $query
            ->where('email', $email)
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

    public function addUser(array $user){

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

        if(isset($user['user_role'])){

            UserRole::where('user_id', $user['id'])->delete();
            UserRole::create(['role_id' => $user['user_role'], 'user_id' => $user['id']]);
        }
    }

    public function createVerificationCode(array $code){

        $query = $this->getVerificationCodeBaseQuery($code);

        $codeRef = $query
            ->first()
        ;

        if(!$codeRef){
            //$this->deleteVerificationCode($code);

            $code['code'] = $this->getVerificationCode($code);
            $codeRef = VerificationCode::create($code);
        }
        return $codeRef;
    }

    public function verifyCode(array $code){

        $query = $this->getVerificationCodeBaseQuery($code);

        $codeRef = $query
            ->where('code', $code['code'])
            ->first()
        ;

        return $codeRef;
    }

    protected function getVerificationCodeBaseQuery($code){

        $query = VerificationCode::select('id', 'user_id', 'code', 'email', 'mobile');
        if(isset($code['mobile'])){
            $query->where('mobile', '=', $code['mobile']);
        }elseif(isset($code['email'])){
            $query->where('email', '=', $code['email']);
        }

        if(isset($code['user_id'])){
            $query->where('user_id', '=', $code['user_id']);
        }

        $query
            ->where('purpose', $code['purpose'])
            //->where('created_at', '>=', date('Y-m-d H:i:s', (time() - 30*60)))
            ;

        return $query;
    }

    public function getVerificationCode($code){

        if(isset($code['mobile'])){
            $digits = 4;
            return rand(pow(10, $digits - 1) - 1, pow(10, $digits) - 1);
        }elseif(isset($code['email'])){
            return md5(microtime(date('Y-m-d H:i:s')) . $code['email']);
        }

    }

    protected function deleteVerificationCode($code){

        if(isset($code['mobile'])){
            $codeRef =  VerificationCode::where('mobile', '=', $code['mobile']);
        }elseif(isset($code['email'])){
            $codeRef = VerificationCode::where('email', '=', $code['email']);
        }
        $codeRef
            ->where('purpose', $code['purpose'])
            ->delete();
    }


}