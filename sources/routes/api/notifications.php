<?php

Route::group(['middleware' => ['web'],  'namespace' => 'Frontend\Core\Notifications'], function () {

    Route::group(['middleware' => ['cors', 'jwt.auth']], function()
    {
        Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'NotificationController@getNotifications']);
    });
});