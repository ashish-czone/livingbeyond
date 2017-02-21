<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {


    Route::get('login', ['as' => 'login', 'uses' => 'Users\LoginController@index']);
    Route::post('login', ['as' => 'login.store', 'uses' => 'Users\LoginController@login']);
    Route::get('registration', ['as' => 'registration', 'uses' => 'Users\SignUpController@index']);
    Route::post('registration', ['as' => 'registration.store', 'uses' => 'Users\SignUpController@store']);
    Route::get('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'Users\UsersController@forgotPassword']);
    Route::post('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'Users\UsersController@storeForgotPassword']);
    Route::get('password/reset/{code}', ['as' => 'user.resetPassword', 'uses' => 'Users\ResetPasswordController@resetPassword']);
    Route::post('password/reset', ['as' => 'user.resetPassword.store', 'uses' => 'Users\ResetPasswordController@reset']);
    Route::get('email-verification/{code}', ['as' => 'user.emailVerification', 'uses' => 'Users\SignUpController@verifyEmail']);
    Route::post('mobile-verification', ['as' => 'user.mobileVerification', 'uses' => 'Users\SignUpController@verifyMobile']);


    Route::group(['middleware' => ['auth']], function () {

        Route::get('logout', ['as' => 'logout', 'uses' => 'Users\LoginController@logout']);
        Route::get('change-password', ['as' => 'changePassword', 'uses' => 'Users\UsersController@changePassword']);
        Route::post('change-password', ['as' => 'changePassword.store', 'uses' => 'Users\UsersController@storeChangePassword']);
        Route::get('my-profile', ['as' => 'myProfile', 'uses' => 'Users\ProfileController@index']);
        Route::get('update-profile', ['as' => 'myProfile.edit', 'uses' => 'Users\ProfileController@edit']);
        Route::post('update-profile', ['as' => 'myProfile.update', 'uses' => 'Users\ProfileController@update']);
        Route::post('delete-avatar', ['as' => 'myProfile.avatar.delete', 'uses' => 'Users\ProfileController@deleteImage']);


    });


});
