<?php

        Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

            Route::group(['middleware' => ['auth']], function (){

               Route::get('holding_accounts', ['as' => 'finclosure.index', 'uses' => 'Beyond\Finclosure\FinclosureController@index']);

                Route::post('holding_accounts/store', ['as' => 'finclosure.save', 'uses' => 'Beyond\Finclosure\FinclosureController@saveFinclosure']);


                Route::get('holding_accounts/edit', ['as' => 'finclosure.edit', 'uses' => 'Beyond\Finclosure\FinclosureController@editFinclosure']);

                Route::post('holding_accounts/delete', ['as' => 'finclosure.delete', 'uses' => 'Beyond\Finclosure\FinclosureController@deleteFinclosure']);

                Route::post('holding_accounts/update/', ['as' => 'finclosure.update', 'uses' => 'Beyond\Finclosure\FinclosureController@updateFinclosure']);


            }); // end of middleware auth
        }); // end of middleware web