<?php

namespace Czone\Core\Users\Models;

use Czone\Core\Notifications\Models\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Czone\Core\Media\Models\Media;
use Eloquent;


class User extends Eloquent implements Authenticatable,CanResetPasswordContract
{
    use AuthenticableTrait,CanResetPassword, Notifiable;


    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false;

    private $mailRecipients = [];

    const PERMISSION_CAN_VIEW_USERS = 'users.can_view_user';
    const PERMISSION_CAN_EDIT_USERS = 'users.can_edit_user';
    const PERMISSION_CAN_DELETE_USERS = 'users.can_delete_user';

    const STATUS_ACTIVE = 'active';
    const STATUS_PENDING = 'pending';

    protected $fillable = ['email', 'name', 'mobile', 'date_of_birth', 'revisit_interval', 'password', 'status', 'created_at', 'is_super_admin', 'device_token', 'father', 'salutation'];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = ['device_token' => 'array'];

   /* public function getProfilePicAttribute()
    {
        $file =   $this->media->thumbnails;
        $file   =   $file ? json_decode($file) : NULL;
        return $file ? $file->SMALL_IMAGE : NULL;
    }*/

    public function media()
    {
        return $this->hasOne(Media::class, 'uploadable_id')
                    ->where('uploadable_type', self::class)
                    ->where('collection', 'avatar');
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class, 'notifiable_id')
                    ->where('notifications.read_at', NULL);
    }

    public function setDateOfBirthAttribute($value)
    {
        $this->attributes['date_of_birth'] =   trim($value)==""?NULL:$value;
    }

    public function login(array $data) {
        $login = $this->prelogin($data);
        return $login;
    }

    public function prelogin(array $data)
    {
        $user_email = strtolower(@$data['email']);
        $result = static::select('users.id', 'users.name', 'users.email', 'users.password', 'users.status')
            ->where('users.email', $user_email)
            ->first()
        ;
        if (@$result->id) {
            if($result->status == self::STATUS_ACTIVE){
                $passwordChecked = \Hash::check($data['password'], $result->password);
                if (!$passwordChecked) {
                    //return false;
                    $results = ['status' => 'error', 'message' => "Invalid Password."];
                } else{
                    return $this->loginUserAfterPasswordCheck($result, $data);
                }
            }elseif($result->status == self::STATUS_PENDING){
                //return false;
                $results = ['status' => 'error', 'message' => "We sent a activation link to this email, please complete the registration so that you can login. If you did not receive it please check your junk folder."];
            }
        }else{
            $results = ['status' => 'error', 'message' => "Email not found."];
        }
        return $results;
    }

    public function loginUserAfterPasswordCheck($result, $data)
    {
        \Auth::loginUsingId($result->id, @$data['remember_me']);
        //return true;

        return ['status' => 'success'];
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
     * @return array
     */
    public function setMailRecipients($recipients)
    {
        $this->mailRecipients = is_array($recipients)? $recipients: [$recipients];
    }

    public function resetMailRecipients(){
        $this->mailRecipients = [];
    }
    /**
     * Route notifications for the Nexmo channel.
     *
     * @return string
     */

    public function routeNotificationForMail(){
        $recipients = $this->mailRecipients;
        $recipients = array_merge($recipients, [$this->email]);
        return $recipients;
    }

    public function routeNotificationForSms()
    {
        return $this->mobile;
    }

    public function routeNotificationForNexmo()
    {
        return $this->mobile;
    }

    public function routeNotificationForFcm()
    {
        return $this->device_token;
    }

}