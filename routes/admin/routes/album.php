<?php

Route::get('/', [
    'uses' => 'AlbumIndexController',
    'as'   => 'index',
]);

Route::get('/{album}', [
    'uses' => 'AlbumShowController',
    'as'   => 'show',
]);

Route::post('/', [
    'uses' => 'AlbumStoreController',
    'as'   => 'store',
]);

Route::put('/{album}', [
    'uses' => 'AlbumUpdateController',
    'as'   => 'update',
]);

Route::post('/{album}/image', [
    'uses' => 'AlbumCoverController',
    'as'   => 'image',
]);

Route::group(['prefix' => '/{album}/musics', 'as' => 'musics', 'namespace' => 'Music'], function () {
    Route::get('', 'MusicIndexController')->name('index');
    Route::post('', 'MusicStoreController')->name('store');
});
