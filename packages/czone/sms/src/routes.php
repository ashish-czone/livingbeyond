<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{

    Route::get('send-otp', 'Czone\Sms\Controllers\OtpController@sendOtp');
    Route::post('send-otp', 'Czone\Sms\Controllers\OtpController@sendOtp');

    Route::any('verify-otp', 'Czone\Sms\Controllers\OtpController@verifyOtp');

});