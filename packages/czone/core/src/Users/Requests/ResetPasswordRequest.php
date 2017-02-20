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

}