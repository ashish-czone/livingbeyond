<?php

Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
{

    Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'Czone\Notifications\Controllers\NotificationController@getNotifications']);

});