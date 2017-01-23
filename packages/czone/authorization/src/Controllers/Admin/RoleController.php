<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Services\AuthorizationService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Validator;
use Response;
use DB;
use Czone\Authorization\Models\Role;

class RoleController extends Controller
{

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function roleList()
    {
        $userId = \Auth::id();

        if($this->_authorizationService->canViewRole($userId)){
            $roles = $this->_authorizationService->getRoles([]);
            return view('authorization::roles.index', compact('roles'));

        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function create()
    {
        $userId = \Auth::id();

        if($this->_authorizationService->canAddRole($userId)){

            $permissions = $this->_authorizationService->getPermissions([]);
            $groups = $this->_authorizationService->getGroups();
            return response()->json(['success' => 1, 'permissions' => $permissions, 'groups' => $groups]);

        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

    public function edit($id){

        $userId = \Auth::id();

        if($this->_authorizationService->canEditRole($userId, $id)){

            $role = $this->_authorizationService->getRoleById($id);
            $rolePermission = $this->_authorizationService->getRolePermissions($id)->keys()->all();
            $permissions = $this->_authorizationService->getPermissions([]);
            $groups = $this->_authorizationService->getGroups();

            return response()->json(['success' => 1, 'role' => $role, 'rolePermission' => $rolePermission, 'permissions' => $permissions, 'groups' => $groups]);
        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

    public function store($id = Null)
    {
        $userId = \Auth::id();
        $request = Request::all();

        $validationRules = Role::$validationRules;
        if($id){
            $validationRules = ['title'  => 'required'];
        }
        $validator = Validator::make($request, $validationRules, Role::$validationMessages);

        if ($validator->passes()) {
            $request['alias'] = str_slug($request['title'], '_');

            if($id){
                if($this->_authorizationService->canEditRole($userId, $id)){
                    $role = $this->_authorizationService->editRole($id, $request);
                    $response = ['success' => 1, 'role' => $role];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }

            }else{
                if($this->_authorizationService->canAddRole($userId, $id)){
                    $role = $this->_authorizationService->addRole($request);
                    $response = ['success' => 1, 'role' => $role];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }
            }
        }else{
            $response = ['success' => 0, 'message' => $validator];
        }
        return Response::json($response);
    }

    public function destroy($id)
    {
        $userId = \Auth::id();
        if($this->_authorizationService->canDeleteRole($userId)){
            $this->_authorizationService->deleteRole($id);
            $response = ['success' => 1];
        }else{
            $response = ['success' => 0, 'message' => 'You are not authorized.'];
        }
        return response()->json($response);
    }

}