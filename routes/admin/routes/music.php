<?php

Route::get('/', [
    'uses' => 'MusicIndexController',
    'as'   => 'index',
]);

Route::get('/{album}', [
    'uses' => 'MusicShowController',
    'as'   => 'show',
]);

Route::put('/{album}', [
    'uses' => 'MusicUpdateController',
    'as'   => 'update',
]);

Route::delete('/{album}', [
    'uses' => 'MusicDeleteController',
    'as'   => 'delete',
]);
