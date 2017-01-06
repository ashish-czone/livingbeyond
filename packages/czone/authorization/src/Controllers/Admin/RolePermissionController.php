<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\PermissionGroup;
use Czone\Authorization\Models\Role;
use Czone\Authorization\Models\RolePermissionRef;
use Request;
use Validator;
use Response;
use DB;
use Session;
use Menu;

class RolePermissionController extends Controller
{

    public function rolePermissionList()
    {

        $role_id = Request::get('role_id');
        $role_permisson_query = DB::table('authorization_role_permission as arp')
            ->select('arp.permission_id')
            ->where('role_id', '=',$role_id)
            ->get();
        $role_permisson_data = $role_permisson_query->pluck('permission_id');

        $roles = Role::all();
        $groups = PermissionGroup::all();

        $permission_qry = DB::table('authorization_permission')
            ->select('authorization_permission.permission_id', 'authorization_permission.title as permission','pg.group_id', 'pg.title as group')
            ->leftJoin('authorization_permission_group as pg', 'pg.group_id', '=', 'authorization_permission.group_id')
            ->get();
        $permissions = $permission_qry->groupBy('group_id');

        return view('authorization::role_permissions.lists', compact('role_permissions', 'roles', 'permissions', 'groups', 'role_permisson_data'));
    }

    public function create()
    {

        $roles = Role::all();
        $groups = PermissionGroup::all();

        $permission_qry = DB::table('authorization_permission')
            ->select('authorization_permission.permission_id', 'authorization_permission.title as permission','pg.group_id', 'pg.title as group')
            ->leftJoin('authorization_permission_group as pg', 'pg.group_id', '=', 'authorization_permission.group_id')
            ->get();
        $permissions = $permission_qry->groupBy('group_id');

        // dd($permission_qry->groupBy('group_id'));

        return view('authorization::role_permissions.index', compact('role_permissions', 'roles', 'permissions', 'groups'));
    }

    public function store()
    {
        $request = Request::all();

        $validator = Validator::make($request, RolePermissionRef::$validationRules, RolePermissionRef::$validationMessages);

        if ($validator->passes()) {

            $role_id = $request['role_id'];
            try{
                if($role_id)
                {
                    RolePermissionRef::where('role_id', '=', $role_id)->delete();
                }

                foreach ($request['permission_id'] as $permission_id)
                {
                    $rolePermissionObj = new RolePermissionRef();
                    $rolePermissionObj->role_id = $role_id;
                    $rolePermissionObj->permission_id = $permission_id;
                    $rolePermissionObj->save();
                }

                $response = ['status' => 'success', 'message' => 'Role Permission successfully added!'];

            }catch (Exception $e){
                $response = ['status' => 'failure', 'message' => $e->getMessage()];
            }
        }
        else
        {
            $response = ['status' => 'failure', 'message' => $validator->errors()];
        }

        return Response::json($response);
    }

    public function destroy($id)
    {

        $rolePermission = RolePermissionRef::findOrFail($id);

        try{
            $rolePermission->delete();
            $redirect_url = route('rolePermission.list');
            $response = ['status' => 'success', 'redirect_url' => $redirect_url];

        }catch (Exception $e){
            $response = ['status' => 'failure', 'message' => $e->getMessage()];
        }

        return Response::json($response);

    }

}