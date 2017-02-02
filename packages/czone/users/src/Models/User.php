<?php

namespace Czone\Users\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Eloquent;


class User extends Eloquent implements Authenticatable,CanResetPasswordContract
{
    use AuthenticableTrait,CanResetPassword, Notifiable;


    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false;

    const PERMISSION_CAN_VIEW_USERS = 'users.can_view_user';
    const PERMISSION_CAN_EDIT_USERS = 'users.can_edit_user';
    const PERMISSION_CAN_DELETE_USERS = 'users.can_delete_user';

    protected $appends = ['edit_url', 'update_url', 'delete_url'];

    protected $fillable = ['email', 'name', 'mobile', 'password', 'created_at', 'is_super_admin', 'device_token'];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public static $validationRules = [

        'name'  => 'required',
        'email' => 'required|email|unique:users',
        'password'  => 'required|min:5',
    ];

    public static $validationMessages = [


        'email.required' => "Please enter 'Email'.",
        'name.required' => "Please enter 'Name'.",
        'password.required' => "Please enter 'Password'.",
    ];


    public function getDeleteUrlAttribute(){
        return route('admin.user.delete', $this->id);
    }

    public function getEditUrlAttribute(){
        return route('admin.user.edit', $this->id);
    }

    public function getUpdateUrlAttribute(){
        return route('admin.user.update', $this->id);
    }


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
            'User.id' => $this->id,
            'User.name' => $this->name,
            'User.email' => $this->email,
            'User.mobile' => $this->mobile,
            'User.date_of_birth' => $this->date_of_birth
        ];
    }

    /**
     * Route notifications for the Nexmo channel.
     *
     * @return string
     */

    public function routeNotificationForNexmo()
    {
        return $this->mobile;
    }

    public function routeNotificationForFcm()
    {
        return $this->device_token;
    }

}