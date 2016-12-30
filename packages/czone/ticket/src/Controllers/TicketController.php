<?php

namespace Czone\Ticket\Controllers;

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

        return view('ticket::index');
    }

    public function store()
    {

        $request = Request::all();
        $request['email'] = strtolower(@$request['email']);
         $request['created_at'] = date('Y-m-d H:i:s');

        $validator = Validator::make($request, Ticket::$validationRules, Ticket::$validationMessages);

        $results = [];

            if ($validator->passes()) {

                $success = Ticket::create($request);
                if($success)
                {
                    $results = ['status' => 'success', 'details' => 'Thanks for submit ticket.'];
                }

            }
            else
            {
                $results = ['status' => 'error', 'details' => $validator->errors()];
            }

        return Response::json($results);
    }

}