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

Route::patch('/{any_album}', [
    'uses' => 'AlbumUpdateController',
    'as'   => 'update',
]);

Route::post('/{any_album}/image', [
    'uses' => 'AlbumImageController',
    'as'   => 'image',
]);

Route::group(['prefix' => '/{any_album}/tags', 'as' => 'tags', 'namespace' => 'Tag'], function () {
    Route::get('', 'TagIndexController')->name('index');
    Route::post('', 'TagStoreController')->name('store');
});

Route::group(['prefix' => '/{any_album}/musics', 'as' => 'musics', 'namespace' => 'Music'], function () {
    Route::get('', 'MusicIndexController')->name('index');
    Route::post('', 'MusicStoreController')->name('store');
});

Route::group(['prefix' => '/{any_album}/artists', 'as' => 'artists', 'namespace' => 'Artist'], function () {
    Route::get('', 'ArtistIndexController')->name('index');
    Route::post('', 'ArtistStoreController')->name('store');
});

Route::group(['prefix' => '/{any_album}/scrappers', 'as' => 'scrappers', 'namespace' => 'Scrapper'], function () {
    Route::post('', 'ScrapperStoreController')->name('store');
});
