<?php

namespace Czone\Authentication\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionGroup extends Model
{
    protected $table = 'permission_groups';
    protected $primaryKey = 'id';
    public $timestamps = false;


    protected $fillable = ['title','created_at', 'updated_at'];

    public static $validationRules = [

        'title' => 'required|unique:permission_groups',

    ];



    public static $validationMessages = [

        'title.required' => "Please enter 'Title'.",

    ];


}