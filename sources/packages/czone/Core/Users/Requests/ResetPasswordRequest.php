<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest{

    public function rules()
    {
        return [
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
            'password.requrired'    =>  'Password is required.',
            'password.confirmed'    =>  'Password and confirm password must match.',
            'password.min'  =>  'Password must have minimum 5 characters.'
        ];
    }

}