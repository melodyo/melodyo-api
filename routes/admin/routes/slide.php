<?php

Route::get('/', [
    'uses' => 'SlideIndexController',
    'as'   => 'index',
]);

Route::post('/', [
    'uses' => 'SlideStoreController',
    'as'   => 'store',
]);

Route::get('/{slide}', [
    'uses' => 'SlideShowController',
    'as'   => 'show',
]);

Route::patch('/{slide}', [
    'uses' => 'SlideUpdateController',
    'as'   => 'update',
]);

Route::delete('/{slide}', [
    'uses' => 'SlideDeleteController',
    'as'   => 'delete',
]);
