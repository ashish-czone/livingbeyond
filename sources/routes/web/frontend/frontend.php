<?php
Route::group(['middleware' => ['web', Czone\Core\Theme\Middleware\SetArea::class.':frontend'], 'namespace' => 'Frontend'], function () {

    Route::get('/', ['as' => 'home', 'uses' => 'HomeController@index']);
    Route::get('/home', ['as' => 'home.livingbeyond', 'uses' => 'HomeController@home']);
    Route::get('about-us', ['as' => 'aboutus', 'uses' => 'HomeController@showAboutUs']);
    Route::get('faq', ['as' => 'faq', 'uses' => 'HomeController@showFaq']);
    Route::get('tnc', ['as' => 'tnc', 'uses' => 'HomeController@showTnc']);
    Route::get('privacy_policy', ['as' => 'privacy_policy', 'uses' => 'HomeController@showPP']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'HomeController@showContact']);
    Route::post('contact', ['as' => 'contact.send', 'uses' => 'HomeController@sendContact']);
    Route::get('invoice', ['as'=>'invoice', 'uses'=>'HomeController@invoice']);
    Route::get('pricing', ['as' => 'pricing', 'uses' => 'HomeController@pricing']);
});