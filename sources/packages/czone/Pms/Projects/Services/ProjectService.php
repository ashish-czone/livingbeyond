<?php
namespace Czone\Pms\Projects\Services;

use Czone\Core\Api\Search\Criteria;
use Czone\Pms\Projects\Models\Project;
use Czone\Ticket\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

class ProjectService{



    public function __construct(Project $project)
    {
        $this->model = $project;
    }






}