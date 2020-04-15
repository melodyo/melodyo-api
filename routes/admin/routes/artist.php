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

Route::put('/{artist}', [
    'uses' => 'ArtistUpdateController',
    'as'   => 'update',
]);

Route::post('/{artist}/avatar', [
    'uses' => 'ArtistAvatarController',
    'as'   => 'avatar',
]);
