<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest{

    public function rules()
    {
        return [
            'email' => 'required|email',
            'password'  => 'required|min:5'
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'email.required' => "Please enter 'Email'.",
            'email.email' => "Please enter valid Email",
            'password.required' => "Please enter 'Password'.",
        ];
    }
}