<?php

namespace Czone\TokenAuth\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Czone\Users\Models\User;
use AppHttpRequests;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use DB;

class AuthenticateController extends Controller
{

    public function __construct()
    {
        // Apply the jwt.auth middleware to all methods in this controller
        // except for the authenticate method. We don't want to prevent
        // the user from retrieving their token if they don't already have it
        $this->middleware('jwt.auth', ['except' => ['authenticate']]);
    }

    public function index()
    {
        // Retrieve all the users in the database and return them
        $users = User::all();
        return $users;
    }


    public function authenticate(Request $request)
    {
        $credentials = $request->only('email', 'password');
        //dd($credentials);

        try {
            // verify the credentials and create a token for the user

            if (! $token = JWTAuth::attempt($credentials)) {

               $user = JWTAuth::parseToken()->authenticate();

                return response()->json(['error' => 'invalid_credentials']);
            }
        } catch (JWTException $e) {
            // something went wrong
            return response()->json(['error' => 'could_not_create_token']);
        }

        // if no errors are encountered we can return a JWT

        $user_details = JWTAuth::authenticate($token);

        DB::table('users')
            ->where('id', $user_details->id)
            ->update(['last_logged_in' => date('Y-m-d H:i:s')])
            ;

        return response()->json(['token' => $token, 'user_details' => @$user_details]);
    }
}
