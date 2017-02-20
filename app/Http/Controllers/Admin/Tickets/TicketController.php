<?php

namespace App\Http\Controllers\Tickets\Admin;

use App\Http\Controllers\AdminController;
use Czone\Ticket\Services\TicketService;
use Request;
use Czone\Ticket\Models\Ticket;


class TicketController extends AdminController
{

    protected $_ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->_ticketService = $ticketService;
    }

    public function index()
    {
        $tickets = $this->_ticketService->getTickets();

        return view('tickets.admin.index', compact('tickets'));
    }

    public function destroy(Ticket $ticket)
    {
        $ticketId = $ticket->ticket_id;
        $this->_ticketService->deleteTicket($ticketId);
        return response()->json(['success' => 1]);
    }

    public function search(){

        $request = Request::all();
        $tickets = $this->_ticketService->getTickets($request);
        $response = ['success' => 1, 'tickets' => $tickets];
        return response()->json($response);
    }


}