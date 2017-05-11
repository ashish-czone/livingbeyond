<?php

namespace Czone\Core\Users\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationCode  extends Model{

    protected $table = 'verification_codes';
    protected $primaryKey = 'id';

    protected $fillable = ['user_id', 'purpose', 'code', 'email', 'mobile'];

    const SIGN_UP_EMAIL_VERIFICATION = 'signup.email_verification';
    const SIGN_UP_MOBILE_VERIFICATION = 'signup.mobile_verification';
    const FORGOT_PASSWORD_EMAIL = 'forgot.password.email';

}