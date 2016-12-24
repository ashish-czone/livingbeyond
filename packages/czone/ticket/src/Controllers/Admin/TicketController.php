<?php

namespace Czone\Ticket\Controllers\Admin;

use App\Http\Controllers\Controller;
use Request;
use Czone\Ticket\Models\Ticket;
use Validator;
use Response;
use DB;

class TicketController extends Controller
{

    public function index()
    {
        return view('ticket::admin.index');
    }


}