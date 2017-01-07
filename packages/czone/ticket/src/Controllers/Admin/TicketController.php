<?php

namespace Czone\Ticket\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Ticket\Services\TicketService;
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
            $tickets = $this->_ticketService->getTickets(\Auth::id(), []);
            return view('ticket::admin.index', compact('tickets'));
        }

    }

    public function ticketList()
    {
        $tickets = Ticket::all()
            ->sortByDesc('ticket_id');
        return $tickets;
    }


    public function destroy($ticket_id)
    {

        $ticket = Ticket::findOrFail($ticket_id);
        try{
            $ticket->delete();
            $message = 'Ticket successfully deleted!';
        }catch (Exception $e){
            $message = $e->getMessage();
        }

        Session::flash('message', $message);
        return Redirect::back();
    }


}