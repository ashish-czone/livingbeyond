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

    public function create($id = Null)
    {
        if(@$id)
        {
            $defaults = PermissionGroup::find($id);
        }
        return view('authorization::permission_groups.create', compact('defaults'));
    }
    public function store($id = Null)
    {
        $request = Request::all();
        if($id)
        {
            $request['updated_at'] = date('Y-m-d H:i:s');
            $permission = PermissionGroup::findOrFail($id);

        }
        else
        {
            $request['created_at'] = date('Y-m-d H:i:s');

        }
       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, PermissionGroup::$validationRules, PermissionGroup::$validationMessages);

        $results = [];

        if ($validator->passes()) {

            if($id)
            {
                $success =  $permission->fill($request)->save();
            }
            else{
                $success = PermissionGroup::create($request);
            }

            if($success)
            {
                $redirect_url = route('permissionGroup.list');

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
            $permission = PermissionGroup::findOrFail($id);
            $success = $permission->delete();

            if($success)
            {

                return redirect()->route('permissionGroup.list');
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