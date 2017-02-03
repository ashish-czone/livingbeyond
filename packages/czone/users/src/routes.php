<?php
Route::group(['middleware' => ['web']], function () {


    Route::get('login', ['as' => 'login', 'uses' => 'LoginController@index']);
    Route::post('login', ['as' => 'login.store', 'uses' => 'LoginController@login']);
    Route::get('registration', ['as' => 'registration', 'uses' => 'SignUpController@index']);
    Route::post('registration', ['as' => 'registration.store', 'uses' => 'SignUpController@store']);
    Route::get('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'UsersController@forgotPassword']);
    Route::post('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'UsersController@sendResetLinkEmail']);
    Route::get('password/reset/{token?}', ['as' => 'user.restPassword', 'uses' => 'ResetPasswordController@showResetForm']);
    Route::post('password/reset/{token?}', ['as' => 'user.restPassword.store', 'uses' => 'ResetPasswordController@reset']);
    Route::get('email-verification/{code}', ['as' => 'user.emailVerification', 'uses' => 'SignUpController@verifyEmail']);
    Route::post('mobile-verification', ['as' => 'user.mobileVerification', 'uses' => 'SignUpController@verifyMobile']);


    Route::group(['middleware' => ['auth']], function () {

        Route::get('logout', ['as' => 'logout', 'uses' => 'LoginController@logout']);
        Route::get('users', ['as' => 'users.list', 'uses' => 'UsersController@index']);
        Route::get('change-password', ['as' => 'changePassword', 'uses' => 'UsersController@changePassword']);
        Route::post('change-password', ['as' => 'changePassword.store', 'uses' => 'UsersController@storeChangePassword']);
        Route::get('my-profile', ['as' => 'myProfile', 'uses' => 'ProfileController@index']);
        Route::get('update-profile', ['as' => 'myProfile.edit', 'uses' => 'ProfileController@edit']);
        Route::post('update-profile', ['as' => 'myProfile.update', 'uses' => 'ProfileController@update']);
        Route::post('delete-avatar', ['as' => 'myProfile.avatar.delete', 'uses' => 'ProfileController@deleteImage']);


    });

    Route::group(['prefix' => 'admin'], function()
    {

        Route::get('login', ['as' => 'admin.login', 'uses' => 'Admin\LoginController@index']);

        Route::post('login', ['as' => 'admin.login', 'uses' => 'Admin\LoginController@login']);
        Route::get('registration', ['as' => 'admin.registration', 'uses' => 'Admin\SignUpController@index']);
        Route::post('registration', ['as' => 'admin.registration.store', 'uses' => 'Admin\SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'UsersController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'admin.user.restPassword', 'uses' => 'ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'admin.user.restPassword.store', 'uses' => 'ResetPasswordController@reset']);


        Route::group(['middleware' => ['auth', 'adminAuth']], function () {

            Route::get('logout', ['as' => 'admin.logout', 'uses' => 'Admin\LoginController@logout']);
            Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Admin\DashboardController@getAction']);
            //Route::get('users', ['as' => 'users.list', 'uses' => 'UsersController@index']);
            Route::get('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'UsersController@changePassword']);
            Route::post('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'UsersController@storeChangePassword']);


            Route::get('users/{type?}', ['as' => 'admin.user.index', 'uses' => 'Admin\UserController@index', 'middleware' => 'can:view,'.\Czone\Users\Models\User::class]);
            Route::get('user/{user}/edit', ['as' => 'admin.user.edit', 'uses' => 'Admin\UserController@edit', 'middleware' => 'can:edit,'.\Czone\Users\Models\User::class.',user']);
            Route::post('user/store', ['as' => 'admin.user.store', 'uses' => 'Admin\UserController@store', 'middleware' => 'can:edit,'.\Czone\Users\Models\User::class]);
            Route::post('user/delete/{user}', ['as' => 'admin.user.delete', 'uses' => 'Admin\UserController@destroy', 'middleware' => 'can:delete,'.\Czone\Users\Models\User::class.',user']);
            Route::post('user/update/{user}', ['as' => 'admin.user.update', 'uses' => 'Admin\UserController@update', 'middleware' => 'can:edit,'.\Czone\Users\Models\User::class.',user']);
            Route::post('search-user', ['as' => 'admin.user.search', 'uses' => 'Admin\UserController@searchUsers']);
        });

    });



    Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
    {
        Route::post('logout', ['as' => 'api.logout', 'uses' => 'LoginController@logout']);
        Route::get('registration', ['as' => 'api.registration', 'uses' => 'SignUpController@index']);
        Route::post('registration', ['as' => 'api.registration.store', 'uses' => 'SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'UsersController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'api.user.restPassword', 'uses' => 'ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'api.user.restPassword.store', 'uses' => 'ResetPasswordController@reset']);
        Route::post('forgot-password', ['as' => 'api.forgotPassword', 'uses' => 'ResetPasswordController@sendForgotPasswordOtp']);

        Route::any('verify-otp', 'ResetPasswordController.php@verifyOtp');
        Route::post('user/update/{user}', ['as' => 'api.deviceToken.store', 'uses' => 'UsersController@update']);

    });


    Route::group(['middleware' => ['auth']], function () {

        Route::get('welcome', ['as' => 'welcome', 'uses' => 'WelcomeController@getAction']);
        Route::get('users', ['as' => 'users.list', 'uses' => 'UsersController@index']);
        Route::get('user/change-password', ['as' => 'changePassword', 'uses' => 'UsersController@changePassword']);
        Route::post('user/change-password', ['as' => 'changePassword', 'uses' => 'UsersController@storeChangePassword']);

    });

});