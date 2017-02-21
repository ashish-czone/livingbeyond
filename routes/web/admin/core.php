<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

        Route::get('roles', ['as' => 'role.list', 'uses' => 'Authorization\RoleController@roleList', 'middleware' => 'can:view,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::get('role/create', ['as' => 'admin.role.create', 'uses' => 'Authorization\RoleController@create', 'middleware' => 'can:add,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::post('role/store', ['as' => 'admin.role.store', 'uses' => 'Authorization\RoleController@store', 'middleware' => 'can:add,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::post('role/delete/{role}', ['as' => 'admin.role.delete', 'uses' => 'Authorization\RoleController@destroy', 'middleware' => 'can:delete,' . \Czone\Core\Authorization\Models\Role::class . ',role']);
        Route::get('role/{role}/edit', ['as' => 'admin.role.edit', 'uses' => 'Authorization\RoleController@edit', 'middleware' => 'can:edit,' . \Czone\Core\Authorization\Models\Role::class . ',role']);
        Route::post('role/update/{role}', ['as' => 'admin.role.update', 'uses' => 'Authorization\RoleController@update', 'middleware' => 'can:edit,' . \Czone\Core\Authorization\Models\Role::class . ',role']);

        Route::get('unauthorized/{message}', ['as' => 'unauthorized.index', 'uses' => 'Authorization\ExceptionController@index']);


        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Notifications\TemplateController@index', 'middleware' => 'can:view,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::get('template/{notificationTemplate}/edit', ['as' => 'admin.template.edit', 'uses' => 'Notifications\TemplateController@edit', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::post('template/update/{notificationTemplate}', ['as' => 'admin.template.update', 'uses' => 'Notifications\TemplateController@update', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);

    });


    Route::group(['prefix' => 'admin', ['middleware' => 'adminAuth']], function()
    {

        Route::get('templates', ['as' => 'admin.templates', 'uses' =>'Notifications\TemplateController@index', 'middleware' => 'can:view,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::get('template/{notificationTemplate}/edit', ['as' => 'admin.template.edit', 'uses' => 'Notifications\TemplateController@edit', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
        Route::post('template/update/{notificationTemplate}', ['as' => 'admin.template.update', 'uses' => 'Notifications\TemplateController@update', 'middleware' => 'can:edit,'. \Czone\Core\Notifications\Models\NotificationTemplate::class]);
    });

});