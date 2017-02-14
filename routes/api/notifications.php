<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
    {
        Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'Notifications\NotificationController@getNotifications']);
    });
});