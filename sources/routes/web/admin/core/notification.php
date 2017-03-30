<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {
        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Core\Notifications\TemplateController@index', 'middleware' => 'can:view,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::get('template/{notificationTemplate}/edit', ['as' => 'admin.template.edit', 'uses' => 'Core\Notifications\TemplateController@edit', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::post('template/update/{notificationTemplate}', ['as' => 'admin.template.update', 'uses' => 'Core\Notifications\TemplateController@update', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
    });

});