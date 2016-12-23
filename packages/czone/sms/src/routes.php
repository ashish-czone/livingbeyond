<?php
Route::group(['middleware' => ['']], function () {

    Route::get('send-otp', 'Czone\Sms\controllers\OtpController@sendOtp');
    Route::post('send-otp', 'Czone\Sms\controllers\OtpController@sendOtp');


});