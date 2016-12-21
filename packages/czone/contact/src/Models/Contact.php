<?php

namespace Czone\Contact\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contacts';
    protected $primaryKey = 'contact_id';
    public $timestamps = false;

    protected $fillable = ['name', 'email', 'message', 'created_at', 'updated_at'];


    public static $validationRules = [

        'name' => 'required',
        'email' => 'required|email',
        'message'  => 'required',

    ];



    public static $validationMessages = [

        'name.required' => "Please enter 'Name'.",
        'email.required' => "Please enter 'Email'.",
        'message.required' => "Please enter 'Message'.",
    ];

}