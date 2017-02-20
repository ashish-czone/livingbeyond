<?php

namespace Czone\Core\Authorization\Models;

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


}