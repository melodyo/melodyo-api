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

Route::post('/{album}/cover', [
    'uses' => 'AlbumCoverController',
    'as'   => 'cover',
]);
