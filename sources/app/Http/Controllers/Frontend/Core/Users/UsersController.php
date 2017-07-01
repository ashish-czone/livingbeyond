<?php

namespace App\Http\Controllers\Frontend\Core\Users;

use App\Http\Controllers\FrontendController;
use Czone\Core\Api\Search\Criteria;
use Czone\Core\Api\Search\SortOrder;
use Czone\Core\Users\Events\ResetPasswordEmailEvent;
use Czone\Core\Users\Models\VerificationCode;
use Czone\Core\Users\Requests\ChangePasswordRequest;
use Czone\Core\Users\Requests\ForgotPasswordRequest;
use Czone\Core\Users\Services\UserService;
use Illuminate\Support\Facades\Password;
use Request;
use Czone\Core\Users\Models\User;
use Validator;
use Response;
use Auth;

class UsersController extends FrontendController
{

    protected $_userService;

    public function __construct(UserService $userService){
        parent::__construct();
        $this->_userService = $userService;
    }

    public function storeDeviceToken(User $user, $token)
    {
        $user->device_token = $user->device_token == null? []: $user->device_token;
        if(!in_array($token, $user->device_token))
        {
            $user->device_token = array_merge($user->device_token, [$token]);
            $user->save();
        }

        return response()->json(['success' => 'true']);
    }

    public function index()
    {
        $users = User::all();
        $criteria = new Criteria();
        $criteria->addFilter('id', 1)
                ->addSortOrder('name', SortOrder::SORT_ASC)
            ;

        return view('core.users.list', compact('users'));
    }

    public function forgotPassword()
    {
        return view('core.users.forgot_password');
    }

    public function storeForgotPassword(ForgotPasswordRequest $forgotPasswordRequest)
    {
        $request = Request::all();
        $email = $request['email'];
        $user = $this->_userService->getUserByEmail($email);

        if (@$user->status == User::STATUS_ACTIVE) {
            $code = [
                'email' => $user->email,
                'purpose' => VerificationCode::FORGOT_PASSWORD_EMAIL,
                'user_id'   => $user->id
            ];
            $verificationCode = $this->_userService->createVerificationCode($code);
            event(new ResetPasswordEmailEvent($user, [
                ResetPasswordEmailEvent::DATA_RESET_LINK => route('user.resetPassword', ['code' => $verificationCode->code])
            ]));

            $response = ['success' => 1, 'message' => "A Password reset link has been sent to your registered e-mail ID. Please click on the link to reset your password."];

        } else {
            if(@$user->status == User::STATUS_PENDING){
                $errorMessage = "We sent a activation link to this email, please complete the registration so that you can reset password. If you did not receive it please check your junk folder or click <a href='".route('user.resendVerification', ['email'=>$email])."'>here</a> to resend";
            }else{
                $errorMessage = 'Email not found.';
            }
            $response = ['success' => 0, 'message' => [$errorMessage]];
        }

        return response()->json($response);
    }


    public function changePassword()
    {
        return view('core.users.change_password');
    }

    public function storeChangePassword(ChangePasswordRequest $changePasswordRequest)
    {
        $request = Request::all();

        $current_password = Auth::User()->password;

        if(\Hash::check($request['current_password'], $current_password))
        {
            $user_id = Auth::User()->id;
            $userObj = User::find($user_id);
            $userObj->password = \Hash::make($request['password']);;
            $success = $userObj->save();

            if($success)
            {
                $results = ['success' => 1, 'details' => 'Password changed successfully.'];
            }
        } else {
            $results = ['success' => 0, 'details' => ['Please enter correct current password']];
        }

        return Response::json($results);
    }


    public function update(User $user){

        $userId = $user->id;
        $request = Request::all();

        $user = $this->_userService->updateProfile($userId, $request);
        $response = ['success' => 1, 'user' => $user];

        return response()->json($response);
    }
}