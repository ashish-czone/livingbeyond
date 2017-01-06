<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\Permission;
use Czone\Authorization\Models\PermissionGroup;
use League\Flysystem\Exception;
use Prophecy\Util\StringUtil;
use Request;
use Validator;
use Response;
use DB;
use Czone\Authorization\Models\Role;

class PermissionController extends Controller
{

    public function permissionList()
    {
        $permissions = DB::table('authorization_permission')
                        ->select('authorization_permission.permission_id', 'authorization_permission.title as permission_title','pg.title as permission_g_title')
                        ->leftJoin('authorization_permission_group as pg', 'pg.group_id', '=', 'authorization_permission.group_id')
                        ->get();

        return view('authorization::permissions.index', compact('permissions'));
    }

    public function create()
    {
        $permission_groups = PermissionGroup::all();

        return view('authorization::permissions.create', compact('defaults', 'permission_groups'));
    }

    public function edit($id){

        $defaults = Permission::findOrFail($id);
        $permission_groups = PermissionGroup::all();
        return view('authorization::permissions.create', compact('defaults', 'permission_groups'));
    }

    public function store($id = Null)
    {
        $request = Request::all();
        if($id)
        {
            $permission = Permission::findOrFail($id);
        }
        $request['alias'] = str_slug($request['title'], '_');
       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, Permission::$validationRules, Permission::$validationMessages);

        if ($validator->passes()) {

            try{
                if($id)
                {
                    $permission->fill($request)->save();
                }
                else{
                    Permission::create($request);
                }
                $redirect_url = route('permission.list');
                $response = ['status' => 'success', 'redirect_url' => $redirect_url];

            }catch (Exception $e){
                $response = ['status' => 'failure', 'message' => $e->getMessage()];
            }

        }
        else
        {
            $response = ['status' => 'failure', 'message' => $validator->errors()];

        }

        return Response::json($response);
    }

    public function destroy($id)
    {

        $permission = Permission::findOrFail($id);

        try{
            $permission->delete();
            $redirect_url = route('permission.list');
            $response = ['status' => 'success', 'redirect_url' => $redirect_url];

        }catch (Exception $e){
            $response = ['status' => 'failure', 'message' => $e->getMessage()];
        }

        return Response::json($response);

    }



}