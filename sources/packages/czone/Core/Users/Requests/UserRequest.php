<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest{

    public function rules()
    {
        return [
            'name'  => 'required',
            'email' => $this->user?'required|email|unique:users,email,'.$this->user->id.',id':'required|email|unique:users',
            'current_password' => $this->user?'':'required',
            'password'  => $this->user?'':'required|confirmed|min:5',
            'mobile' => 'regex:/[0-9]{10}/',
        ];
    }

    public function authorize()
    {
        return true;
    }

}