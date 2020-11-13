<?php

Route::get('/', [
    'uses' => 'SlideIndexController',
    'as'   => 'index',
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
