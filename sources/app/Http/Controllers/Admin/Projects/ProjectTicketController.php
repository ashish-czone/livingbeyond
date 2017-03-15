<?php

namespace App\Http\Controllers\Admin\Projects;

use App\Http\Controllers\AdminController;
use Czone\Pms\Projects\Models\Project;
use Czone\Pms\Projects\Requests\ProjectTicketRequest;
use Czone\Pms\Projects\Services\ProjectService;
use Czone\Ticket\Models\Ticket;
use Czone\Ticket\Services\TicketService;

class ProjectTicketController extends AdminController
{

    protected $_projectService;
    protected $_ticketService;

    public function __construct(ProjectService $projectService, TicketService $ticketService){

        $this->_projectService = $projectService;
        $this->_ticketService = $ticketService;
    }

    public function index(){

        $projectTickets = $this->_projectService->getTickets();
        $projects = $this->_projectService->getProjects();
        return view('projects.project_tickets', compact('projectTickets', 'projects'));
    }

    public function create(){

        return response()->json(['success' => 1]);
    }

    public function store(ProjectTicketRequest $projectTicketRequest){

        $userId = \Auth::id();
        $request = $projectTicketRequest->all();
        $request['ticketable_type'] = Project::class;
        $request['user_id'] = $userId;
        $request['closed'] = 0;
        $projectTicket = $this->_ticketService->addTicket($request);
        $response = ['success' => 1, 'projectTicket' => $projectTicket];

        return response()->json($response);
    }

    public function edit(Ticket $ticket){

        $id = $ticket->ticket_id;
        $projectTicket = $this->_projectService->getTicketById($id);
        return response()->json(['success' => 1, 'projectTicket' => $projectTicket]);
    }

    public function update(ProjectTicketRequest $projectTicketRequest, Ticket $ticket){

        $id = $ticket->ticket_id;
        $request = $projectTicketRequest->all();

        $projectTicket = $this->_ticketService->editTicket($id, $request);
        $response = ['success' => 1, 'projectTicket' => $projectTicket];
        return response()->json($response);
    }

    public function destroy(Ticket $ticket){

        $ticketId = $ticket->ticket_id;
        $this->_ticketService->deleteTicket($ticketId);
        return response()->json(['success' => 1]);
    }

}