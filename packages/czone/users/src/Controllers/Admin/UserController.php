<?php

namespace Czone\Users\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\UserRole;
use Czone\Users\Models\User;
use Czone\Users\Services\UserService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Validator;
use Response;
use DB;
use Session;
use Redirect;


class UserController extends Controller
{
    protected $_userService;

    public function __construct(UserService $userService)
    {
        $this->_userService = $userService;
    }

    public function index()
    {
        $userId = \Auth::id();
        if($this->_userService->canViewTickets($userId)){
            $users = $this->_userService->getUsers([]);
            return view('users::admin.list', compact('users'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function edit($id){

        $userId = \Auth::id();

        if($this->_userService->canEditUser($userId, $id)){
            $user = $this->_userService->getUserById($id);
            //return view('users::admin.create', compact('user'));
            return response()->json(['user' => $user]);
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function store($id = null)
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
                UserRole::create($request);
                Session::flash('flash_message', 'Role Permission successfully added!');
                return redirect()->back();

            }catch (Exception $e){
                return redirect()->back()->withErrors($e->getMessage());
            }
        }
        else
        {
            return redirect()->back()->withErrors($validator);
        }
    }

    public function update($id){

        $userId = \Auth::id();
        $request = Request::all();

        if($this->_userService->canEditUser($userId, $id)){

            $validator = Validator::make($request, User::$validationRules, User::$validationMessages);

            if ($validator->passes()) {
                $response = $this->_userService->updateUser($request, $id);
            }else{
                $response = ['success' => 0, 'message' => $validator];
            }
        }else{
            $response = ['success' => 0, 'message' => 'You are not authorized.'];
        }
        return response()->json($response);

    }

    public function destroy($id)
    {
        $userId = \Auth::id();
        if($this->_userService->canDeleteUser($userId, $id)){
            $response = $this->_userService->deleteUser($id);
        }else{
            $response = ['success' => 0, 'message' => 'You are not authorized.'];
        }
        return response()->json($response);
    }
}