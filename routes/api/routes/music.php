<?php

Route::get('/', [
    'uses' => 'MusicIndexController',
    'as'   => 'index',
]);

Route::get('/{music}', [
    'uses' => 'MusicShowController',
    'as'   => 'show',
]);

//Route::post('/{music}/like', [
//    'uses' => 'MusicLikeController',
//    'as'   => 'like',
//]);
