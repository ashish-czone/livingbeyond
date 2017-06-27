<?php

namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Czone\Core\Users\Events\SignUpCompletionEvent;
use Czone\Core\Users\Events\SignUpMobileVerificationCodeEvent;
use Czone\Core\Users\Events\SignUpEmailVerificationCodeEvent;
use Czone\Core\Users\Models\VerificationCode;
use Czone\Core\Users\Requests\SignupRequest;
use Czone\Core\Users\Services\UserService;
use Czone\Core\Users\Requests\ResendVerificationRequest;
use Request;
use Czone\Core\Users\Models\User;
use JWTAuth;


class SignUpController extends FrontendController
{
    protected  $_userService;

    public function __construct(UserService $userService){
        parent::__construct();
        $this->_userService = $userService;
    }


    public function index()
    {
        return view('core.users.signup');
    }

    public function store(SignupRequest $signupRequest)
    {

        $request = Request::all();

        $request['email'] = strtolower(@$request['email']);
        $request['password'] = \Hash::make(@$request['password']);
        $request['created_at'] = date('Y-m-d H:i:s');
        $request['status'] = User::STATUS_PENDING;

        $user = $this->_userService->addUser($request);

        $code['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;
        $code['email'] = $request['email'];
        $code['user_id']  =  $user->id;

        $verificationCode = $this->_userService->createVerificationCode($code);

        event(new SignUpEmailVerificationCodeEvent($user, [
            SignUpEmailVerificationCodeEvent::DATA_VERIFICATION_LINK => route('user.emailVerification', ['code' => $verificationCode->code])
        ]));

        $response = ['message' => 'A verification link has been sent to your email, please check.', 'success'=>1];

        /*if ($success) {
            // Generate Auth token for API
        $credentials = ['email' => $request['email'], 'password' => $request['password']];
            $token = JWTAuth::attempt($credentials);

            event(new SignUpSendOtpEvent($request, []));
            $user = ['id' => $success->id, 'mobile' => $request['mobile']];
            $results = ['status' => 'success', 'user' => $user, 'token' => $token];
        }*/

        return response()->json($response);

    }

    public function resendVerification($email)
    {
        $user = $this->_userService->getUserByEmail($email);
        if($user && $user->status==User::STATUS_PENDING)
        {
            $code['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;
            $code['email'] = $email;
            $code['user_id']  =  $user->id;

            $verificationCode = $this->_userService->createVerificationCode($code);

            event(new SignUpEmailVerificationCodeEvent($user, [
                SignUpEmailVerificationCodeEvent::DATA_VERIFICATION_LINK => route('user.emailVerification', ['code' => $verificationCode->code])
            ]));
        }

        return redirect()->back();
    }

    public function verifyEmail($code){
        $verificationCode['code'] = $code;
        $verificationCode['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;

        $response = $this->_userService->verifyCode($verificationCode);

        if($response){

            $user = $this->_userService->getUserByEmail($response['email']);
            $status=$user->status;
            if($user->status=='active')
            {
                //if already active then show invalid link
                return view('core.users.verify_mobile', compact('user', 'status'));
            }
            $otpRequest = [
                'mobile' => $user->mobile,
                'purpose' => VerificationCode::SIGN_UP_MOBILE_VERIFICATION,
                'user_id'  =>  $user->id
            ];

            $alreadySent    =   VerificationCode::select('*')
                                ->where('user_id', $user->id)
                                //->where('mobile', $user->mobile)
                                //->where('purpose', VerificationCode::SIGN_UP_MOBILE_VERIFICATION)
                                ->where(function($query) use($user){
                                    $query->where('mobile', $user->mobile)
                                        ->where('purpose', VerificationCode::SIGN_UP_MOBILE_VERIFICATION);
                                })
                                ->first();

            dd($alreadySent);

            if(!$alreadySent){
                $otpCode = $this->_userService->createVerificationCode($otpRequest);

               event(new SignUpMobileVerificationCodeEvent($user, [
                        SignUpMobileVerificationCodeEvent::DATA_CODE => $otpCode->code])
                );
            }

        }

        $message    =  "Please enter the OTP sent to your registered Mobile No here. If your number is registered with DNC Registry, the OTP may not be delivered in some cases. If you haven’t received the OTP, please click here to <a href='".route('user.resendOtp', $code)."'>resend</a> or write to us <a href='".route('contact')."'>here</a>";

        return view('core.users.verify_mobile', compact('user', 'message', 'status', 'code'));
    }

    public function resendOtp($code)
    {

        $verificationCode['code'] = $code;
        $verificationCode['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;
        $response = $this->_userService->verifyCode($verificationCode);

        if($response)
        {
            $user = $this->_userService->getUserByEmail($response['email']);
            if($user->status==User::STATUS_PENDING){
                $otpRequest = [
                    'mobile' => $user->mobile,
                    'purpose' => VerificationCode::SIGN_UP_MOBILE_VERIFICATION,
                    'user_id'  =>  $user->id
                ];
                $otpCode = $this->_userService->createVerificationCode($otpRequest);

                event(new SignUpMobileVerificationCodeEvent($user, [
                        SignUpMobileVerificationCodeEvent::DATA_CODE => $otpCode->code])
                );
            }

        }
        return redirect()->route('user.emailVerification', ['code' => $code]);
    }

    public function verifyMobile(){

        $request = Request::all();
        // code validation
        $validator = \Validator::make($request, [
            'otp' => 'required',
            'code'  =>  'required'
        ], ['otp.required' => 'Code is required',
            'code.required' =>  'Invalid Request'
        ]);

        if($validator->fails())
        {
            return response()->json($validator->errors());
        }

        $verificationCode['code'] =  $request['code'];
        $verificationCode['purpose'] = VerificationCode::SIGN_UP_EMAIL_VERIFICATION;

        $response = $this->_userService->verifyCode($verificationCode);
        // above line finds user details using email verification code

        if($response) {
            $user = $this->_userService->getUserByEmail($response['email']);

            if ($user->status == User::STATUS_PENDING) {

                $verificationCode = [
                    'code' => $request['otp'],
                    'purpose' => VerificationCode::SIGN_UP_MOBILE_VERIFICATION,
                    'user_id'   =>  $user->id
                ];

                $code = $this->_userService->verifyCode($verificationCode);
                dd('code', $code, $verificationCode);
                if($code){

                    // set revisit interval to 30 days default
                    $user = ['status' => User::STATUS_ACTIVE, 'revisit_interval'=>30];

                    $userObj = $this->_userService->updateProfile($code->user_id, $user);

                    event(new SignUpCompletionEvent($userObj, [
                        SignUpCompletionEvent::DATA_SUBSCRIPTION_LINK => route('subscriptions.create')
                    ]));

                    \Auth::loginUsingId($code->user_id, false);
                    $redirectUrl = route('myProfile');
                    $response = ['success' => 1, 'redirectUrl' => $redirectUrl];
                }else{
                    $response = ['success' => 0, 'message' => ['Invalid code.']];
                }
            }
        }else{
            $response = ['success' => 0, 'message' => ['Invalid code.']];
        }

        return response()->json($response);
    }

}