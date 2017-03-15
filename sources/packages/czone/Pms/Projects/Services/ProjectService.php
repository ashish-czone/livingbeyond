<?php
namespace Czone\Pms\Projects\Services;

use Czone\Pms\Projects\Models\Project;
use Czone\Ticket\Models\Ticket;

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

    public function getTickets(){

        $query = $this->getTicketBaseQuery();
        $tickets = $query
            ->where('tickets.ticketable_type', Project::class)
            ->get()
        ;
        return $tickets;
    }

    protected function getTicketBaseQuery(){

        return Ticket::select('tickets.ticket_id', 'tickets.name', 'tickets.email', 'tickets.message', 'tickets.title', 'tickets.user_id', 'tickets.created_at', 'tickets.ticketable_id', 'tickets.ticketable_type', 'tickets.closed', 'tickets.priority');

    }

    public function getTicketById($ticketId){

        $query = $this->getTicketBaseQuery();

        return $query->where('tickets.ticket_id', $ticketId)
            ->first();
    }
}