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

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin'], function () {

        Route::get('login', ['as' => 'admin.login', 'uses' => 'Users\LoginController@index']);

        Route::post('login', ['as' => 'admin.login', 'uses' => 'Users\LoginController@login']);
        Route::get('registration', ['as' => 'admin.registration', 'uses' => 'Users\SignUpController@index']);
        Route::post('registration', ['as' => 'admin.registration.store', 'uses' => 'Users\SignUpController@store']);
        Route::get('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'Users\UsersController@forgotPassword']);
        Route::post('user/forgot_password', ['as' => 'admin.user.forgotPassword', 'uses' => 'Users\UsersController@sendResetLinkEmail']);
        Route::get('password/reset/{token?}', ['as' => 'admin.user.restPassword', 'uses' => 'Users\ResetPasswordController@showResetForm']);
        Route::post('password/reset/{token?}', ['as' => 'admin.user.restPassword.store', 'uses' => 'Users\ResetPasswordController@reset']);


        Route::group(['middleware' => ['auth', 'adminAuth']], function () {

            Route::get('logout', ['as' => 'admin.logout', 'uses' => 'Users\LoginController@logout']);
            Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Users\DashboardController@getAction']);
            //Route::get('users', ['as' => 'users.list', 'uses' => 'UsersController@index']);
            Route::get('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'Users\UsersController@changePassword']);
            Route::post('user/change-password', ['as' => 'admin.changePassword', 'uses' => 'Users\UsersController@storeChangePassword']);


            Route::get('users/{type?}', ['as' => 'admin.user.index', 'uses' => 'Users\UserController@index', 'middleware' => 'can:view,' . \Czone\Core\Users\Models\User::class]);
            Route::get('user/{user}/edit', ['as' => 'admin.user.edit', 'uses' => 'Users\UserController@edit', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('user/store', ['as' => 'admin.user.store', 'uses' => 'Users\UserController@store', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class]);
            Route::post('user/delete/{user}', ['as' => 'admin.user.delete', 'uses' => 'Users\UserController@destroy', 'middleware' => 'can:delete,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('user/update/{user}', ['as' => 'admin.user.update', 'uses' => 'Users\UserController@update', 'middleware' => 'can:edit,' . \Czone\Core\Users\Models\User::class . ',user']);
            Route::post('search-user', ['as' => 'admin.user.search', 'uses' => 'Users\UserController@searchUsers']);
        });

    });
});