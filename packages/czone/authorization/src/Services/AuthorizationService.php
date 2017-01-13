<?php

namespace Czone\Authorization\Services;

use DB;

class AuthorizationService
{

    public function hasPermission($userId, $permission){

        $query =  DB::table('authorization_user_role')
            ->select('user_role_id')
            ->join('authorization_role_permission', 'authorization_role_permission.role_id', '=', 'authorization_user_role.role_id')
            ->join('authorization_permission', 'authorization_permission.permission_id', '=', 'authorization_role_permission.permission_id')
            ->where('authorization_user_role.user_id', $userId)
            ->where('authorization_permission.alias', $permission)
            ;
            dd($query->toSql());
        $result = $query->first();

        return $result;
    }
}