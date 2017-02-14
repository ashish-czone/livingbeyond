<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{

    Route::get('send-otp', 'Sms\OtpController@sendOtp');
    Route::post('send-otp', 'Sms\OtpController@sendOtp');

    Route::any('verify-otp', 'Sms\OtpController@verifyOtp');

});