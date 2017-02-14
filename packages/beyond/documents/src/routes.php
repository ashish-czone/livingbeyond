<?php

Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {

        //  URLS TO MANAGE FRONTEND

        /*
         * frontend user is not assigned to any user group thats why middleware, permissions are not getting used
         * although its ready for use
         *
         * */

        Route::get('documents', ['as' => 'documents', 'uses' => 'DocumentsController@index']);

        Route::post('documents/store', ['as' => 'documents.store', 'uses' => 'DocumentsController@store']);

        Route::get('documents/edit/{document}', ['as' => 'documents.edit', 'uses' => 'DocumentsController@edit']);

        Route::post('documents/update/{document}', ['as' => 'documents.update', 'uses' => 'DocumentsController@update']);

        Route::post('documents/delete/{document}', ['as' => 'documents.delete', 'uses' => 'DocumentsController@delete']);

        //   URLS TO MANAGE ADMIN

        Route::group(['prefix'=>'admin'],function(){

            Route::get('documents',['as'            =>  'admin.documents.index',
                                    'uses'          =>  'Admin\DocumentsController@index',
                                    'middleware'    =>  'can:view,'.\Beyond\Documents\Models\Document::class
                                    ]
            );

            Route::post('documents/store', ['as'            => 'admin.documents.store',
                                            'uses'          => 'Admin\DocumentsController@store',
                                            'middleware'    => 'can:add,'.\Beyond\Documents\Models\Document::class
                                            ]
            );

            Route::get('documents/edit/{document}', ['as'            => 'admin.documents.edit',
                                                    'uses'          => 'Admin\DocumentsController@edit',
                    'middleware'    => 'can:edit,'.\Beyond\Documents\Models\Document::class.',document'
                                                    ]
            );

            Route::post('documents/update/{document}', ['as'            => 'admin.documents.update',
                                                        'uses'          => 'Admin\DocumentsController@update',
                    'middleware'    => 'can:edit,'.\Beyond\Documents\Models\Document::class.',document'
                                                        ]
            );

            Route::post('documents/delete/{document}', ['as'            => 'admin.documents.destroy',
                                                        'uses'          => 'Admin\DocumentsController@destroy',
                    'middleware'    => 'can:delete,'.\Beyond\Documents\Models\Document::class.',document'
                                                     ]
            );

        });

    });



});