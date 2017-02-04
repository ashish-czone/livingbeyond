<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'adminAuth']], function(){

        Route::get('projects', ['as' => 'admin.projects', 'uses' => 'Admin\ProjectController@index']);
    });

});r