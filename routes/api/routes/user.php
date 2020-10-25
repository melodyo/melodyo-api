<?php

Route::get('', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::put('', [
    'uses' => 'UserUpdateController',
    'as'   => 'update',
]);

Route::group(['as' => 'info.', 'prefix' => 'info', 'namespace' => 'Info'], function () {
    Route::get('', 'UserInfoIndexController')->name('index');
    Route::post('', 'UserInfoStoreController')->name('index');
});

