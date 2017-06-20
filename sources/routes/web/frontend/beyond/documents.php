<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth', 'shareDocument']], function () {

        //  URLS TO MANAGE FRONTEND

        Route::get('documents', ['as' => 'documents', 'uses' => 'Beyond\Documents\DocumentsController@index']);

        Route::get('documents/fetch', ['as' => 'documents.fetch', 'uses' => 'Beyond\Documents\DocumentsController@fetch']);

        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'Beyond\Documents\DocumentsController@store', 'middleware' => 'can:add,'.\Beyond\Documents\Models\Document::class]);

        Route::get('documents/edit/{document}', ['as' => 'documents.edit', 'uses' => 'Beyond\Documents\DocumentsController@edit', 'middleware' => 'can:edit,'.\Beyond\Documents\Models\Document::class.',document']);

        Route::post('documents/update/{document}', ['as' => 'documents.update', 'uses' => 'Beyond\Documents\DocumentsController@update', 'middleware' => 'can:edit,'.\Beyond\Documents\Models\Document::class.',document']);

        Route::post('documents/delete/{document}', ['as' => 'documents.delete', 'uses' => 'Beyond\Documents\DocumentsController@delete', 'middleware' => 'can:delete,'.\Beyond\Documents\Models\Document::class.',document']);

        Route::post('documents/share/{document}', ['as' => 'documents.share', 'uses' => 'Beyond\Documents\DocumentsController@share', 'middleware'=>'can:share,'.\Beyond\Documents\Models\Document::class.',document']);

        Route::post('documents/download/{document}', ['as' => 'documents.download', 'uses' => 'Beyond\Documents\DocumentsController@download', 'middleware'=>'can:share,'.\Beyond\Documents\Models\Document::class.',document']);


    });

});

