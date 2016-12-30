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
        $results = [];
        $validator = Validator::make($request, User::$validationLoginRules, User::$validationLoginMessages);
        if ($validator->passes()) {

            $user = new User();
            if ($user->login($request)) {

                $redirect_url = route('welcome');
                $results = ['status' => 'success', 'redirect_url' => $redirect_url];

            }
            else
            {
                $results = ['status' => 'error', 'details' => ["Invalid 'Password'."]];
            }
        }
        else
        {
            $results = ['status' => 'error', 'details' => $validator->errors()->all()];

        }

        return Response::json($results);

    }
    public function logout()
    {

        Auth::logout();
        $results = ['status' => 'success', 'details' => 'Successfully logout.'];
        return Response::json($results);
    }

}