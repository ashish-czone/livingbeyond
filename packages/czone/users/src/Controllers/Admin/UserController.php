<?php

namespace Czone\Users\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Services\AuthorizationService;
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
    protected $_authorizationService;

    public function __construct(UserService $userService, AuthorizationService $authorizationService)
    {
        $this->_userService = $userService;
        $this->_authorizationService = $authorizationService;
    }

    public function index($type = null)
    {
        if($type){
            $users = $this->_userService->getCustomers([]);
            $roles = $this->_authorizationService->getCustomerRoles([]);
        }else{
            $users = $this->_userService->getUsers([]);
            $roles = $this->_authorizationService->getAdminRoles([]);
        }

        return view('users::admin.list', compact('users', 'type', 'roles'));
    }

    public function edit($id){

        $user = $this->_userService->getUserById($id);
        $userRole = $this->_userService->getUserRole($id);
        return response()->json(['user' => $user, 'userRole' => $userRole]);
    }

    public function store($id = null){

        $userId = \Auth::id();
        $request = Request::all();

        if($id){
            $validator = Validator::make($request, ['name'  => 'required'], User::$validationMessages);

            if ($validator->passes()) {
                $user = $this->_userService->editUser($id, $request);
                $response = ['success' => 1, 'user' => $user];
            }else{
                $response = ['success' => 0, 'message' => $validator];
            }
        }else{
            $validator = Validator::make($request, UserRole::$validationRules, UserRole::$validationMessages);

            if ($validator->passes()) {
                $response = $this->_userService->addUser($request);

            }else{
                $response = ['success' => 0, 'message' => $validator];
            }
        }

        return response()->json($response);
    }

    public function destroy($id)
    {
        $this->_userService->deleteUser($id);
        return response()->json(['success' => 1]);
    }
}