<?php
Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware'=>['auth']], function(){

        Route::get('user_details', ['as'=>'user_details.index', 'uses'=>'UserDetailsController@index']);

        Route::post('user_details/store', ['as'=>'user_details.store', 'uses'=>'UserDetailsController@store']);

        Route::get('user_details/edit/{user_id}', ['as'=>'user_details.edit', 'uses'=>'UserDetailsController@edit']);

        Route::get('user_details/update/{user_id}', ['as'=>'user_details.update', 'uses'=>'UserDetailsController@update']);

        Route::get('user_details/delete/{user_id}', ['as'=>'user_details.delete', 'uses'=>'UserDetailsController@delete']);
    });

});