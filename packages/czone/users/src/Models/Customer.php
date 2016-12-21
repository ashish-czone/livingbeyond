<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer  extends Model{

    protected $table = 'customers';
    protected $primaryKey = 'customer_id';
    public $timestamps = false;

    protected $fillable = ['name', 'email', 'mobile', 'address', 'created_by', 'created_at', 'modified_at', 'modified_by'];


    public static $validationRules = [

        'name' => 'required',
        'email' => 'required|email',
        'mobile'  => 'required',
        'address'  => 'required',
    ];



    public static $validationMessages = [

        'name.required' => "Please enter 'Name'.",
        'email.required' => "Please enter 'Email'.",
        'mobile.required' => "Please enter 'Mobile'.",
        'address.required' => "Please enter 'Address'.",
    ];

}