<?php

Route::get('/', [
    'uses' => 'MusicIndexController',
    'as'   => 'index',
]);

Route::get('/{music}', [
    'uses' => 'MusicShowController',
    'as'   => 'show',
]);

//Route::post('/{music}/favorite', [
//    'uses' => 'MusicFavoriteController',
//    'as'   => 'favorite',
//]);
