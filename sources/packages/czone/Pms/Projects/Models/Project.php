<?php

namespace Czone\Pms\Projects\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id';

    const PERMISSION_CAN_VIEW_PROJECTS = 'projects.can_view_project';
    const PERMISSION_CAN_ADD_PROJECTS = 'projects.can_add_project';
    const PERMISSION_CAN_EDIT_PROJECTS = 'projects.can_edit_project';
    const PERMISSION_CAN_DELETE_PROJECTS = 'projects.can_delete_project';

    protected $fillable = ['title', 'description', 'client_id', 'created_by', 'repository', 'completed'];


}