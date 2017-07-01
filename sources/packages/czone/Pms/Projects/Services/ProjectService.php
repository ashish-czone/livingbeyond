<?php
namespace Czone\Pms\Projects\Services;

use Czone\Core\Api\Search\Criteria;
use Czone\Pms\Projects\Models\Project;
use Czone\Ticket\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

class ProjectService{

    /**
     * @param array $criteria
     * @return \Eloquent
     */
    public function getList(Criteria $criteria) : \Eloquent {

        return Project::select('*');
    }


    public function save(Project $project){
        if($project->project_id){
            $project = Project::findOrFail($project->project_id);
        }
        $project->save();
    }

    public function saveRelated(ProjectData $projectData){
        DB::beginTransaction(); //Start transaction!

        try{
            //saving logic here

        }
        catch(\Exception $e)
        {
            //failed logic here
            DB::rollback();
            throw $e;
        }

        DB::commit();
    }


    public function delete(int $projectId){
        $project = Project::findOrFail($projectId);
        $project->delete();
    }

    public function saveProject(Project $project)
    {
        $project->save();
        $project->tasks()->saveMany($project->tasks);
    }


}