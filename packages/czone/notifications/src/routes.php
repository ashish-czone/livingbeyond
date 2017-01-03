<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{

    Route::post('notifications', 'Czone\Notifications\Controllers\NotificationController@getNotifications');

});