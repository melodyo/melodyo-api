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

Route::patch('/{any_artist}', [
    'uses' => 'ArtistUpdateController',
    'as'   => 'update',
]);

Route::post('/{any_artist}/image', [
    'uses' => 'ArtistImageController',
    'as'   => 'image',
]);

Route::post('merge', [
    'uses' => 'ArtistMergeController',
    'as'   => 'merge',
]);

Route::post('/{any_artist}/explode', [
    'uses' => 'ArtistExplodeController',
    'as'   => 'explode',
]);
