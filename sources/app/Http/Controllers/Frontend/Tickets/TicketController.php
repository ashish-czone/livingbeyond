<?php

namespace App\Http\Controllers\Frontend\Tickets;

use App\Http\Controllers\FrontendController;
use Request;
use Czone\Ticket\Models\Ticket;
use Validator;
use Response;
use DB;

class TicketController extends FrontendController
{

    public function index()
    {
        return view('tickets.index');
    }

    public function store()
    {

        $request = Request::all();
        $request['email'] = strtolower(@$request['email']);
        $request['created_at'] = date('Y-m-d H:i:s');

        $validator = Validator::make($request, Ticket::$validationRules, Ticket::$validationMessages);

        if ($validator->passes()) {

            try{
                Ticket::create($request);
                $response = ['status' => 'success', 'message' => 'Thanks for submit ticket.'];
            }catch (Exception $e){
                $response = ['status' => 'failure', 'message' => $e->getMessage()];
            }

        }else{
            $response = ['status' => 'failure', 'message' => $validator->errors()];
        }

        return Response::json($response);
    }

}