<?php

Route::get('/', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::get('/{user}', [
    'uses' => 'UserShowController',
    'as'   => 'show',
]);

Route::delete('/{user}', [
    'uses' => 'UserDeleteController',
    'as'   => 'delete',
]);
