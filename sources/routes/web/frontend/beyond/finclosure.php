<?php

        Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

            Route::group(['middleware' => ['auth', 'shareDocument']], function (){

               Route::get('holding_accounts', ['as' => 'finclosure.index', 'uses' => 'Beyond\Finclosure\FinclosureController@index']);

                Route::get('holding_accounts/fetch', ['as' => 'finclosure.fetch', 'uses' => 'Beyond\Finclosure\FinclosureController@fetch']);

                Route::post('holding_accounts/store', ['as' => 'finclosure.save', 'uses' => 'Beyond\Finclosure\FinclosureController@saveFinclosure', 'middleware' => 'can:add,'.\Beyond\Finclosure\Models\FinancialAccount::class]);


                Route::get('holding_accounts/edit/{financialAccount}', ['as' => 'finclosure.edit', 'uses' => 'Beyond\Finclosure\FinclosureController@editFinclosure', 'middleware' => 'can:edit,'.\Beyond\Finclosure\Models\FinancialAccount::class.',financialAccount']);

                Route::post('holding_accounts/delete/{financialAccount}', ['as' => 'finclosure.delete', 'uses' => 'Beyond\Finclosure\FinclosureController@deleteFinclosure', 'middleware' => 'can:delete,'.\Beyond\Finclosure\Models\FinancialAccount::class.',financialAccount']);

                Route::post('holding_accounts/update/{financialAccount}', ['as' => 'finclosure.update', 'uses' => 'Beyond\Finclosure\FinclosureController@updateFinclosure', 'middleware' => 'can:edit,'.\Beyond\Finclosure\Models\FinancialAccount::class.',financialAccount']);

            }); // end of middleware auth
        }); // end of middleware web