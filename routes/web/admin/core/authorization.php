<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'Admin'], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

        Route::get('roles', ['as' => 'role.list', 'uses' => 'Core\Authorization\RoleController@roleList', 'middleware' => 'can:view,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::get('role/create', ['as' => 'admin.role.create', 'uses' => 'Core\Authorization\RoleController@create', 'middleware' => 'can:add,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::post('role/store', ['as' => 'admin.role.store', 'uses' => 'Core\Authorization\RoleController@store', 'middleware' => 'can:add,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::post('role/delete/{role}', ['as' => 'admin.role.delete', 'uses' => 'Core\Authorization\RoleController@destroy', 'middleware' => 'can:delete,' . \Czone\Core\Authorization\Models\Role::class . ',role']);
        Route::get('role/{role}/edit', ['as' => 'admin.role.edit', 'uses' => 'Core\Authorization\RoleController@edit', 'middleware' => 'can:edit,' . \Czone\Core\Authorization\Models\Role::class . ',role']);
        Route::post('role/update/{role}', ['as' => 'admin.role.update', 'uses' => 'Core\Authorization\RoleController@update', 'middleware' => 'can:edit,' . \Czone\Core\Authorization\Models\Role::class . ',role']);

        Route::get('unauthorized/{message}', ['as' => 'unauthorized.index', 'uses' => 'Core\Authorization\ExceptionController@index']);

    });


});