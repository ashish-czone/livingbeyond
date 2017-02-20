<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::group(['middleware' => ['auth']], function () {

        //  URLS TO MANAGE FRONTEND

        /*
         * frontend user is not assigned to any user group thats why middleware, permissions are not getting used
         * although its ready for use
         *
         * */

        Route::get('documents', ['as' => 'documents', 'uses' => 'Beyond\Documents\DocumentsController@index']);

        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'Beyond\Documents\DocumentsController@store']);

        Route::get('documents/edit/{document}', ['as' => 'documents.edit', 'uses' => 'Beyond\Documents\DocumentsController@edit']);

        Route::post('documents/update/{document}', ['as' => 'documents.update', 'uses' => 'Beyond\Documents\DocumentsController@update']);

        Route::post('documents/delete/{document}', ['as' => 'documents.delete', 'uses' => 'Beyond\Documents\DocumentsController@delete']);

        //   URLS TO MANAGE ADMIN



    });



});


Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':admin'], 'namespace' => 'admin'], function () {

    Route::group(['middleware' => ['auth']], function () {
        Route::group(['prefix'=>'admin'],function(){

            Route::get('documents',['as'            =>  'admin.documents.index',
                    'uses'          =>  'Beyond\Documents\DocumentsController@index',
                    'middleware'    =>  'can:view,'.\Beyond\Documents\Models\Document::class
                ]
            );

            Route::post('documents/store', ['as'            => 'admin.documents.store',
                    'uses'          => 'Beyond\Documents\DocumentsController@store',
                    'middleware'    => 'can:add,'.\Beyond\Documents\Models\Document::class
                ]
            );

            Route::get('documents/edit/{document}', ['as'            => 'admin.documents.edit',
                    'uses'          => 'Beyond\Documents\DocumentsController@edit',
                    'middleware'    => 'can:edit,'.\Beyond\Documents\Models\Document::class.',document'
                ]
            );

            Route::post('documents/update/{document}', ['as'            => 'admin.documents.update',
                    'uses'          => 'Beyond\Documents\DocumentsController@update',
                    'middleware'    => 'can:edit,'.\Beyond\Documents\Models\Document::class.',document'
                ]
            );

            Route::post('documents/delete/{document}', ['as'            => 'admin.documents.destroy',
                    'uses'          => 'Beyond\Documents\DocumentsController@destroy',
                    'middleware'    => 'can:delete,'.\Beyond\Documents\Models\Document::class.',document'
                ]
            );

        });
    });
});
