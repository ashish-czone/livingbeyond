<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{

    Route::get('send-otp', 'OtpController@sendOtp');
    Route::post('send-otp', 'OtpController@sendOtp');

    Route::any('verify-otp', 'OtpController@verifyOtp');

});