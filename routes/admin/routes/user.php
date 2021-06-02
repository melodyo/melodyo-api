<?php

Route::get('', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::post('/', [
    'uses' => 'UserStoreController',
    'as'   => 'store',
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
