<?php

Route::get('/', [
    'uses' => 'TagIndexController',
    'as'   => 'index',
]);

Route::post('/', [
    'uses' => 'TagStoreController',
    'as'   => 'store',
]);

Route::get('/{any_tag}', [
    'uses' => 'TagShowController',
    'as'   => 'show',
]);

Route::patch('/{any_tag}', [
    'uses' => 'TagUpdateController',
    'as'   => 'update',
]);

Route::delete('/{any_tag}', [
    'uses' => 'TagDeleteController',
    'as'   => 'delete',
]);

Route::post('/{any_category}/image', [
    'uses' => 'TagImageController',
    'as'   => 'image',
]);
