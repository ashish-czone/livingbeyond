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