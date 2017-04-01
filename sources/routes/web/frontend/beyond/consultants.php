<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

    Route::group(['middleware' => ['auth', 'shareDocument']], function (){

            Route::get('consultants', ['as' => 'consultant.index', 'uses' => 'Beyond\Consultants\ConsultantsController@index']);

            Route::post('consultants/store', ['as' => 'consultant.save', 'uses' => 'Beyond\Consultants\ConsultantsController@save']);

            Route::get('consultants/edit/{consultant}', ['as' => 'consultant.edit', 'uses' => 'Beyond\Consultants\ConsultantsController@edit']);

            Route::post('consultants/delete/{consultant}', ['as' => 'consultant.delete', 'uses' => 'Beyond\Consultants\ConsultantsController@delete']);

            Route::post('consultants/update/{consultant}', ['as' => 'consultant.update', 'uses' => 'Beyond\Consultants\ConsultantsController@update']);

    }); // end of middleware auth
}); // end of middleware web