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
        $tickets = $this->_ticketService->getTickets();
        return view('ticket::admin.index', compact('tickets'));
    }

    public function destroy(Ticket $ticket)
    {
        $ticketId = $ticket->ticket_id;
        $this->_ticketService->deleteTicket($ticketId);

        return response()->json(['success' => 1]);
    }


}