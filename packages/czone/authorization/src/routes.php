<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('roles', ['as' => 'role.list', 'uses' => 'czone\authorization\controllers\admin\RoleController@roleList']);
        Route::get('role/create', ['as' => 'role.create', 'uses' => 'czone\authorization\controllers\admin\RoleController@create']);
        Route::post('role/create/{role_id?}', ['as' => 'role.store', 'uses' => 'czone\authorization\controllers\admin\RoleController@store']);
        Route::get('role/delete/{role_id}', ['as' => 'role.delete', 'uses' => 'czone\authorization\controllers\admin\RoleController@destroy']);
        Route::get('role/{id}/edit', ['as' => 'role.edit', 'uses' => 'czone\authorization\controllers\admin\RoleController@edit']);

        Route::get('permissions', ['as' => 'permission.list', 'uses' => 'czone\authorization\controllers\admin\PermissionController@permissionList']);
        Route::get('permission/create', ['as' => 'permission.create', 'uses' => 'czone\authorization\controllers\admin\PermissionController@create']);
        Route::post('permission/create/{id?}', ['as' => 'permission.store', 'uses' => 'czone\authorization\controllers\admin\PermissionController@store']);
        Route::get('permission/delete/{id}', ['as' => 'permission.delete', 'uses' => 'czone\authorization\controllers\admin\PermissionController@destroy']);
        Route::get('permission/{id}/edit', ['as' => 'permission.edit', 'uses' => 'czone\authorization\controllers\admin\PermissionController@edit']);


        Route::get('groups', ['as' => 'permissionGroup.list', 'uses' => 'czone\authorization\controllers\admin\PermissionGroupController@permissionGroupList']);
        Route::get('group/create/', ['as' => 'permissionGroup.create', 'uses' => 'czone\authorization\controllers\admin\PermissionGroupController@create']);
        Route::post('group/create/{id?}', ['as' => 'permissionGroup.store', 'uses' => 'czone\authorization\controllers\admin\PermissionGroupController@store']);
        Route::get('group/delete/{id}', ['as' => 'permissionGroup.delete', 'uses' => 'czone\authorization\controllers\admin\PermissionGroupController@destroy']);
        Route::get('group/{id}/edit', ['as' => 'permissionGroup.edit', 'uses' => 'czone\authorization\controllers\admin\PermissionGroupController@edit']);


        Route::get('role_permissions/create', ['as' => 'rolePermission.list', 'uses' => 'czone\authorization\controllers\admin\RolePermissionController@create']);
        Route::get('role_permissions', ['as' => 'rolePermissions', 'uses' => 'czone\authorization\controllers\admin\RolePermissionController@rolePermissionList']);
        Route::get('role_permissions/create/{id?}', ['as' => 'rolePermission.create', 'uses' => 'czone\authorization\controllers\admin\RolePermissionController@create']);
        Route::post('role_permissions/create/{id?}', ['as' => 'rolePermission.store', 'uses' => 'czone\authorization\controllers\admin\RolePermissionController@store']);
        Route::get('role_permissions/delete/{id}', ['as' => 'rolePermission.delete', 'uses' => 'czone\authorization\controllers\admin\RolePermissionController@destroy']);


        Route::get('user_roles', ['as' => 'userRoles.list', 'uses' => 'czone\authorization\controllers\admin\UserRolesController@UserRolesList']);
        Route::get('user_roles/create/{id?}', ['as' => 'userRoles.create', 'uses' => 'czone\authorization\controllers\admin\UserRolesController@create']);
        Route::post('user_roles/create/{id?}', ['as' => 'userRoles.store', 'uses' => 'czone\authorization\controllers\admin\UserRolesController@store']);
        Route::get('user_roles/delete/{id}', ['as' => 'userRoles.delete', 'uses' => 'czone\authorization\controllers\admin\UserRolesController@destroy']);
    });

});