<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Request;
use Validator;
use Response;
use DB;
use Czone\Authorization\Models\Role;

class RoleController extends Controller
{

    public function roleList()
    {
        $roles = Role::all();
        return view('authorization::roles.index', compact('roles'));
    }

    public function create()
    {
        return view('authorization::roles.create', compact('defaults'));
    }

    public function edit($id){

        $defaults = Role::find($id);
        return view('authorization::roles.create', compact('defaults'));
    }

    public function store($id = Null)
    {
        $request = Request::all();
        if($id)
        {
            $role= Role::findOrFail($id);
        }

        $request['alias'] = str_slug($request['title'], '_');
       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, Role::$validationRules, Role::$validationMessages);

        if ($validator->passes()) {

            try{
                if($id)
                {
                    $role->fill($request)->save();
                }
                else{
                    Role::create($request);
                }
                $redirect_url = route('role.list');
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
        $role = Role::findOrFail($id);
        try{
            $role->delete();
            $redirect_url = route('role.list');
            $response = ['status' => 'success', 'redirect_url' => $redirect_url];

        }catch (Exception $e){
            $response = ['status' => 'failure', 'message' => $e->getMessage()];
        }

        return Response::json($response);
    }

}