<?php

Route::get('/', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::get('/{user}', [
    'uses' => 'UserShowController',
    'as'   => 'show',
]);

Route::patch('/{user}', [
    'uses' => 'UserUpdateController',
    'as'   => 'update',
]);

Route::delete('/{user}', [
    'uses' => 'UserDeleteController',
    'as'   => 'delete',
]);
