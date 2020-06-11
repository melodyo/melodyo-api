<?php

Route::get('/', [
    'uses' => 'MusicIndexController',
    'as'   => 'index',
]);

Route::get('/{music}', [
    'uses' => 'MusicShowController',
    'as'   => 'show',
]);

Route::put('/{music}', [
    'uses' => 'MusicUpdateController',
    'as'   => 'update',
]);

Route::delete('/{music}', [
    'uses' => 'MusicDeleteController',
    'as'   => 'delete',
]);
