<?php

        Route::group(['middleware' => ['web']], function(){

            Route::group(['middleware' => ['auth']], function (){

               Route::get('finclosure', ['as' => 'finclosure.index', 'uses' => 'Beyond\Finclosure\FinclosureController@index']);

            }); // end of middleware auth
        }); // end of middleware web