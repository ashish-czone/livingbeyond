<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

        Route::get('roles', ['as' => 'role.list', 'uses' => 'Authorization\Admin\RoleController@roleList', 'middleware' => 'can:view,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::get('role/create', ['as' => 'admin.role.create', 'uses' => 'Authorization\Admin\RoleController@create', 'middleware' => 'can:add,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::post('role/store', ['as' => 'admin.role.store', 'uses' => 'Authorization\Admin\RoleController@store', 'middleware' => 'can:add,' . \Czone\Core\Authorization\Models\Role::class]);
        Route::post('role/delete/{role}', ['as' => 'admin.role.delete', 'uses' => 'Authorization\Admin\RoleController@destroy', 'middleware' => 'can:delete,' . \Czone\Core\Authorization\Models\Role::class . ',role']);
        Route::get('role/{role}/edit', ['as' => 'admin.role.edit', 'uses' => 'Authorization\Admin\RoleController@edit', 'middleware' => 'can:edit,' . \Czone\Core\Authorization\Models\Role::class . ',role']);
        Route::post('role/update/{role}', ['as' => 'admin.role.update', 'uses' => 'Authorization\Admin\RoleController@update', 'middleware' => 'can:edit,' . \Czone\Core\Authorization\Models\Role::class . ',role']);

        Route::get('unauthorized/{message}', ['as' => 'unauthorized.index', 'uses' => 'Authorization\Admin\ExceptionController@index']);
    });

});