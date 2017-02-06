<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index']);
        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'DocumentsController@store']);
        Route::post('documents/edit/{document}', ['as' => 'documents.edit', 'uses' => 'DocumentsController@edit']);
        Route::post('documents/update/{document}', ['as' => 'documents.update', 'uses' => 'DocumentsController@update']);
        Route::post('documents/delete/{document}', ['as' => 'documents.delete', 'uses' => 'DocumentsController@delete']);
    });

});