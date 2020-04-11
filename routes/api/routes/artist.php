<?php

Route::get('/', [
    'uses' => 'ArtistIndexController',
    'as'   => 'index',
]);

Route::get('/{artist}', [
    'uses' => 'ArtistShowController',
    'as'   => 'show',
]);

//Route::get('/{artist}/albums', [
//    'uses' => 'ArtistAlbumsController',
//    'as'   => 'albums',
//]);
//
//Route::post('/{artist}/favorite', [
//    'uses' => 'ArtistFavoriteController',
//    'as'   => 'favorite',
//]);

