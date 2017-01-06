<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\PermissionGroup;
use Request;
use Validator;
use Response;
use DB;

class PermissionGroupController extends Controller
{

    public function permissionGroupList()
    {
        $permissions_groups = PermissionGroup::all();
        return view('authorization::permission_groups.index', compact('permissions_groups'));
    }

    public function create()
    {
        return view('authorization::permission_groups.create', compact('defaults'));
    }

    public function edit($id){

        $defaults = PermissionGroup::find($id);
        return view('authorization::permission_groups.create', compact('defaults'));
    }

    public function store($id = Null)
    {
        $request = Request::all();
        if($id)
        {
            $permission = PermissionGroup::findOrFail($id);
        }

       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, PermissionGroup::$validationRules, PermissionGroup::$validationMessages);

        if ($validator->passes()) {
            try{
                if($id)
                {
                    $permission->fill($request)->save();
                }
                else{
                    PermissionGroup::create($request);
                }
                $redirect_url = route('permissionGroup.list');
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
        $permission = PermissionGroup::findOrFail($id);

        try{
            $permission->delete();
            $redirect_url = route('permissionGroup.list');
            $response = ['status' => 'success', 'redirect_url' => $redirect_url];

        }catch (Exception $e){
            $response = ['status' => 'failure', 'message' => $e->getMessage()];
        }

        return Response::json($response);
    }



}