<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

        Route::group(['middleware' => ['auth']], function () {

            Route::get('financial_portfolio', ['as' => 'financialProtfolio.index', 'uses' => 'Beyond\FinancialPortfolio\FinancialPortfolioController@index']);
        });

    });