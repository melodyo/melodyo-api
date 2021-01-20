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

Route::patch('/{album}', [
    'uses' => 'AlbumUpdateController',
    'as'   => 'update',
]);

Route::post('/{album}/image', [
    'uses' => 'AlbumImageController',
    'as'   => 'image',
]);

Route::group(['prefix' => '/{album}/tags', 'as' => 'tags', 'namespace' => 'Tag'], function () {
    Route::get('', 'TagIndexController')->name('index');
    Route::post('', 'TagStoreController')->name('store');
});

Route::group(['prefix' => '/{album}/musics', 'as' => 'musics', 'namespace' => 'Music'], function () {
    Route::get('', 'MusicIndexController')->name('index');
    Route::post('', 'MusicStoreController')->name('store');
});

Route::group(['prefix' => '/{album}/artists', 'as' => 'artists', 'namespace' => 'Artist'], function () {
    Route::get('', 'ArtistIndexController')->name('index');
    Route::post('', 'ArtistStoreController')->name('store');
});

Route::group(['prefix' => '/{album}/scrappers', 'as' => 'scrappers', 'namespace' => 'Scrapper'], function () {
    Route::post('', 'ScrapperStoreController')->name('store');
});
