<?php

        Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

            Route::group(['middleware' => ['auth']], function (){

               Route::get('finclosure', ['as' => 'finclosure.index', 'uses' => 'Beyond\Finclosure\FinclosureController@index']);

               Route::post('finclosure/store', ['as' => 'finclosure.save', 'uses' => 'Beyond\Finclosure\FinclosureController@saveFinclosure']);

                Route::get('finclosure/list_accounts', ['as' => 'finclosure.list_accounts', 'uses' => 'Beyond\Finclosure\FinclosureController@list_accounts']);

            }); // end of middleware auth
        }); // end of middleware web