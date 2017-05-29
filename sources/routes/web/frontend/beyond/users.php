<?php

    Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

        Route::get('generate_epilogue/', ['as'    =>  'user.generate_epilogue', 'uses'    => 'Beyond\Users\EpilogueController@index']);

        Route::get('download_epilogue/', ['as'    =>  'user.download_epilogue', 'uses'    => 'Beyond\Users\EpilogueController@download']);

        Route::group(['middleware' => ['auth', 'shareDocument']], function(){

            Route::get('user/details', ['as'=>'user.index', 'uses'=>'Beyond\Users\UsersController@index']);

            Route::post('user/store', ['as'=>'user.store', 'uses'=>'Beyond\Users\UsersController@store', 'middleware' => 'can:add,'.\Beyond\Users\Models\Confidant::class]);

            //Route::get('user/edit/{user_id}', ['as'=>'user.edit', 'uses'=>'UsersController@edit']);

            //Route::post('user/update/{user_id}', ['as'=>'user.update', 'uses'=>'UsersController@update']);

            //Route::post('user/delete', ['as'=>'user.delete', 'uses'=>'Beyond\Users\UsersController@delete']);

        });
    });