<?php

namespace Czone\Projects\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id';

    const PERMISSION_CAN_VIEW_PROJECTS = 'projects.can_view_project';
    const PERMISSION_CAN_ADD_PROJECTS = 'projects.can_add_project';
    const PERMISSION_CAN_EDIT_PROJECTS = 'projects.can_edit_project';
    const PERMISSION_CAN_DELETE_PROJECTS = 'projects.can_delete_project';

    const STATUS_ACTIVE = 'active';
    const STATUS_PENDING = 'pending';

    protected $fillable = ['title', 'description', 'client_id', 'created_by', 'repository', 'status'];

    protected $appends = ['create_url', 'edit_url', 'save_url', 'delete_url', 'update_url'];

    public function getDeleteUrlAttribute(){
        return route('admin.project.delete', $this->id);
    }

    public function getEditUrlAttribute(){
        return route('admin.project.edit', $this->id);
    }

    public function getSaveUrlAttribute(){
        return route('admin.project.store');
    }

    public function getCreateUrlAttribute(){
        return route('admin.project.create');
    }

    public function getUpdateUrlAttribute(){
        return route('admin.project.update', ['project' => $this->id]);
    }
}