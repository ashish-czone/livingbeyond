<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest{

    public function rules()
    {
        return [
            'email' => 'required|email',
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
            'email.email' => "Please enter valid Email.",
        ];
    }
}