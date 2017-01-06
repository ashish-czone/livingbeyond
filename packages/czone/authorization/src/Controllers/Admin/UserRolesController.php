<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\Role;
use Czone\Authorization\Models\UserRole;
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
            ->select('users.name', 'users.email', 'authorization_role.title as role_title', 'authorization_user_role.user_role_id')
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
        $validator = Validator::make($request, UserRole::$validationRules, UserRole::$validationMessages);


        if ($validator->passes()) {

            try{
                $user_role =  DB::table('authorization_user_role as aur')
                    ->where ('aur.role_id', '=', $request['role_id'])
                    ->where ('aur.user_id', '=', $request['user_id'])
                    ->count();
                if($user_role)
                {
                    return redirect()->back()->withErrors('Role Permission successfully added!');
                }

                $success = UserRole::create($request);
                if($success)
                {

                    Session::flash('flash_message', 'Role Permission successfully added!');
                    return redirect()->back();

                }
            }catch (Exception $e){
                $response = ['status' => 'failure', 'message' => $e->getMessage()];
            }

        }
        else
        {
            return redirect()->back()->withErrors($validator);
        }

    }

    public function destroy($id)
    {

        $rolePermission = UserRole::findOrFail($id);

        try{
            $rolePermission->delete();
            $redirect_url = route('userRoles.list');
            $response = ['status' => 'success', 'redirect_url' => $redirect_url];

        }catch (Exception $e){
            $response = ['status' => 'failure', 'message' => $e->getMessage()];
        }

        return Response::json($response);

    }


}