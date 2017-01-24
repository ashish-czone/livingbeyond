<?php

namespace Czone\Contacts\Models;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public static $validationRules = [

        'user_id' => 'required|numeric|min:1',
        'phone' => 'required|min:10|numeric',
        'email'=>'required',
        'address'=>'required'

    ];

    public static $validationMessages = [
        'user_id.min' => 'Please select a user',
        'phone.required' => "Please enter 'phone/mobile'",
        'email.required'=>"Please enter your 'email'",
        'address.required'=>"Please enter your 'address'"
    ];
}