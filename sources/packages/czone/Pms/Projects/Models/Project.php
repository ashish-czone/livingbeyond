<?php

namespace Czone\Pms\Projects\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends \Eloquent
{
    protected $table = 'projects';
    protected $primaryKey = 'project_id';

    const PERMISSION_CAN_VIEW_PROJECTS = 'projects.can_view_project';
    const PERMISSION_CAN_ADD_PROJECTS = 'projects.can_add_project';
    const PERMISSION_CAN_EDIT_PROJECTS = 'projects.can_edit_project';
    const PERMISSION_CAN_DELETE_PROJECTS = 'projects.can_delete_project';

    /**
     * Handling enums
     */
    const STATUS_PROSPECTIVE = 'prospective';
    const STATUS_STARTED = 'started';
    const STATUS_COMPLETED = 'completed';
    const STATUS_ARCHIVED = 'archived';

    protected $fillable = ['title', 'description', 'client_id', 'created_by', 'repository_url', 'status'];

    public $title;
    public $description;
    public $client_id;
    public $created_by;
    public $repository_url;
    public $status;

    public function getStatuses(){
        return [
            self::STATUS_PROSPECTIVE => 'Prospective',
            self::STATUS_STARTED => 'Started',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_ARCHIVED => 'Archived'
        ];
    }

    public function tasks()
    {
        $this->hasMany(Task::class, 'project_id');
    }
}