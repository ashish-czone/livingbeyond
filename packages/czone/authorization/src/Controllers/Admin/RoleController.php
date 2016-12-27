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

    public function create($role_id = Null)
    {
        if(@$role_id)
        {
            $defaults = Role::find($role_id);
        }
        return view('authorization::roles.create', compact('defaults'));
    }
    public function store($role_id = Null)
    {
        $request = Request::all();
        $results = [];
        if($role_id)
        {
            $request['updated_at'] = date('Y-m-d H:i:s');
            $role= Role::findOrFail($role_id);

        }
        else
        {
            $request['created_at'] = date('Y-m-d H:i:s');

        }
        $request['alias'] = $this->slugifyString($request['title']);
       // $request['created_by'] = \Auth::id();
        $validator = Validator::make($request, Role::$validationRules, Role::$validationMessages);

        if ($validator->passes()) {

            if($role_id)
            {
                $success =  $role->fill($request)->save();
            }
            else{
                $success = Role::create($request);
            }

            if($success)
            {
                $redirect_url = route('role.list');

                $results = ['status' => 'success', 'redirect_url' => $redirect_url];
            }

        }
        else
        {
            $results = ['status' => 'error', 'details' => $validator->errors()];

        }


        return Response::json($results);
    }

    public function destroy($role_id)
    {
        if(@$role_id)
        {
            $role = Role::findOrFail($role_id);
            $success = $role->delete();

            if($success)
            {

                return redirect()->route('role.list');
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