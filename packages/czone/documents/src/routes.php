<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index']);
        Route::post('documents\create', ['as' => 'documents.create', 'uses' => 'DocumentsController@create']);
    });

});