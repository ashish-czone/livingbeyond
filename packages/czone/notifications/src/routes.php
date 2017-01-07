<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{

    Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'NotificationController@getNotifications']);

});