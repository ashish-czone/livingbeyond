<?php
Route::group(['middleware' => ['web']], function () {


    Route::get('roles', ['as' => 'role.list', 'uses' => 'czone\authentication\controllers\RoleController@roleList']);
    Route::get('role/create/{role_id?}', ['as' => 'role.create', 'uses' => 'czone\authentication\controllers\RoleController@create']);
    Route::post('role/create/{role_id?}', ['as' => 'role.store', 'uses' => 'czone\authentication\controllers\RoleController@store']);
    Route::get('role/delete/{role_id}', ['as' => 'role.delete', 'uses' => 'czone\authentication\controllers\RoleController@destroy']);

    Route::get('permissions', ['as' => 'permission.list', 'uses' => 'czone\authentication\controllers\PermissionController@permissionList']);
    Route::get('permission/create/{id?}', ['as' => 'permission.create', 'uses' => 'czone\authentication\controllers\PermissionController@create']);
    Route::post('permission/create/{id?}', ['as' => 'permission.store', 'uses' => 'czone\authentication\controllers\PermissionController@store']);
    Route::get('permission/delete/{id}', ['as' => 'permission.delete', 'uses' => 'czone\authentication\controllers\PermissionController@destroy']);


    Route::get('permissions_groups', ['as' => 'permissionGroup.list', 'uses' => 'czone\authentication\controllers\PermissionGroupController@permissionGroupList']);
    Route::get('permissions_group/create/{id?}', ['as' => 'permissionGroup.create', 'uses' => 'czone\authentication\controllers\PermissionGroupController@create']);
    Route::post('permissions_group/create/{id?}', ['as' => 'permissionGroup.store', 'uses' => 'czone\authentication\controllers\PermissionGroupController@store']);
    Route::get('permissions_group/delete/{id}', ['as' => 'permissionGroup.delete', 'uses' => 'czone\authentication\controllers\PermissionGroupController@destroy']);


    Route::get('role_permissions', ['as' => 'rolePermission.list', 'uses' => 'czone\authentication\controllers\RolePermissionController@rolePermissionList']);
    Route::get('role_permissions/create/{id?}', ['as' => 'rolePermission.create', 'uses' => 'czone\authentication\controllers\RolePermissionController@create']);
    Route::post('role_permissions/create/{id?}', ['as' => 'rolePermission.store', 'uses' => 'czone\authentication\controllers\RolePermissionController@store']);
    Route::get('role_permissions/delete/{id}', ['as' => 'rolePermission.delete', 'uses' => 'czone\authentication\controllers\RolePermissionController@destroy']);


    Route::get('user_roles', ['as' => 'userRoles.list', 'uses' => 'czone\authentication\controllers\UserRolesController@UserRolesList']);
    Route::get('user_roles/create/{id?}', ['as' => 'userRoles.create', 'uses' => 'czone\authentication\controllers\UserRolesController@create']);
    Route::post('user_roles/create/{id?}', ['as' => 'userRoles.store', 'uses' => 'czone\authentication\controllers\UserRolesController@store']);
    Route::get('user_roles/delete/{id}', ['as' => 'userRoles.delete', 'uses' => 'czone\authentication\controllers\UserRolesController@destroy']);


});