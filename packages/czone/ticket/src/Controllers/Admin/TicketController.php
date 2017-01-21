<?php

namespace Czone\Ticket\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Ticket\Services\TicketService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Czone\Ticket\Models\Ticket;
use Validator;
use Response;
use DB;
use Redirect;
use Session;

class TicketController extends Controller
{

    protected $_ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->_ticketService = $ticketService;
    }

    public function index()
    {
        $userId = \Auth::id();
        if($this->_ticketService->canViewTickets($userId)){
            $tickets = $this->_ticketService->getTickets([]);
            return view('ticket::admin.index', compact('tickets'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function destroy($ticket_id)
    {
        $userId = \Auth::id();
        if($this->_ticketService->canDeleteTicket($userId, $ticket_id)){
            $this->_ticketService->deleteTicket($ticket_id);
            $response = ['success' => 1];
        }else{
            $response = ['success' => 0, 'message' => 'You are not authorized'];
        }

        return $response;
    }


}