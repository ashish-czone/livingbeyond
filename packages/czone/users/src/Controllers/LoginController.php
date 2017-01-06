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
        return view('users::login');
    }

    public function login()
    {
        $request = Request::all();
        $validator = Validator::make($request, User::$validationLoginRules, User::$validationLoginMessages);
        if ($validator->passes()) {

            try{
                $user = new User();
                if ($user->login($request)){

                    $redirect_url = route('welcome');
                    $response = ['status' => 'success', 'redirect_url' => $redirect_url];
                }else{
                    $response = ['status' => 'failure', 'message' => ["Invalid 'Password'."]];
                }
            }catch (Exception $e){
                $response = ['status' => 'failure', 'message' => $e->getMessage()];
            }
        }
        else
        {
            $response = ['status' => 'failure', 'message' => $validator->errors()->all()];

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