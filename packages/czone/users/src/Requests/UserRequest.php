<?php
namespace Czone\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest{

    public function rules()
    {
        return [
            'name'  => 'required',
            'email' => $this->user?'required|email|unique:users,email,'.$this->user->id.',id':'required|email|unique:users',
            'password'  => $this->user?'':'required|min:5',
            'mobile' => 'regex:/[0-9]{10}/',
            'current_password' => $this->user?'':'required',
        ];
    }

    public function authorize()
    {
        return true;
    }

}