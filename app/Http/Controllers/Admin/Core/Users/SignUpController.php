<?php

namespace App\Http\Controllers\Admin\Core\Users;

use App\Http\Controllers\AdminController;
use Request;
use Czone\Core\Users\Models\User;
use Validator;
use Response;
use DB;
use AppHttpRequests;
use JWTAuth;


class SignUpController extends AdminController
{
    public function __construct()
    {
        // Apply the jwt.auth middleware to all methods in this controller
        // except for the authenticate method. We don't want to prevent
        // the user from retrieving their token if they don't already have it
        // $this->middleware('jwt.auth', ['except' => ['authenticate']]);
    }


    public function index()
    {
        return view('core.users.signup');
    }

    public function store()
    {

        $request = Request::all();
        $validator = Validator::make($request, User::$validationRules, User::$validationMessages);

        $results = [];

        if ($validator->passes()) {

            $credentials = ['email' => $request['email'], 'password' => $request['password']];

            $request['email'] = strtolower(@$request['email']);
            $request['password'] = \Hash::make(@$request['password']);
            $request['created_at'] = date('Y-m-d H:i:s');

            $success = User::create($request);
            if ($success) {
                $redirect_url = route('welcome');
                // Generate Auth token for API
                $token = JWTAuth::attempt($credentials);
                // Below line for User Login after the signup
                $login = \Auth::loginUsingId($success->id, false);
                // Below line for get User details and send to API
                $user_details = (@$login) ? \Auth::User() : '';

                $results = ['status' => 'success', 'token' => @$token, 'redirect_url' => $redirect_url, 'user_details' => $user_details];
            }

        } else {
            $results = ['status' => 'error', 'details' => $validator->errors()];

        }

        return Response::json($results);

    }

}