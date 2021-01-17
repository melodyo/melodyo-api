<?php

Route::get('/', [
    'uses' => 'ArtistIndexController',
    'as'   => 'index',
]);

Route::get('/{artist}', [
    'uses' => 'ArtistShowController',
    'as'   => 'show',
]);

Route::post('/', [
    'uses' => 'ArtistStoreController',
    'as'   => 'store',
]);

Route::patch('/{artist}', [
    'uses' => 'ArtistUpdateController',
    'as'   => 'update',
]);

Route::post('/{artist}/image', [
    'uses' => 'ArtistImageController',
    'as'   => 'image',
]);
