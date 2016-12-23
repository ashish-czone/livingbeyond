<?php

namespace Czone\Users\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Eloquent;

class User extends Eloquent implements Authenticatable
{
    use AuthenticableTrait;


    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['email', 'name', 'mobile', 'password', 'created_at'];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public static $validationRules = [

        'name'  => 'required',
        'email' => 'required|email|unique:users',
        'password'  => 'required|min:5',
       // 'confirm_password'  => 'required|same:password',
    ];



    public static $validationMessages = [


        'email.required' => "Please enter 'Email'.",
        'name.required' => "Please enter 'Name'.",
        'password.required' => "Please enter 'Password'.",
       // 'confirm_password.required' => "Please enter 'Confirm Password'.",
    ];


    public static $validationLoginRules = [

        'email' => 'required|email',
        'password'  => 'required|min:5',
    ];

    public static $validationLoginMessages = [

        'email.required' => "Please enter 'Email'.",
        'password.required' => "Please enter 'Password'.",
    ];


    public static $validationForgotPasswordRules = [

        'email' => 'required|email',
    ];

    public static $validationForgotPasswordMessages = [

        'email.required' => "Please enter 'Email'.",
    ];

    public static $validationChangePasswordRules = [

        'current_password' => 'required',
        'password'  => 'required|confirmed|min:5',
    ];

    public static $validationChangePasswordMessages = [

        'current_password.required' => "Please enter 'Current Password'.",
        'password.required' => "Please enter 'New Password'.",
    ];

    public function login(array $data) {
        $login = $this->prelogin($data);
        return $login;
    }
    public function prelogin(array $data)
    {
        $user_email = strtolower(@$data['email']);
        $result = static::select('users.id', 'users.name', 'users.email', 'users.password')
            ->where('users.email', $user_email)
            ->first();

            if ($result) {
                $passwordChecked = \Hash::check($data['password'], $result->password);
                if (!$passwordChecked) {
                    return false;
                } else{
                    return $this->loginUserAfterPasswordCheck($result, $data);
                }
            }
    }

    public function loginUserAfterPasswordCheck($result, $data)
    {
        \Auth::loginUsingId($result->id, false);
        return true;
    }


}