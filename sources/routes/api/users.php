<?php

Route::group(['middleware' => ['cors'], 'namespace' => 'Frontend\Core\Users'], function()
{
    Route::post('logout', ['as' => 'api.logout', 'uses' => 'LoginController@logout']);
    Route::get('registration', ['as' => 'api.registration', 'uses' => 'SignUpController@index']);
    Route::post('registration', ['as' => 'api.registration.store', 'uses' => 'SignUpController@store']);
    Route::get('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'UsersController@forgotPassword']);
    Route::post('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'UsersController@sendResetLinkEmail']);
    Route::get('password/reset/{token?}', ['as' => 'api.user.restPassword', 'uses' => 'ResetPasswordController@showResetForm']);
    Route::post('password/reset/{token?}', ['as' => 'api.user.restPassword.store', 'uses' => 'ResetPasswordController@reset']);
    Route::post('forgot-password', ['as' => 'api.forgotPassword', 'uses' => 'ResetPasswordController@sendForgotPasswordOtp']);

    Route::any('verify-otp', ['as' => 'api.verifyotp', 'uses' => 'ResetPasswordController@verifyOtp']);
    Route::post('user/update/{user}', ['as' => 'api.deviceToken.store', 'uses' => 'UsersController@update']);

    //------------------------  AUTH URLS
    //Route::group(['middleware'  =>  ['auth']], function (){

        Route::post('user/store_device_token/{user}/{token}', ['as'=>'user.store_device_token', 'uses'=>'UsersController@storeDeviceToken']);

    //});
//------------------------  AUTH URLS
});