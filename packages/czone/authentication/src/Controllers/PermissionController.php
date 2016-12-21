<?php

namespace Czone\Authentication\Controllers;

use App\Http\Controllers\Controller;
use Czone\Authentication\Models\Permission;
use Czone\Authentication\Models\PermissionGroup;
use Request;
use Validator;
use Response;
use DB;
use Czone\Authentication\Models\Role;

class PermissionController extends Controller
{

    public function permissionList()
    {
        $permissions = DB::table('permissions')
                        ->select('permissions.id AS permission_id', 'permissions.title AS permission_title','PG.title AS permission_g_title')
                        ->leftJoin('permission_groups AS PG', 'PG.id', '=', 'permissions.permission_group_id')
                        ->get();

        return view('authentication::permissions.index', compact('permissions'));
    }

    public function create($id = Null)
    {
        if(@$id)
        {
            $defaults = Permission::find($id);
        }
        $permission_groups = PermissionGroup::all();

        return view('authentication::permissions.create', compact('defaults', 'permission_groups'));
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

        $messages = [];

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

                $messages['success'] = ['success' => true, 'redirect_url' => $redirect_url];
            }

        }
        else
        {
            $messages['errors'] = $validator->errors()->all();

        }


        return Response::json($messages);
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