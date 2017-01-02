<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\Role;
use Czone\Authorization\Models\UserRoles;
use Czone\Users\Models\User;
use Request;
use Validator;
use Response;
use DB;
use Session;

class UserRolesController extends Controller
{

    public function UserRolesList()
    {
        $user_roles =  DB::table('authorization_user_role')
            ->select('users.name', 'users.email', 'authorization_role.title AS role_title', 'authorization_user_role.user_role_id')
            ->leftJoin('authorization_role', 'authorization_role.role_id', '=', 'authorization_user_role.role_id')
            ->leftJoin('users', 'users.id', '=', 'authorization_user_role.user_id')
            ->get();
        $roles = Role::all();
        $users = User::all();

        return view('authorization::user_roles.index', compact('user_roles', 'roles', 'users'));
    }

    public function store()
    {
        $request = Request::all();

            $request['created_at'] = date('Y-m-d H:i:s');

       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, UserRoles::$validationRules, UserRoles::$validationMessages);


        if ($validator->passes()) {

            $user_role =  DB::table('authorization_user_role AS AUR')
                ->where ('AUR.role_id', '=', $request['role_id'])
                ->where ('AUR.user_id', '=', $request['user_id'])
                ->count();
            if($user_role)
            {
                return redirect()->back()->withErrors('Role Permission successfully added!');
            }

            $success = UserRoles::create($request);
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
            $rolePermission = UserRoles::findOrFail($id);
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