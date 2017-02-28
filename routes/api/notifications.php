<?php

Route::group(['middleware' => ['web'],  'namespace' => 'Frontend\Core\Notifications'], function () {

    Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
    {
        Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'NotificationController@getNotifications']);
    });
});