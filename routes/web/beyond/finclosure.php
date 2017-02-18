<?php

        Route::group(['middleware' => ['web']], function(){

            Route::group(['middleware' => ['auth']], function (){

               Route::get('finclosure', ['as' => 'finclosure.index', 'uses' => 'Beyond\Finclosure\FinclosureController@index']);

                Route::post('finclosure/store', ['as' => 'finclosure.save', 'uses' => 'Beyond\Finclosure\FinclosureController@saveFinclosure']);

            }); // end of middleware auth
        }); // end of middleware web