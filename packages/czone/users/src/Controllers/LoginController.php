<?php

namespace Czone\Users\Controllers;
use App\Http\Controllers\Controller;
use Czone\Users\Requests\LoginRequest;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use Auth;
use Redirect;

class LoginController extends Controller
{

    public $validationLoginRules = [

        'email' => 'required|email',
        'password'  => 'required|min:5',
    ];

    public $validationLoginMessages = [

        'email.required' => "Please enter 'Email'.",
        'password.required' => "Please enter 'Password'.",
    ];

    public function index()
    {
        if (\Auth::check()) {
            return Redirect::route('home');
        }

        return view('users::login');
    }

    public function login(LoginRequest $loginRequest)
    {
        $request = Request::all();
        $user = new User();
        if ($user->login($request)){

            $redirect_url = route('home');
            $response = ['success' => 1, 'redirect_url' => $redirect_url];
        } else {
            $response = ['success' => 0, 'message' => ["Invalid 'Password'."]];
        }

        return Response::json($response);
    }
    public function logout()
    {
        Auth::logout();
        $results = ['status' => 'success', 'details' => 'Successfully logout.'];
        return Response::json($results);
    }

}