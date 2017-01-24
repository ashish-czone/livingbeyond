<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('roles', ['as' => 'role.list', 'uses' => 'Admin\RoleController@roleList', 'middleware' => 'can:view,'.\Czone\Users\Models\User::class]);
        Route::get('role/create', ['as' => 'admin.role.create', 'uses' => 'Admin\RoleController@create']);
        Route::post('role/create/{role_id?}', ['as' => 'admin.role.store', 'uses' => 'Admin\RoleController@store']);
        Route::post('role/delete/{role_id}', ['as' => 'admin.role.delete', 'uses' => 'Admin\RoleController@destroy']);
        Route::get('role/{id}/edit', ['as' => 'admin.role.edit', 'uses' => 'Admin\RoleController@edit']);

        Route::get('unauthorized/{message}', ['as' => 'unauthorized.index', 'uses' => 'Admin\ExceptionController@index']);
    });

});