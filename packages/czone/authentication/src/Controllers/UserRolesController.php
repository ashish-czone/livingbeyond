<?php

namespace Czone\Authentication\Controllers;

use App\Http\Controllers\Controller;
use Czone\Authentication\Models\Role;
use Czone\Authentication\Models\UserRoles;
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
        $user_roles =  DB::table('user_roles')
            ->select('users.name',  'roles.title AS role_title', 'user_roles.id AS user_role_id')
            ->leftJoin('roles', 'roles.id', '=', 'user_roles.role_id')
            ->leftJoin('users', 'users.id', '=', 'user_roles.user_id')
            ->get();
        $roles = Role::all();
        $users = User::all();

        return view('authentication::user_roles.index', compact('user_roles', 'roles', 'users'));
    }

    public function store()
    {
        $request = Request::all();

            $request['created_at'] = date('Y-m-d H:i:s');

       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, UserRoles::$validationRules, UserRoles::$validationMessages);


        if ($validator->passes()) {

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