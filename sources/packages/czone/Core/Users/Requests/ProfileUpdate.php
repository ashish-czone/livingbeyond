<?php
namespace Czone\Core\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdate extends FormRequest{

    public function rules()
    {
        return [
            'email' => 'required|email',
            'name'  =>  'required|min:2',
            'mobile'    =>  'required|digits:10',
            'date_of_birth' =>  'required',
            'imgfile'  => 'mimes:jpeg,jpg,png,bmp'
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'email.required' => "Please enter email.",
            'email.email' => "Please enter valid email.",
            'name.required' => "Please enter name.",
            'name.min'  =>  'Name must be 2 characters long.',
            'mobile.required'   =>  'Please enter a mobile number.',
            'mobile.digits' =>  'Mobile number must have 10 digits.',
            'date_of_birth.required'    =>  'Please enter a date of birth.',
            'imgfile.mimes'        => 'File extension must be jpeg, jpg, png, bmp.',
        ];
    }
}