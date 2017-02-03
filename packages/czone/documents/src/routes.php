<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index']);
        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'DocumentsController@store']);
    });

});