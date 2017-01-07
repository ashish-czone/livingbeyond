<?php

namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sms\Gateways\Msg91Gateway;
use Czone\Users\Events\SignUpSendOtpEvent;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use DB;
use AppHttpRequests;
use JWTAuth;


class SignUpController extends Controller
{
    protected  $_smsGateway;

    public function __construct()
    {
        // Apply the jwt.auth middleware to all methods in this controller
        // except for the authenticate method. We don't want to prevent
        // the user from retrieving their token if they don't already have it
        // $this->middleware('jwt.auth', ['except' => ['authenticate']]);
    }


    public function index()
    {
        return view('users::signup');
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
                //$redirect_url = route('welcome');
               // Generate Auth token for API
               $token = JWTAuth::attempt($credentials);

                /*$smsGateway = new Msg91Gateway();
                $response = json_decode($smsGateway->sendSms($request['mobile'], 'otp'));
                $results = ['status' => 'success', 'user' => $user, 'otpResponse' => $response->message, 'token' => $token];*/
                event(new SignUpSendOtpEvent($request, []));
                $user = ['id' => $success->id, 'mobile' => $request['mobile']];
                $results = ['status' => 'success', 'user' => $user, 'token' => $token];
            }

        } else {
            $results = ['status' => 'error', 'details' => $validator->errors()];

        }

        return Response::json($results);

    }

}