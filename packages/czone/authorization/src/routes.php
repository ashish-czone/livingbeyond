<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('roles', ['as' => 'role.list', 'uses' => 'Admin\RoleController@roleList', 'middleware' => 'can:view,'.\Czone\Authorization\Models\Role::class]);
        Route::get('role/create', ['as' => 'admin.role.create', 'uses' => 'Admin\RoleController@create', 'middleware' => 'can:add,'.\Czone\Authorization\Models\Role::class]);
        Route::post('role/create/{role_id?}', ['as' => 'admin.role.store', 'uses' => 'Admin\RoleController@store', 'middleware' => 'can:add,'.\Czone\Authorization\Models\Role::class.',role_id']);
        Route::post('role/delete/{role_id}', ['as' => 'admin.role.delete', 'uses' => 'Admin\RoleController@destroy', 'middleware' => 'can:delete,'.\Czone\Authorization\Models\Role::class.',role_id']);
        Route::get('role/{id}/edit', ['as' => 'admin.role.edit', 'uses' => 'Admin\RoleController@edit', 'middleware' => 'can:edit,'.\Czone\Authorization\Models\Role::class.',role_id']);

        Route::get('unauthorized/{message}', ['as' => 'unauthorized.index', 'uses' => 'Admin\ExceptionController@index']);
    });

});