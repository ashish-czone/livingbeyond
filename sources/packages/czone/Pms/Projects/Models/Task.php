<?php

    namespace Czone\Pms\Projects\Models;

    class Task extends \Eloquent
    {
        protected $table = "tasks";
        protected $primaryKey = "task_id";

        public $title;
        public $priority;
        public $started_at;
        public $estimated_duration;
        public $completed_at;
        public $assigned_by;
        public $status;

        protected $fillable = ['title', 'priority', 'started_at', 'estimated_duration', 'completed_at', 'assigned_by', 'status'];

        public function project()
        {
            $this->belongsTo(Project::class, 'project_id', 'project_ref_id');
        }
    }