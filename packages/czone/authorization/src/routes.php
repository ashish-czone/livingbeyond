<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('roles', ['as' => 'role.list', 'uses' => 'Admin\RoleController@roleList']);
        Route::get('role/create', ['as' => 'role.create', 'uses' => 'Admin\RoleController@create']);
        Route::post('role/create/{role_id?}', ['as' => 'role.store', 'uses' => 'Admin\RoleController@store']);
        Route::get('role/delete/{role_id}', ['as' => 'role.delete', 'uses' => 'Admin\RoleController@destroy']);
        Route::get('role/{id}/edit', ['as' => 'role.edit', 'uses' => 'Admin\RoleController@edit']);

        Route::get('permissions', ['as' => 'permission.list', 'uses' => 'Admin\PermissionController@permissionList']);
        Route::get('permission/create', ['as' => 'permission.create', 'uses' => 'Admin\PermissionController@create']);
        Route::post('permission/create/{id?}', ['as' => 'permission.store', 'uses' => 'Admin\PermissionController@store']);
        Route::get('permission/delete/{id}', ['as' => 'permission.delete', 'uses' => 'Admin\PermissionController@destroy']);
        Route::get('permission/{id}/edit', ['as' => 'permission.edit', 'uses' => 'Admin\PermissionController@edit']);


        Route::get('groups', ['as' => 'permissionGroup.list', 'uses' => 'Admin\PermissionGroupController@permissionGroupList']);
        Route::get('group/create/', ['as' => 'permissionGroup.create', 'uses' => 'Admin\PermissionGroupController@create']);
        Route::post('group/create/{id?}', ['as' => 'permissionGroup.store', 'uses' => 'Admin\PermissionGroupController@store']);
        Route::get('group/delete/{id}', ['as' => 'permissionGroup.delete', 'uses' => 'Admin\PermissionGroupController@destroy']);
        Route::get('group/{id}/edit', ['as' => 'permissionGroup.edit', 'uses' => 'Admin\PermissionGroupController@edit']);


        Route::get('role_permissions/create', ['as' => 'rolePermission.list', 'uses' => 'Admin\RolePermissionController@create']);
        Route::get('role_permissions', ['as' => 'rolePermissions', 'uses' => 'Admin\RolePermissionController@rolePermissionList']);
        Route::get('role_permissions/create/{id?}', ['as' => 'rolePermission.create', 'uses' => 'Admin\RolePermissionController@create']);
        Route::post('role_permissions/create/{id?}', ['as' => 'rolePermission.store', 'uses' => 'Admin\RolePermissionController@store']);
        Route::get('role_permissions/delete/{id}', ['as' => 'rolePermission.delete', 'uses' => 'Admin\RolePermissionController@destroy']);


        Route::get('user_roles', ['as' => 'userRoles.list', 'uses' => 'Admin\UserRolesController@UserRolesList']);
        Route::get('user_roles/create/{id?}', ['as' => 'userRoles.create', 'uses' => 'Admin\UserRolesController@create']);
        Route::post('user_roles/create/{id?}', ['as' => 'userRoles.store', 'uses' => 'Admin\UserRolesController@store']);
        Route::get('user_roles/delete/{id}', ['as' => 'userRoles.delete', 'uses' => 'Admin\UserRolesController@destroy']);

        Route::get('unauthorized/{message?}', ['as' => 'unauthorized.index', 'uses' => 'Admin\ExceptionController@index']);
    });

});