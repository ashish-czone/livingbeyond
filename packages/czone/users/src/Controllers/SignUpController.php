<?php

namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Czone\Users\Events\SignUpSendMobileVerificationCodeEvent;
use Czone\Users\Events\SignUpSendOtpEvent;
use Czone\Users\Events\SignUpSendEmailVerificationCodeEvent;
use Czone\Users\Models\VerificationCode;
use Czone\Users\Requests\SignupRequest;
use Czone\Users\Services\UserService;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use DB;
use AppHttpRequests;
use JWTAuth;


class SignUpController extends Controller
{
    protected  $_userService;
    protected $_smsGateway;

    public function __construct(UserService $userService, SmsGatewayInterface $smsGateway){

        $this->_userService = $userService;
        $this->_smsGateway = $smsGateway;
    }


    public function index()
    {
        return view('users::signup');
    }

        public function store(SignupRequest $signupRequest)
    {

        $request = Request::all();

        $request['email'] = strtolower(@$request['email']);
        $request['password'] = \Hash::make(@$request['password']);
        $request['created_at'] = date('Y-m-d H:i:s');
        $request['status'] = User::STATUS_PENDING;

        $user = User::create($request);

        $code['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;
        $code['email'] = $request['email'];
        $verificationCode = $this->_userService->createVerificationCode($code);

        event(new SignUpSendEmailVerificationCodeEvent($user, [
            SignUpSendEmailVerificationCodeEvent::DATA_VERIFICATION_LINK => route('user.emailVerification', ['code' => $verificationCode->code])
        ]));

        $response = ['success' => 1];

        /*if ($success) {
            // Generate Auth token for API
        $credentials = ['email' => $request['email'], 'password' => $request['password']];
            $token = JWTAuth::attempt($credentials);

            event(new SignUpSendOtpEvent($request, []));
            $user = ['id' => $success->id, 'mobile' => $request['mobile']];
            $results = ['status' => 'success', 'user' => $user, 'token' => $token];
        }*/

        return Response::json($response);

    }

    public function verifyEmail($code){

        $verificationCode['code'] = $code;
        $verificationCode['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;

        $response = $this->_userService->verifyCode($verificationCode);
        if($response){
            $user = $this->_userService->getUserByEmail($response['email']);
            $otpRequest = [
                'mobile' => $user->mobile,
                'purpose' => VerificationCode::SIGN_UP_MOBILE_VERIFICATION
            ];

            $otpCode = $this->_userService->createVerificationCode($otpRequest);

            event(new SignUpSendMobileVerificationCodeEvent($user, [
                SignUpSendMobileVerificationCodeEvent::DATA_CODE => $otpCode->code])
            );

            return view('users::verify_mobile', compact('user'));

        }
    }

    public function verifyMobile(){

        $request = Request::all();
        $verificationCode = [
            'code' => $request['code'],
            'purpose' => VerificationCode::SIGN_UP_MOBILE_VERIFICATION
        ];
        $code = $this->_userService->verifyCode($verificationCode);

        if($code){
            \Auth::loginUsingId($request['id'], false);
            $redirectUrl = route('home');
            $response = ['success' => 1, 'redirectUrl' => $redirectUrl];
        }else{
            $response = ['success' => 0];
        }
        return response()->json($response);
    }

}