<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin'], function () {

        Route::get('login', ['as' => 'admin.login', 'uses' => 'Core\Users\LoginController@index']);

        Route::post('login', ['as' => 'admin.login', 'uses' => 'Core\Users\LoginController@login']);
        Route::get('registration', ['as' => 'admin.registration', 'uses' => 'Core\Users\SignUpController@index']);
        Route::post('registration', ['as' => 'admin.registration.store', 'uses' => 'Core\Users\SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'Core\Users\UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'Core\Users\UsersController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'admin.user.restPassword', 'uses' => 'Core\Users\ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'admin.user.restPassword.store', 'uses' => 'Core\Users\ResetPasswordController@reset']);


        Route::group(['middleware' => ['auth', 'adminAuth']], function () {

            Route::get('logout', ['as' => 'admin.logout', 'uses' => 'Core\Users\LoginController@logout']);
            Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Core\Users\DashboardController@getAction']);
            //Route::get('users', ['as' => 'users.list', 'uses' => 'UsersController@index']);
            Route::get('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'Core\Users\UsersController@changePassword']);
            Route::post('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'Core\Users\UsersController@storeChangePassword']);


            Route::get('users/{type?}', ['as' => 'admin.user.index', 'uses' => 'Core\Users\UserController@index', 'middleware' => 'can:view,' . \Czone\Core\Users\Models\User::class]);
            Route::get('user/{user}/edit', ['as' => 'admin.user.edit', 'uses' => 'Core\Users\UserController@edit', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('user/store', ['as' => 'admin.user.store', 'uses' => 'Core\Users\UserController@store', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class]);
            Route::post('user/delete/{user}', ['as' => 'admin.user.delete', 'uses' => 'Core\Users\UserController@destroy', 'middleware' => 'can:delete,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('user/update/{user}', ['as' => 'admin.user.update', 'uses' => 'Core\Users\UserController@update', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('search-user', ['as' => 'admin.user.search', 'uses' => 'Core\Users\UserController@searchUsers']);
        });

    });
});