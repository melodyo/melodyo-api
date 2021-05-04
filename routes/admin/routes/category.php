<?php

Route::get('/', [
    'uses' => 'CategoryIndexController',
    'as'   => 'index',
]);

Route::post('/', [
    'uses' => 'CategoryStoreController',
    'as'   => 'store',
]);

Route::get('/{any_category}', [
    'uses' => 'CategoryShowController',
    'as'   => 'show',
]);

Route::patch('/{any_category}', [
    'uses' => 'CategoryUpdateController',
    'as'   => 'update',
]);

Route::delete('/{any_category}', [
    'uses' => 'CategoryDeleteController',
    'as'   => 'delete',
]);

Route::post('/{any_category}/image', [
    'uses' => 'CategoryImageController',
    'as'   => 'image',
]);
