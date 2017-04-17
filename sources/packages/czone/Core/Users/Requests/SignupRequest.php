<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest{

    public function rules()
    {
        return [
            'name'  => 'required|min:2',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|regex:/[0-9]{10}/',
            'password'  => 'required|confirmed|min:5',
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'name.required' => "Please enter Name.",
            'name.min'  =>  'Name must be 2 or more character long',
            'email.required' => "Please enter Email.",
            'email.email' => "Please enter valid Email",
            'email.unique'  =>  'This email is already registered',
            'mobile.required' => "Please enter Mobile",
            'mobile.regex' => "Please enter valid Mobile",
            'password.required' => 'Please enter Password',
            'password.min'  =>  'Password must be 5 character long',
            'password.confirmed'    =>  'Password and Confirm Password must be same',
        ];
    }
}