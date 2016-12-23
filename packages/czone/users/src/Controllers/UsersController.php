<?php

namespace Czone\Users\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Request;
use Czone\Users\Models\User;
use Validator;
use Response;
use DB;
use Auth;

class UsersController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('users::users.list', compact('users'));
    }

    protected function forgotPassword()
    {
        return view('users::users.forgot_password');
    }

    public function sendResetLinkEmail()
    {

        $request = Request::all();
        $validator = Validator::make($request, User::$validationForgotPasswordRules, User::$validationForgotPasswordMessages);
        if ($validator->passes()) {

            // We will send the password reset link to this user. Once we have attempted
            // to send the link, we will examine the response then see the message we
            // need to show to the user. Finally, we'll send out a proper response.
            $userCredentials['email'] = $request['email'];
            $response = $this->broker()->sendResetLink(
                $userCredentials
            );

            if ($response === Password::RESET_LINK_SENT) {

                $results = ['status' => 'success', 'details' => trans($response)];

            } else {
                // If an error was returned by the password broker, we will get this message
                // translated so we can notify a user of the problem. We'll redirect back
                // to where the users came from so they can attempt this process again.
                $results = ['status' => 'error', 'details' => [trans($response)]];

            }

        } else {

            $results = ['status' => 'error', 'details' => $validator->errors()];

        }

        return Response::json($results);


    }

    public function broker()
    {
        return Password::broker();
    }

    protected function changePassword()
    {

        return view('users::users.change_password');
    }

    protected function storeChangePassword()
    {
        $results = [];
        $request = Request::all();
        $validator = Validator::make($request, User::$validationChangePasswordRules, User::$validationChangePasswordMessages);
        if ($validator->passes()) {

            $current_password = Auth::User()->password;

            if(\Hash::check($request['current_password'], $current_password))
            {
                $user_id = Auth::User()->id;
                $userObj = User::find($user_id);
                $userObj->password = \Hash::make($request['password']);;
                $success = $userObj->save();

                if($success)
                {
                    $results = ['status' => 'success', 'details' => 'Password successfyllu changed.'];
                }
            }
            else
            {

                $results = ['status' => 'error', 'details' => ['Please enter correct current password']];
            }


        } else {

            $results = ['status' => 'error', 'details' => $validator->errors()];

        }

        return Response::json($results);

    }

}