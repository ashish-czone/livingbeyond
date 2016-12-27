<?php

namespace Czone\Authorization\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Authorization\Models\Permission;
use Czone\Authorization\Models\PermissionGroup;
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
                        ->select('authorization_permission.permission_id', 'authorization_permission.title AS permission_title','PG.title AS permission_g_title')
                        ->leftJoin('authorization_permission_group AS PG', 'PG.group_id', '=', 'authorization_permission.group_id')
                        ->get();

        return view('authorization::permissions.index', compact('permissions'));
    }

    public function create($id = Null)
    {
        if(@$id)
        {
            $defaults = Permission::find($id);
        }
        $permission_groups = PermissionGroup::all();

        return view('authorization::permissions.create', compact('defaults', 'permission_groups'));
    }
    public function store($id = Null)
    {
        $request = Request::all();
        if($id)
        {
            $request['updated_at'] = date('Y-m-d H:i:s');
            $permission = Permission::findOrFail($id);

        }
        else
        {
            $request['created_at'] = date('Y-m-d H:i:s');

        }
        $request['alias'] = $this->slugifyString($request['title']);
       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, Permission::$validationRules, Permission::$validationMessages);

        $results = [];

        if ($validator->passes()) {

            if($id)
            {
                $success =  $permission->fill($request)->save();
            }
            else{
                $success = Permission::create($request);
            }

            if($success)
            {
                $redirect_url = route('permission.list');

                $results = ['status' => 'success', 'redirect_url' => $redirect_url];
            }

        }
        else
        {
            $results = ['status' => 'error', 'details' => $validator->errors()];

        }


        return Response::json($results);
    }

    public function destroy($id)
    {
        if(@$id)
        {
            $permission = Permission::findOrFail($id);
            $success = $permission->delete();

            if($success)
            {

                return redirect()->route('permission.list');
            }

        }

    }

    public static function slugifyString($text)
    {
        // replace " ' " by space

        $text = str_replace("'", '', $text);

        // replace non letter or digits by _
        $text = preg_replace('~[^\\pL\d]+~u', '_', $text);

        // trim
        $text = trim($text, '-');

        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // lowercase
        $text = strtolower($text);

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }



}