<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

        Route::group(['middleware' => ['auth', 'shareDocument']], function () {

            Route::get('investments', ['as' => 'investments.index', 'uses' => 'Beyond\Investments\InvestmentsController@index']);

            Route::post('investments/save', ['as' => 'investments.save', 'uses' => 'Beyond\Investments\InvestmentsController@save', 'middleware' => 'can:add,'.\Beyond\Investments\Models\Investment::class]);

            Route::post('investments/update/{investment_id}', ['as' => 'investments.update', 'uses' => 'Beyond\Investments\InvestmentsController@update', 'middleware' => 'can:edit,'.\Beyond\Investments\Models\Investment::class.',investment_id']);

            Route::get('investments/edit/{investment_id}', ['as' => 'investments.edit', 'uses' => 'Beyond\Investments\InvestmentsController@edit', 'middleware' => 'can:edit,'.\Beyond\Investments\Models\Investment::class.',investment_id']);

            Route::post('investments/delete/{investment_id}', ['as' => 'investments.delete', 'uses' => 'Beyond\Investments\InvestmentsController@destroy', 'middleware' => 'can:delete,'.\Beyond\Investments\Models\Investment::class.',investment_id']);

            Route::get('investments/load/{investment_type}', ['as' => 'investments.load', 'uses' => 'Beyond\Investments\InvestmentsController@loadInvestmentsByType']);

        });


    });