<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {
        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Core\Notifications\TemplateController@index']);
        Route::get('template/{notificationTemplate}/edit', ['as' => 'admin.template.edit', 'uses' => 'Core\Notifications\TemplateController@edit']);
        Route::post('template/update/{notificationTemplate}', ['as' => 'admin.template.update', 'uses' => 'Core\Notifications\TemplateController@update']);
    });

});