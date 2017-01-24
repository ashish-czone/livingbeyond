<?php

namespace Czone\Authorization\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'authorization_role';
    protected $primaryKey = 'role_id';
    protected $fillable = ['title', 'alias', 'admin', 'created_at', 'updated_at'];

    const PERMISSION_CAN_VIEW_ROLES = 'roles.can_view_role';
    const PERMISSION_CAN_ADD_ROLES = 'roles.can_add_role';
    const PERMISSION_CAN_EDIT_ROLES = 'roles.can_edit_role';
    const PERMISSION_CAN_DELETE_ROLES = 'roles.can_delete_role';

    protected $appends = ['create_url', 'edit_url', 'save_url', 'delete_url', 'update_url'];

    public static $validationRules = [

        'title' => 'required|unique:authorization_role',

    ];

    public static $validationMessages = [

        'title.required' => "Please enter 'Name'.",

    ];

    public function getDeleteUrlAttribute(){
        return route('admin.role.delete', $this->role_id);
    }

    public function getEditUrlAttribute(){
        return route('admin.role.edit', $this->role_id);
    }

    public function getSaveUrlAttribute(){
        return route('admin.role.store');
    }

    public function getCreateUrlAttribute(){
        return route('admin.role.create');
    }

    public function getUpdateUrlAttribute(){
        return route('admin.role.store', ['role_id' => $this->role_id, 'XDEBUG_SESSION_START' => 1]);
    }

    public static function hasPermission($permission_arr = [], $user_id = NULL )
    {


    }
}