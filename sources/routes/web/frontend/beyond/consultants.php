<?php

Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

    Route::group(['middleware' => ['auth', 'shareDocument']], function (){

            Route::get('consultants', ['as' => 'consultant.index', 'uses' => 'Beyond\Consultants\ConsultantsController@index']);

        Route::get('consultants/fetch', ['as' => 'consultant.fetch', 'uses' => 'Beyond\Consultants\ConsultantsController@fetch']);

            Route::post('consultants/store', ['as' => 'consultant.save', 'uses' => 'Beyond\Consultants\ConsultantsController@save', 'middleware' => 'can:add,'.\Beyond\Consultants\Models\Consultant::class]);

            Route::get('consultants/edit/{consultant}', ['as' => 'consultant.edit', 'uses' => 'Beyond\Consultants\ConsultantsController@edit', 'middleware' => 'can:edit,'.\Beyond\Consultants\Models\Consultant::class.',consultant']);

            Route::post('consultants/delete/{consultant}', ['as' => 'consultant.delete', 'uses' => 'Beyond\Consultants\ConsultantsController@delete', 'middleware' => 'can:delete,'.\Beyond\Consultants\Models\Consultant::class.',consultant']);

            Route::post('consultants/update/{consultant}', ['as' => 'consultant.update', 'uses' => 'Beyond\Consultants\ConsultantsController@update', 'middleware' => 'can:edit,'.\Beyond\Consultants\Models\Consultant::class.',consultant']);

    }); // end of middleware auth
}); // end of middleware web