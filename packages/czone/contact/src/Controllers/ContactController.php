<?php

namespace Czone\Contact\Controllers;

use App\Http\Controllers\Controller;
use Request;
use Czone\Contact\Models\Contact;
use Validator;
use Response;
use DB;

class ContactController extends Controller
{

    public function index()
    {

        return view('contact::index');
    }

    public function store()
    {

        $request = Request::all();
        $request['email'] = strtolower(@$request['email']);
         $request['created_at'] = date('Y-m-d H:i:s');

        $validator = Validator::make($request, Contact::$validationRules, Contact::$validationMessages);

        $results = [];

            if ($validator->passes()) {

                $success = Contact::create($request);
                if($success)
                {
                    $error_code = 200;
                    $results = ['status' => 'success', 'message' => 'Thanks for contact us.'];
                }

            }
            else
            {
                $error_code = 422;
                $results = ['status' => 'error', 'details' => $validator->errors()];

            }

        return Response::json($results, @$error_code);
    }

}