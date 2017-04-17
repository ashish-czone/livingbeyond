<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResendVerificationRequest extends FormRequest{

    public function rules()
    {
        return [
            'email'  => 'required|email',
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'email.required'    =>  'Email is required.',
            'email.email'       =>  'Email must be an valid email id.'
        ];
    }

}