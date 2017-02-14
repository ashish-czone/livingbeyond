<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{
    Route::post('logout', ['as' => 'api.logout', 'uses' => 'Users\LoginController@logout']);
    Route::get('registration', ['as' => 'api.registration', 'uses' => 'Users\SignUpController@index']);
    Route::post('registration', ['as' => 'api.registration.store', 'uses' => 'Users\SignUpController@store']);
    Route::get('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'Users\UsersController@forgotPassword']);
    Route::post('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'Users\UsersController@sendResetLinkEmail']);
    Route::get('password/reset/{token?}', ['as' => 'api.user.restPassword', 'uses' => 'Users\ResetPasswordController@showResetForm']);
    Route::post('password/reset/{token?}', ['as' => 'api.user.restPassword.store', 'uses' => 'Users\ResetPasswordController@reset']);
    Route::post('forgot-password', ['as' => 'api.forgotPassword', 'uses' => 'Users\ResetPasswordController@sendForgotPasswordOtp']);

    Route::any('verify-otp', ['as' => 'api.verifyotp', 'uses' => 'Users\ResetPasswordController@verifyOtp']);
    Route::post('user/update/{user}', ['as' => 'api.deviceToken.store', 'uses' => 'Users\UsersController@update']);

});