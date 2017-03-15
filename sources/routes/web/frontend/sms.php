<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function()
{

    Route::get('send-otp', 'Sms\OtpController@sendOtp');
    Route::post('send-otp', 'Sms\OtpController@sendOtp');

    Route::any('verify-otp', 'Sms\OtpController@verifyOtp');

});