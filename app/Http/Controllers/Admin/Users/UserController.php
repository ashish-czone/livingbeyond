<?php

namespace App\Http\Controllers\Admin\Users\Admin;

use App\Http\Controllers\AdminController;
use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Requests\UserRequest;
use Czone\Core\Users\Services\UserService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Validator;
use Response;
use DB;
use Session;
use Redirect;


class UserController extends AdminController
{
    protected $_userService;
    protected $_authorizationService;

    public function __construct(UserService $userService, AuthorizationService $authorizationService)
    {
        parent::__construct();
        $this->_userService = $userService;
        $this->_authorizationService = $authorizationService;
    }

    public function index($type = null)
    {
        if($type){
            $users = $this->_userService->getCustomers();
            $roles = $this->_authorizationService->getCustomerRoles();
        }else{
            $users = $this->_userService->getUsers();
            $roles = $this->_authorizationService->getAdminRoles();
        }

        return view('users.admin.list', compact('users', 'type', 'roles'));
    }

    public function edit(User $user){

        $userId = $user->id;
        $user = $this->_userService->getUserById($userId);
        $userRole = $this->_userService->getUserRole($userId);
        return response()->json(['user' => $user, 'userRole' => $userRole]);
    }

    public function store(UserRequest $userRequest){

        $request = Request::all();
        $response = $this->_userService->addUser($request);

        return response()->json($response);
    }

    public function update(User $user, UserRequest $userRequest){

        $userId = $user->id;
        $request = Request::all();
        $user = $this->_userService->updateUser($userId, $request);
        $response = ['success' => 1, 'user' => $user];

        return response()->json($response);
    }

    public function destroy(User $user)
    {
        $userId = $user->id;
        $this->_userService->deleteUser($userId);
        return response()->json(['success' => 1]);
    }

    public function searchUsers(){

        $request = Request::all();
        if($request['type'] == 'customer'){
            $users = $this->_userService->getCustomers($request);
            $roles = $this->_authorizationService->getCustomerRoles();
        }else{
            $users = $this->_userService->getUsers($request);
            $roles = $this->_authorizationService->getAdminRoles();
        }
        $response = ['success' => 1, 'users' => $users, 'roles' => $roles];
        return response()->json($response);
    }
}