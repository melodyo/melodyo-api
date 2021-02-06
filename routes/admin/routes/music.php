<?php

Route::get('/', [
    'uses' => 'MusicIndexController',
    'as'   => 'index',
]);

Route::get('/{music}', [
    'uses' => 'MusicShowController',
    'as'   => 'show',
]);

Route::patch('/{any_music}', [
    'uses' => 'MusicUpdateController',
    'as'   => 'update',
]);

Route::delete('/{any_music}', [
    'uses' => 'MusicDeleteController',
    'as'   => 'delete',
]);
