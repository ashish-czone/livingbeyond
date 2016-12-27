<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\Role;
use Czone\Authorization\Models\RolePermissionRef;
use Request;
use Validator;
use Response;
use DB;
use Session;

class RolePermissionController extends Controller
{

    public function rolePermissionList()
    {
        $role_permissions =  DB::table('authorization_role_permission AS ARP')
            ->select('ARP.role_permission_id', 'authorization_permission.permission_id', 'authorization_permission.title AS permission_title','PG.title AS permission_g_title', 'authorization_role.title AS role_title')
            ->leftJoin('authorization_role', 'authorization_role.role_id', '=', 'ARP.role_id')
            ->leftJoin('authorization_permission', 'authorization_permission.permission_id', '=', 'ARP.permission_id')
            ->leftJoin('authorization_permission_group AS PG', 'PG.group_id', '=', 'authorization_permission.group_id')
            ->get();
        $roles = Role::all();
        $permissions = DB::table('authorization_permission')
            ->select('authorization_permission.permission_id', 'authorization_permission.title AS permission_title','PG.title AS permission_g_title')
            ->leftJoin('authorization_permission_group AS PG', 'PG.group_id', '=', 'authorization_permission.group_id')
            ->get();
        return view('authorization::role_permissions.index', compact('role_permissions', 'roles', 'permissions'));
    }

    public function store()
    {
        $request = Request::all();

            $request['created_at'] = date('Y-m-d H:i:s');

       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, RolePermissionRef::$validationRules, RolePermissionRef::$validationMessages);


        if ($validator->passes()) {

            $success = RolePermissionRef::create($request);
            if($success)
            {

                Session::flash('flash_message', 'Role Permission successfully added!');
                return redirect()->back();

            }
        }
        else
        {
            return redirect()->back()->withErrors($validator);
        }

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