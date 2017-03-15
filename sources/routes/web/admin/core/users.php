<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin\Core\Users'], function () {

    Route::group(['prefix' => 'admin'], function () {

        Route::get('login', ['as' => 'admin.login', 'uses' => 'LoginController@index']);

        Route::post('login', ['as' => 'admin.login', 'uses' => 'LoginController@login']);
        Route::get('registration', ['as' => 'admin.registration', 'uses' => 'SignUpController@index']);
        Route::post('registration', ['as' => 'admin.registration.store', 'uses' => 'SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'UserController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'UserController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'admin.user.restPassword', 'uses' => 'ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'admin.user.restPassword.store', 'uses' => 'ResetPasswordController@reset']);


        Route::group(['middleware' => ['auth', 'adminAuth']], function () {

            Route::get('logout', ['as' => 'admin.logout', 'uses' => 'LoginController@logout']);
            Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'DashboardController@getAction']);
            //Route::get('users', ['as' => 'users.list', 'uses' => 'UserController@index']);
            Route::get('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'UserController@changePassword']);
            Route::post('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'UserController@storeChangePassword']);


            Route::get('users/{type?}', ['as' => 'admin.user.index', 'uses' => 'UserController@index', 'middleware' => 'can:view,' . \Czone\Core\Users\Models\User::class]);
            Route::get('user/{user}/edit', ['as' => 'admin.user.edit', 'uses' => 'UserController@edit', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('user/store', ['as' => 'admin.user.store', 'uses' => 'UserController@store', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class]);
            Route::post('user/delete/{user}', ['as' => 'admin.user.delete', 'uses' => 'UserController@destroy', 'middleware' => 'can:delete,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('user/update/{user}', ['as' => 'admin.user.update', 'uses' => 'UserController@update', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('search-user', ['as' => 'admin.user.search', 'uses' => 'UserController@searchUsers']);
        });

    });
});