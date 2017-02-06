<?php
namespace Czone\Projects\Services;

use Czone\Projects\Models\Project;

class ProjectService{

    public function getProjects(array $criteria = []){

        $query = $this->getBaseQuery();

        $projects = $query->get();
        return $projects;
    }

    public function getProjectById(int $id){

        $query = $this->getBaseQuery();

        $project = $query
            ->where('projects.id', $id)
            ->first();

        return $project;
    }

    protected function getBaseQuery(){

        return Project::select('projects.id', 'projects.title', 'projects.description', 'projects.client_id', 'projects.created_by', 'projects.repository', 'projects.completed');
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
}