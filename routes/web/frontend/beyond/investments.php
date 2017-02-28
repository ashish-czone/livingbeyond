<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

        Route::group(['middleware' => ['auth']], function () {

            Route::get('investments', ['as' => 'investments.index', 'uses' => 'Beyond\Investments\InvestmentsController@index']);
        });

    });