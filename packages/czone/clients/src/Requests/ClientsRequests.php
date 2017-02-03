<?php

namespace Czone\Clients\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientsRequests extends FormRequest{

    public function rules()
    {
        //define validations
        return [
            'name'=>'required|min:3',
            'phone'=>'required|digits:10',
            'contact_person'=>'required|min:3',
            'email'=>'required|email',
            'website'=>'required|url',
            'address'=>'required|min:5',
            'office_address'=>'required|min:5',
            'type'=>'required',
            'reffrence'=>'required|min:3'
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        // override the validations messages
        return [
            'name.required'=>'Client Name is required.',
            'phone.required'=>'Phone is required.',
            'contact_person.required'=>'Contact is required.',
            'email.required'=>'Email is required.',
            'website.required'=>'Website is required.',
            'address.required'=>'Address is required.',
            'office_address.required'=>'Office Address is required.',
            'type.required'=>'Type is required.',
            'reffrence.required'=>'Reffrence is required.'
        ];
    }
}