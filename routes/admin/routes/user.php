<?php

Route::get('/', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::get('/{any_user}', [
    'uses' => 'UserShowController',
    'as'   => 'show',
]);

Route::delete('/{any_user}', [
    'uses' => 'UserDeleteController',
    'as'   => 'delete',
]);
