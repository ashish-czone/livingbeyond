<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {

        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Notifications\Admin\TemplateController@index', 'middleware' => 'can:view,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::get('template/{notificationTemplate}/edit', ['as' => 'admin.template.edit', 'uses' => 'Notifications\Admin\TemplateController@edit', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::post('template/update/{notificationTemplate}', ['as' => 'admin.template.update', 'uses' => 'Notifications\Admin\TemplateController@update', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
    });

});