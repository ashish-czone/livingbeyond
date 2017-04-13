<?php

namespace Czone\Core\Authorization\Services;

use Czone\Core\Authorization\Models\Permission;
use Czone\Core\Authorization\Models\PermissionGroup;
use Czone\Core\Authorization\Models\Role;
use Czone\Core\Authorization\Models\RolePermissionRef;
use Czone\Core\Authorization\Models\UserRole;

class AuthorizationService
{

    public function hasPermission($userId, $permission){

        $query =  UserRole::select('user_role_id')
            ->join('authorization_role_permission', 'authorization_role_permission.role_id', '=', 'authorization_user_role.role_id')
            ->join('authorization_permission', 'authorization_permission.permission_id', '=', 'authorization_role_permission.permission_id')
            ->where('authorization_user_role.user_id', $userId)
            ->where('authorization_permission.alias', $permission)
            ;
        $result = $query->first();
        //dd($query->toSql(),' : ', $query->getBindings());
        return $result;
    }

    public function assignRoleToUser(int $user_id, string $role_alias)
    {
        $role    =   Role::select('role_id')
                        ->where('alias', $role_alias)
                        ->firstOrFail();

        $assign =   UserRole::where('user_id', $user_id)->where('role_id', $role->role_id)->first() ? UserRole::where('user_id', $user_id)->where('role_id', $role->role_id)->orderBy('created_at', 'desc')->first() :  new UserRole();

        $assign->role_id    =   $role->role_id;
        $assign->user_id    =   $user_id;
        $assign->save();

        return $assign;
    }

    public function getRoles(array $criteria = []){

        return Role::all();

    }

    public function getRoleById($roleId){

        return Role::find($roleId);
    }

    public function getCustomerRoles(){

        $query = $this->getBaseQuery();

        return $query
            ->where('authorization_role.admin', 0)
            ->get()
            ;
    }

    public function getAdminRoles(){

        $query = $this->getBaseQuery();

        return $query
            ->where('authorization_role.admin', 1)
            ->get()
            ;
    }

    protected function getBaseQuery(){

        return Role::select('authorization_role.*');
    }

    public function getRolePermissions($id){

        $query = RolePermissionRef::select('permission_id')
            ->where('role_id', '=',$id)
            ;

        $result = $query->get()->keyBy('permission_id');
        return $result;
    }

    public function getPermissions(array $criteria = []){

        $query = Permission::select('authorization_permission.permission_id', 'authorization_permission.title as permission','pg.group_id', 'pg.title as group')
            ->leftJoin('authorization_permission_group as pg', 'pg.group_id', '=', 'authorization_permission.group_id')
            ;
        $permissions = $query->get()->groupBy('group_id');

        return $permissions;
    }

    public function getGroups(){

        return PermissionGroup::all();
    }

    public function addRole($role){

        $roleRef = Role::create($role);
        $roleId = $roleRef->role_id;
        $rolePermission = $role['rolePermission'];
        $this->editRolePermission($roleId, $rolePermission);
        return $roleRef;
    }

    public function editRole($roleId, $role){

        $roleRef = Role::findOrFail($roleId);
        $roleRef->update($role);
        $rolePermission = $role['rolePermission'];
        $this->editRolePermission($roleId, $rolePermission);
        return $roleRef;
    }

    public function editRolePermission($roleId, $rolePermissions){

        RolePermissionRef::where('role_id', '=', $roleId)->delete();
        foreach ($rolePermissions as $permissionId)
        {
            $rolePermissionObj = new RolePermissionRef();
            $rolePermissionObj->role_id = $roleId;
            $rolePermissionObj->permission_id = $permissionId;
            $rolePermissionObj->save();
        }
    }

    public function deleteRole($roleId){

        $role = Role::findOrFail($roleId);
        $role->delete();
    }

}