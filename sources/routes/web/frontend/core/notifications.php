<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend', 'auth', 'shareDocument'], 'namespace' => 'Frontend'], function () {

        Route::get('notifications', ['as'   =>  'notifications', 'uses' =>  'Core\Notifications\NotificationController@index']);

    Route::get('notifications/fetch', ['as'   =>  'notifications.fetch', 'uses' =>  'Core\Notifications\NotificationController@fetch']);

});