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
    Route::get('{info}', 'UserInfoShowController')->name('show');
    Route::post('', 'UserInfoStoreController')->name('store');
    Route::put('{info}', 'UserInfoUpdateController')->name('update');
});

