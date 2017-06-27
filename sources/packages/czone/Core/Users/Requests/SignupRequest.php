<?php
namespace Czone\Core\Users\Requests;

use Czone\Core\Users\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;

class SignupRequest extends FormRequest{


    public function rules()
    {
        $custom =   Request::all();
        $msg    =   'This email is already registered';
        if(isset($custom['email']))
        {
            $user = User::where('email', $custom['email'])->first();
            if($user && $user->status=='pending')
            {
               return ['email' => 'required|email|unique:users'];
            }
        }

        return [
            'name'  => 'required',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|digits:10',
            'password'  => 'required|confirmed|min:5',
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        $custom =   Request::all();
        $msg    =   'This email is already registered';
        if(isset($custom['email']))
        {
            $user = User::where('email', $custom['email'])->first();
            if($user && $user->status=='pending')
            {
                return [
                    'email.unique'  =>  "We have sent a verification link on your e-mail ID. Please click on the link to complete the registration process. If you haven’t received the mail, please check Junk/Spam folder or click <a href='".route('user.resendVerification', ['email'=>$custom['email']])."'> here</a> to resend."
                ];
            }
        }
        return [
            'name.required' => "Please enter Name.",
            'name.min'  =>  'Name must be 2 or more character long.',
            'email.required' => "Please enter Email.",
            'email.email' => "Please enter valid Email.",
            'email.unique'  =>  'This email is already registered.',
            'mobile.required' => "Please enter Mobile.",
            'mobile.digits' => "Please enter valid Mobile.",
            'password.required' => 'Please enter Password.',
            'password.min'  =>  'Password must be 5 character long.',
            'password.confirmed'    =>  'Password and Confirm Password must be same.',
        ];
    }
}