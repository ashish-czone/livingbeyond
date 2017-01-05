<?php

namespace Czone\Users\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Czone\Notifications\NotifiableInterface;
use Eloquent;


class User extends Eloquent implements Authenticatable,CanResetPasswordContract,NotifiableInterface
{
    use AuthenticableTrait,CanResetPassword, Notifiable;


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

    protected static $_placeholders = [
        'User:id',
        'User:name',
        'User:email',
        'User:mobile',
        'User:date_of_birth'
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

    public static function createResetPasswordLind($userCredentials)
    {


            $response = self::broker()->sendResetLink(
                $userCredentials
            );

            if ($response === \Password::RESET_LINK_SENT) {

                $results = ['status' => 'success', 'details' => trans($response)];

            } else {
                // If an error was returned by the password broker, we will get this message
                // translated so we can notify a user of the problem. We'll redirect back
                // to where the users came from so they can attempt this process again.
                $results = ['status' => 'error', 'details' => [trans($response)]];

            }

            return $results;

    }


    public static function broker()
    {
        return \Password::broker();
    }

    public function getPlaceholders(){

        return [
            'User:id' => $this->user_id,
            'User:name' => $this->user_id,
            'User:email' => $this->user_id,
            'User:mobile' => $this->user_id,
            'User:date_of_birth' => $this->user_id
        ];
    }

}