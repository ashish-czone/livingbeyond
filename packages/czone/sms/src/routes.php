<?php


    Route::get('send-otp', 'Czone\Sms\Controllers\OtpController@sendOtp');
    Route::post('send-otp', 'Czone\Sms\Controllers\OtpController@sendOtp');

