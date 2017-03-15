<?php

namespace App\Http\Controllers\Admin\Core\Authorization;

use App\Http\Controllers\AdminController;
use Czone\Core\Authorization\Requests\AuthorizationRequest;
use Czone\Core\Authorization\Services\AuthorizationService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Validator;
use Response;
use DB;
use Czone\Core\Authorization\Models\Role;

class RoleController extends AdminController
{

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function roleList()
    {
        $roles = $this->_authorizationService->getRoles();
        return view('core.authorization.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = $this->_authorizationService->getPermissions();
        $groups = $this->_authorizationService->getGroups();
        return response()->json(['success' => 1, 'permissions' => $permissions, 'groups' => $groups]);
    }

    public function edit(Role $role){

        $roleId = $role->role_id;
        $role = $this->_authorizationService->getRoleById($roleId);
        $rolePermission = $this->_authorizationService->getRolePermissions($roleId)->keys()->all();
        $permissions = $this->_authorizationService->getPermissions();
        $groups = $this->_authorizationService->getGroups();

        return response()->json(['success' => 1, 'role' => $role, 'rolePermission' => $rolePermission, 'permissions' => $permissions, 'groups' => $groups]);
    }

    public function store(AuthorizationRequest $authorizationRequest)
    {
        $request = Request::all();
        $request['alias'] = str_slug($request['title'], '_');
        $role = $this->_authorizationService->addRole($request);
        $response = ['success' => 1, 'role' => $role];
        return Response::json($response);
    }

    public function update(Role $role, AuthorizationRequest $authorizationRequest){

        $roleId = $role->role_id;
        $request = Request::all();

        $request['alias'] = str_slug($request['title'], '_');
        $role = $this->_authorizationService->editRole($roleId, $request);
        $response = ['success' => 1, 'role' => $role];
        return Response::json($response);
    }

    public function destroy(Role $role)
    {
        $roleId = $role->role_id;
        $this->_authorizationService->deleteRole($roleId);
        return response()->json(['success' => 1]);
    }

}