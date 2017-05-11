<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware'  =>  ['guest']],function (){
        Route::get('login', ['as' => 'login', 'uses' => 'Core\Users\LoginController@index']);
        Route::post('login', ['as' => 'login.store', 'uses' => 'Core\Users\LoginController@login']);
        Route::get('registration', ['as' => 'registration', 'uses' => 'Core\Users\SignUpController@index']);
        Route::post('registration', ['as' => 'registration.store', 'uses' => 'Core\Users\SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'Core\Users\UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'Core\Users\UsersController@storeForgotPassword']);

        Route::get('user/resend_verification/{email}', ['as' => 'user.resendVerification', 'uses' => 'Core\Users\SignUpController@resendVerification']);

        Route::get('user/resend_otp/{code}', ['as' => 'user.resendOtp', 'uses' => 'Core\Users\SignUpController@resendOtp']);

        Route::get('password/reset/{code}', ['as' => 'user.resetPassword', 'uses' => 'Core\Users\ResetPasswordController@resetPassword']);
        Route::post('password/reset', ['as' => 'user.resetPassword.store', 'uses' => 'Core\Users\ResetPasswordController@reset']);
        Route::get('email-verification/{code}', ['as' => 'user.emailVerification', 'uses' => 'Core\Users\SignUpController@verifyEmail']);
        Route::post('mobile-verification', ['as' => 'user.mobileVerification', 'uses' => 'Core\Users\SignUpController@verifyMobile']);
    });


    Route::get('generate_epilogue/{user}', ['as'    =>  'user.generate_epilogue', 'uses'    => 'Core\Users\EpilogueController@index']);

//------------------------  AUTH URLS
    Route::group(['middleware' => ['auth', 'shareDocument']], function () {

        Route::get('logout', ['as' => 'logout', 'uses' => 'Core\Users\LoginController@logout']);
        Route::get('change-password', ['as' => 'changePassword', 'uses' => 'Core\Users\UsersController@changePassword']);
        Route::post('change-password', ['as' => 'changePassword.store', 'uses' => 'Core\Users\UsersController@storeChangePassword']);
        Route::get('my-profile', ['as' => 'myProfile', 'uses' => 'Core\Users\ProfileController@index']);
        Route::get('update-profile', ['as' => 'myProfile.edit', 'uses' => 'Core\Users\ProfileController@edit']);
        Route::post('update-profile', ['as' => 'myProfile.update', 'uses' => 'Core\Users\ProfileController@update']);
        Route::post('delete-avatar', ['as' => 'myProfile.avatar.delete', 'uses' => 'Core\Users\ProfileController@deleteImage']);

    });


});
