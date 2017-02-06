<?php

namespace Czone\Projects\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Projects\Models\Project;
use Czone\Projects\Requests\ProjectRequest;
use Czone\Projects\Services\ProjectService;

class ProjectController extends Controller
{

    protected $_projectService;

    public function __construct(ProjectService $projectService){

        $this->_projectService = $projectService;
    }

    public function index(){

        $projects = $this->_projectService->getProjects();
        return view('projects::admin.index', compact('projects'));
    }

    public function create(){

        return response()->json(['success' => 1]);
    }

    public function store(ProjectRequest $projectRequest){

        $userId = \Auth::id();
        $request = $projectRequest->all();
        $request['created_by'] = $userId;
        $request['status'] = Project::STATUS_ACTIVE;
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