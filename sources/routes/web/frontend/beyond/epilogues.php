<?php


Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function(){

    Route::get('generate_epilogue/', ['middleware'=>['auth', 'can:request,'.\Beyond\Epilogues\Models\Epilogue::class], 'as'    =>  'user.generate_epilogue', 'uses'    => 'Beyond\Epilogues\EpilogueController@index']);

    Route::get('download_epilogue/{code}', ['as'    =>  'user.download_epilogue', 'uses'    => 'Beyond\Epilogues\EpilogueController@download']);

    Route::get('demo_epilogue/{user}', ['as'    =>  'user.download_epilogue', 'uses'    => 'Beyond\Epilogues\EpilogueController@demo']);

});