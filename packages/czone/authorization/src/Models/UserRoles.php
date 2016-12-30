<?php

namespace Czone\Authorization\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use DB;


class UserRoles extends Model
{
    protected $table = 'authorization_user_role';
    protected $primaryKey = 'user_role_id';
    public $timestamps = false;
    protected $fillable = ['role_id', 'user_id','created_at', 'updated_at'];


    public static $validationRules = [

        'role_id' => 'required',
        'user_id' => 'required',

    ];



    public static $validationMessages = [

        'role_id.required' => "Please Select 'Role'.",
        'user_id.required' => "Please select 'User'.",

    ];


    public static function isAdmin()
    {
        $isAdmin = session()->get('Admin');
        $id = \Auth::id();
        $adminUser = DB::table('authorization_user_role AS AUR')
            ->select('U.email')
            ->leftJoin('users AS U', 'U.id', '=', 'AUR.user_id')
            ->leftJoin('authorization_role AS AR', 'AR.role_id', '=', 'AUR.role_id')
            ->where('AR.alias', '=', 'admin')
            ->where('U.id', '=', $id)
            ->first();

        if(@$adminUser && $isAdmin)
        {

            return true;
        }

        return false;
    }

}