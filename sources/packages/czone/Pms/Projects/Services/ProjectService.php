<?php
namespace Czone\Pms\Projects\Services;

use Czone\Pms\Projects\Models\Project;
use Czone\Ticket\Models\Ticket;

class ProjectService{

    /**
     * @param array $criteria
     * @return Project[]
     */
    public function getProjects(array $criteria = []) : array {

        $query = $this->getBaseQuery();

        $projects = $query->get();
        return $projects;
    }

    public function getProjectById(int $id): Project{

        $query = $this->getBaseQuery();

        $project = $query
            ->where('projects.id', $id)
            ->firstOrFail();

        return $project;
    }

    protected function getBaseQuery(){

        return Project::select('*');
    }

    public function addProject(array $project){

        $projectObj = Project::create($project);
        return $projectObj;
    }

    public function editProject(int $projectId, array $project){

        $projectObj = Project::findOrFail($projectId);
        $projectObj->update($project);
        return $projectObj;
    }

    public function deleteProject(int $projectId){

        $project = Project::findOrFail($projectId);
        $project->delete();
    }

    public function saveProject(Project $project)
    {
        $project->save();
        $project->tasks()->saveMany($project->tasks);
    }


}