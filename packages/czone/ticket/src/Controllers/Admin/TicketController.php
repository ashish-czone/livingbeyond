<?php

namespace Czone\Ticket\Controllers\Admin;

use App\Http\Controllers\Controller;
use Request;
use Czone\Ticket\Models\Ticket;
use Validator;
use Response;
use DB;
use Redirect;
use Session;

class TicketController extends Controller
{

    public function index()
    {
        $tickets = $this->ticketList();
        return view('ticket::admin.index', compact('tickets'));
    }

    public function ticketList()
    {
        $tickets = Ticket::all()
            ->sortByDesc('ticket_id');
        return $tickets;
    }

    public function lists()
    {
         $tickets = $this->ticketList();
        return view('ticket::admin.lists', compact('tickets'));

    }
    protected function destroy($ticket_id)
    {

        $ticket = Ticket::findOrFail($ticket_id);
        $success = $ticket->delete();

        if($success)
        {
           // $tickets = $this->ticketList();
           // echo view('ticket::admin.lists', compact('tickets'));
            Session::flash('message', 'Ticket successfully deleted!');
            return Redirect::back();
        }


    }


}