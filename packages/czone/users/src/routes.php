<?php
Route::group(['middleware' => ['web']], function () {


    Route::get('login', ['as' => 'login', 'uses' => 'czone\users\controllers\LoginController@index']);
    Route::get('logout', ['as' => 'logout', 'uses' => 'czone\users\controllers\LoginController@logout']);
    Route::post('login', ['as' => 'login', 'uses' => 'czone\users\controllers\LoginController@login']);
    Route::get('registration', ['as' => 'registration', 'uses' => 'czone\users\controllers\SignUpController@index']);
    Route::post('registration', ['as' => 'registration.store', 'uses' => 'czone\users\controllers\SignUpController@store']);
    Route::get('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'czone\users\controllers\UsersController@forgotPassword']);
    Route::post('user/forgot_password', ['as' => 'user.forgotPassword', 'uses' => 'czone\users\controllers\UsersController@sendResetLinkEmail']);
    Route::get('password/reset/{token?}', ['as' => 'user.restPassword', 'uses' => 'czone\users\controllers\ResetPasswordController@showResetForm']);
    Route::post('password/reset/{token?}', ['as' => 'user.restPassword.store', 'uses' => 'czone\users\controllers\ResetPasswordController@reset']);


    Route::group(['middleware' => ['auth']], function () {

        Route::get('logout', ['as' => 'logout', 'uses' => 'czone\users\controllers\LoginController@logout']);
        Route::get('welcome', ['as' => 'welcome', 'uses' => 'czone\users\controllers\WelcomeController@getAction']);
        Route::get('users', ['as' => 'users.list', 'uses' => 'czone\users\controllers\UsersController@index']);
        Route::get('user/change-password', ['as' => 'changePassword', 'uses' => 'czone\users\controllers\UsersController@changePassword']);
        Route::post('user/change-password', ['as' => 'changePassword', 'uses' => 'czone\users\controllers\UsersController@storeChangePassword']);




    });

    Route::group(['prefix' => 'admin'], function()
    {

        Route::get('login', ['as' => 'admin.login', 'uses' => 'czone\users\controllers\admin\LoginController@index']);

        Route::post('login', ['as' => 'admin.login', 'uses' => 'czone\users\controllers\admin\LoginController@login']);
        Route::get('registration', ['as' => 'admin.registration', 'uses' => 'czone\users\controllers\admin\SignUpController@index']);
        Route::post('registration', ['as' => 'admin.registration.store', 'uses' => 'czone\users\controllers\admin\SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'czone\users\controllers\UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'czone\users\controllers\UsersController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'admin.user.restPassword', 'uses' => 'czone\users\controllers\ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'admin.user.restPassword.store', 'uses' => 'czone\users\controllers\ResetPasswordController@reset']);


        Route::group(['middleware' => ['auth', 'adminAuth']], function () {

            Route::get('logout', ['as' => 'admin.logout', 'uses' => 'czone\users\controllers\admin\LoginController@logout']);
            Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'czone\users\controllers\Admin\DashboardController@getAction']);
            Route::get('users', ['as' => 'users.list', 'uses' => 'czone\users\controllers\UsersController@index']);
            Route::get('user/change-password', ['as' => 'changePassword', 'uses' => 'czone\users\controllers\UsersController@changePassword']);
            Route::post('user/change-password', ['as' => 'changePassword', 'uses' => 'czone\users\controllers\UsersController@storeChangePassword']);




        });

    });



    Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
    {

        Route::post('logout', ['as' => 'api.logout', 'uses' => 'czone\users\controllers\LoginController@logout']);
        Route::get('registration', ['as' => 'api.registration', 'uses' => 'czone\users\controllers\SignUpController@index']);
        Route::post('registration', ['as' => 'api.registration.store', 'uses' => 'czone\users\controllers\SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'czone\users\controllers\UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'api.user.forgotPassword', 'uses' => 'czone\users\controllers\UsersController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'api.user.restPassword', 'uses' => 'czone\users\controllers\ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'api.user.restPassword.store', 'uses' => 'czone\users\controllers\ResetPasswordController@reset']);
        Route::post('forgot-password', ['as' => 'api.forgotPassword', 'uses' => 'czone\users\controllers\ResetPasswordController@sendForgotPasswordOtp']);

    });


    Route::group(['middleware' => ['auth']], function () {

        Route::get('welcome', ['as' => 'welcome', 'uses' => 'czone\users\controllers\WelcomeController@getAction']);


            Route::get('users', ['as' => 'users.list', 'uses' => 'czone\users\controllers\UsersController@index']);
            Route::get('user/change-password', ['as' => 'changePassword', 'uses' => 'czone\users\controllers\UsersController@changePassword']);
            Route::post('user/change-password', ['as' => 'changePassword', 'uses' => 'czone\users\controllers\UsersController@storeChangePassword']);




    });

});