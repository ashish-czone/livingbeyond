<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 21/1/17
 * Time: 4:06 PM
 */

//Route::get('contacts', 'czone\contacts\ContactsController@index');

Route::group(['middleware' => ['web']], function () {

    //Route::get('contacts', ['as' => 'contacts', 'uses' => 'ContactsController@index']);

});

Route::group(['prefix' => 'admin'], function() {
    Route::get('contacts', ['as' => 'contacts', 'uses' => 'Admin\ContactsController@index']);
    Route::post('contacts/create', ['as' => 'admin.contacts.store', 'uses' => 'Admin\ContactsController@store']);
});

