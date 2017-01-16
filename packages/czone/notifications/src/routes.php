<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'api', 'middleware' => ['cors']], function()
    {

        Route::post('notifications', ['as' => 'api.notifications', 'uses' => 'NotificationController@getNotifications']);

    });

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {

        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Admin\TemplateController@index']);
        Route::get('template/{id}/edit', ['as' => 'admin.template.edit', 'uses' => 'Admin\TemplateController@edit']);
        Route::post('template/create/{id?}', ['as' => 'admin.template.store', 'uses' => 'Admin\TemplateController@store']);
    });

});