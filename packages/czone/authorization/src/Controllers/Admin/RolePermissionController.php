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
        $role_permisson_query = DB::table('authorization_role_permission AS ARP')
            ->select('ARP.permission_id')
            ->where('role_id', '=',$role_id)
            ->get();
        $role_permisson_data = $role_permisson_query->pluck('permission_id');

        $roles = Role::all();
        $groups = PermissionGroup::all();

        $permission_qry = DB::table('authorization_permission')
            ->select('authorization_permission.permission_id', 'authorization_permission.title AS permission','PG.group_id', 'PG.title AS group')
            ->leftJoin('authorization_permission_group AS PG', 'PG.group_id', '=', 'authorization_permission.group_id')
            ->get();
        $permissions = $permission_qry->groupBy('group_id');

       // dd($role_permisson_data);

        return view('authorization::role_permissions.lists', compact('role_permissions', 'roles', 'permissions', 'groups', 'role_permisson_data'));
    }

    public function create()
    {
        //dd(Menu::addItems());

        $roles = Role::all();
        $groups = PermissionGroup::all();

        $permission_qry = DB::table('authorization_permission')
            ->select('authorization_permission.permission_id', 'authorization_permission.title AS permission','PG.group_id', 'PG.title AS group')
            ->leftJoin('authorization_permission_group AS PG', 'PG.group_id', '=', 'authorization_permission.group_id')
            ->get();
        $permissions = $permission_qry->groupBy('group_id');

        // dd($permission_qry->groupBy('group_id'));

        return view('authorization::role_permissions.index', compact('role_permissions', 'roles', 'permissions', 'groups'));
    }

    public function store()
    {
        $request = Request::all();
        $results = [];
        $request['created_at'] = date('Y-m-d H:i:s');

       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, RolePermissionRef::$validationRules, RolePermissionRef::$validationMessages);


        if ($validator->passes()) {

            $role_id = $request['role_id'];

            if(@$role_id)
            {
                RolePermissionRef::where('role_id', '=', $role_id)->delete();
            }

            foreach ($request['permission_id'] as $permission_id)
            {
                $rolePermissionObj = new RolePermissionRef();
                $rolePermissionObj->role_id = $role_id;
                $rolePermissionObj->permission_id = $permission_id;
                $success = $rolePermissionObj->save();
            }

            if($success)
            {
                $results = ['status' => 'success', 'details' => 'Role Permission successfully added!'];

            }
        }
        else
        {
            $results = ['status' => 'error', 'details' => $validator->errors()];
        }

        return Response::json($results);
    }

    public function destroy($id)
    {
        if(@$id)
        {
            $rolePermission = RolePermissionRef::findOrFail($id);
            $success = $rolePermission->delete();

            if($success)
            {

                return redirect()->back();
            }

        }

    }

    public static function slugifyString($text)
    {
        // replace " ' " by space

        $text = str_replace("'", '', $text);

        // replace non letter or digits by _
        $text = preg_replace('~[^\\pL\d]+~u', '_', $text);

        // trim
        $text = trim($text, '-');

        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // lowercase
        $text = strtolower($text);

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }



}