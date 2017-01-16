<?php

namespace Czone\Authorization\Services;

use Czone\Authorization\Models\PermissionGroup;
use Czone\Authorization\Models\Role;
use Czone\Authorization\Models\RolePermissionRef;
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
//dd($result);
        return $result;
    }

    public function canAddRole($userId){

        return $this->hasPermission($userId, 'roles.can_add_role');
    }

    public function canViewRole($userId){

        return $this->hasPermission($userId, 'roles.can_view_role');
    }

    public function canEditRole($userId){

        return $this->hasPermission($userId, 'roles.can_edit_role');
    }

    public function canDeleteRole($userId, $roleId){

        return $this->hasPermission($userId, 'roles.can_delete_role');
    }

    public function getRoles(array $criteria){

        $query = Role::select('authorization_role.role_id', 'authorization_role.title')
            ;

        return $query->get();
    }

    public function getRoleById($roleId){

        return Role::find($roleId);
    }

    public function getRolePermissions($id){

        $query = DB::table('authorization_role_permission')
            ->select('permission_id')
            ->where('role_id', '=',$id)
            ;

        $result = $query->get()->keyBy('permission_id');
        return $result;
    }

    public function getPermissions(array $criteria){

        $query = DB::table('authorization_permission')
            ->select('authorization_permission.permission_id', 'authorization_permission.title as permission','pg.group_id', 'pg.title as group')
            ->leftJoin('authorization_permission_group as pg', 'pg.group_id', '=', 'authorization_permission.group_id')
            ;
        $permissions = $query->get()->groupBy('group_id');

        return $permissions;
    }

    public function getGroups(){

        return PermissionGroup::all();
    }

    public function addRole($role){

        try{
            $roleRef = new Role();
            $roleRef->title= $role['title'];
            $roleRef->alias= $role['alias'];
            $roleRef->save();

            $roleId = $roleRef->role_id;
            $rolePermission = $role['rolePermission'];
            $response = $this->editRolePermission($roleId, $rolePermission);
            if($response['success']){
                $response = ['success' => 1, 'role' => $roleRef];
            }

        }catch (Exception $e){
            $response = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $response;
    }

    public function editRole($roleId, $role){

        try{
            $roleRef = Role::findOrFail($roleId);
            DB::table('authorization_role')
                ->where('role_id', $roleId)
                ->update(['title' => $role['title'], 'alias' => $role['alias']]);

            $rolePermission = $role['rolePermission'];
            $response = $this->editRolePermission($roleId, $rolePermission);
            if($response['success']){
                $response = ['success' => 1, 'role' => $role];
            }

        }catch (Exception $e){
            $response = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $response;
    }

    public function editRolePermission($roleId, $rolePermissions){

        try{
            RolePermissionRef::where('role_id', '=', $roleId)->delete();
            foreach ($rolePermissions as $permissionId)
            {
                $rolePermissionObj = new RolePermissionRef();
                $rolePermissionObj->role_id = $roleId;
                $rolePermissionObj->permission_id = $permissionId;
                $rolePermissionObj->save();
            }
            $response = ['success' => 1];

        }catch (Exception $e){
            $response = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $response;
    }

    public function deleteRole($roleId){

        $role = Role::findOrFail($roleId);
        try{
            $role->delete();
            $response = ['success' => 1];
        }catch (Exception $e){
            $response = ['success' => 0, 'message' => $e->getMessage()];
        }
        return $response;
    }

}