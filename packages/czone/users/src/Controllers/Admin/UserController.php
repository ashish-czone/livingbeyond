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
        $userId = \Auth::id();
        if($this->_userService->canViewTickets($userId)){
            if($type){
                $users = $this->_userService->getCustomers([]);
                $roles = $this->_authorizationService->getCustomerRoles([]);
            }else{
                $users = $this->_userService->getUsers([]);
                $roles = $this->_authorizationService->getAdminRoles([]);
            }

            return view('users::admin.list', compact('users', 'type', 'roles'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function edit($id){

        $userId = \Auth::id();

        if($this->_userService->canEditUser($userId, $id)){
            $user = $this->_userService->getUserById($id);
            $userRole = $this->_userService->getUserRole($id);
            return response()->json(['user' => $user, 'userRole' => $userRole]);
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function store($id = null){

        $userId = \Auth::id();
        $request = Request::all();

        if($id){
            $validator = Validator::make($request, ['name'  => 'required'], User::$validationMessages);

            if ($validator->passes()) {
                if($this->_userService->canEditUser($userId, $id)){
                    $user = $this->_userService->editUser($id, $request);
                    $response = ['success' => 1, 'user' => $user];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }
            }else{
                $response = ['success' => 0, 'message' => $validator];
            }
        }else{
            $validator = Validator::make($request, UserRole::$validationRules, UserRole::$validationMessages);

            if ($validator->passes()) {
                if($this->_userService->canAddUser($userId, $id)){
                    $response = $this->_userService->addUser($request);
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }

            }else{
                $response = ['success' => 0, 'message' => $validator];
            }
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