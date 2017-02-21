<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::get('/', ['as' => 'home', 'uses' => 'HomeController@index']);
});