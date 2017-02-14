<?php

    Route::group(['middleware' => ['web']], function(){

        Route::group(['middleware' => ['auth']], function(){

            Route::get('user', ['as'=>'user.index', 'uses'=>'UsersController@index']);

            Route::post('user/store', ['as'=>'user.store', 'uses'=>'UsersController@store']);

            //Route::get('user/edit/{user_id}', ['as'=>'user.edit', 'uses'=>'UsersController@edit']);

            //Route::post('user/update/{user_id}', ['as'=>'user.update', 'uses'=>'UsersController@update']);

            Route::post('user/delete', ['as'=>'user.delete', 'uses'=>'UsersController@delete']);

        });
    });