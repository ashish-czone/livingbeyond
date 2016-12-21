<?php

namespace Czone\Users\Controllers;
use App\Http\Controllers\Controller;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use DB;
class SignUpController extends Controller
{

    public function index()
    {
        return view('users::users.signup');
    }
    public  function store()
    {

        $request = Request::all();
        $request['email'] = strtolower($request['email']);
        $request['created_at'] = date('Y-m-d H:i:s');
        $validator = Validator::make($request, User::$validationRules, User::$validationMessages);

        $request['password'] = \Hash::make($request['password']);

        $messages = [];

            if ($validator->passes()) {

                $success = User::create($request);
                if($success)
                {
                    $redirect_url = route('login');

                    $messages['success'] = ['success' => true, 'redirect_url' => $redirect_url];
                }

            }
            else
            {
                $messages['errors'] = $validator->errors()->all();

             }


        return Response::json($messages);

    }

}