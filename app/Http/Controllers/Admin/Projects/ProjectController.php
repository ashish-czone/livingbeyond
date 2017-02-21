<?php

namespace App\Http\Controllers\Admin\Projects;

use App\Http\Controllers\AdminController;
use Czone\Pms\Projects\Models\Project;
use Czone\Pms\Projects\Requests\ProjectRequest;
use Czone\Pms\Projects\Services\ProjectService;

class ProjectController extends AdminController
{

    protected $_projectService;

    public function __construct(ProjectService $projectService){

        $this->_projectService = $projectService;
    }

    public function index(){

        $projects = $this->_projectService->getProjects();
        return view('projects.index', compact('projects'));
    }

    public function create(){

        return response()->json(['success' => 1]);
    }

    public function store(ProjectRequest $projectRequest){

        $userId = \Auth::id();
        $request = $projectRequest->all();
        $request['created_by'] = $userId;
        $request['completed'] = 0;
        $project = $this->_projectService->addProject($request);
        $response = ['success' => 1, 'project' => $project];

        return response()->json($response);
    }

    public function edit(Project $project){

        $id = $project->id;
        $projectObj = $this->_projectService->getProjectById($id);
        return response()->json(['success' => 1, 'project' => $projectObj]);
    }

    public function update(ProjectRequest $projectRequest, Project $project){

        $id = $project->id;
        $request = $projectRequest->all();

        $projectObj = $this->_projectService->editProject($id, $request);
        $response = ['success' => 1, 'project' => $projectObj];
        return response()->json($response);
    }

    public function destroy(Project $project){

        $id = $project->id;
        $this->_projectService->deleteProject($id);
        return response()->json(['success' => 1]);
    }




}