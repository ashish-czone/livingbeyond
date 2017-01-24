<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
    {

        Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'NotificationController@getNotifications']);

    });

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {

        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Admin\TemplateController@index', 'middleware' => 'can:view,'.\Czone\Notifications\Models\NotificationTemplate::class]);
        Route::get('template/{id}/edit', ['as' => 'admin.template.edit', 'uses' => 'Admin\TemplateController@edit', 'middleware' => 'can:edit,'.\Czone\Notifications\Models\NotificationTemplate::class]);
        Route::post('template/create/{id?}', ['as' => 'admin.template.store', 'uses' => 'Admin\TemplateController@store', 'middleware' => 'can:edit,'.\Czone\Notifications\Models\NotificationTemplate::class]);
    });

});