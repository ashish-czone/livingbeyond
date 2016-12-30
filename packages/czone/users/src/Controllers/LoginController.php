<?php

namespace Czone\Users\Controllers;
use App\Http\Controllers\Controller;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use Auth;
use Redirect;

class LoginController extends Controller
{

    public function index()
    {
        return view('users::users.login');
    }

    public function login()
    {
        $request = Request::all();
        $validator = Validator::make($request, User::$validationLoginRules, User::$validationLoginMessages);
        if ($validator->passes()) {

            $user = new User();
            if ($user->login($request)) {

                $redirect_url = route('welcome');
                $results = ['status' => 'success', 'redirect_url' => $redirect_url];

            }
            else
            {
                $messages['errors'] = ["Invalid 'Password'."];
            }
        }
        else
        {

            $messages['errors'] = $validator->errors()->all();

        }

        return Response::json($messages);

    }
    public function logout()
    {

        Auth::logout();
        //return Redirect::route('login');
        $messages = ['status' => 'success'];
        return Response::json($messages);
    }

}