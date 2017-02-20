<?php
namespace Czone\Core\Authorization\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorizationRequest extends FormRequest{

    public function rules()
    {
        return [
            'title'  => $this->role?'required|unique:authorization_role,title,'.$this->role->role_id.',role_id':'required|unique:authorization_role'
        ];
    }

    public function authorize()
    {
        return true;
    }

}