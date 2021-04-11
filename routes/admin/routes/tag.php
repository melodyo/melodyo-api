<?php

Route::get('/', [
    'uses' => 'TagIndexController',
    'as'   => 'index',
]);

//Route::post('/', [
//    'uses' => 'TagStoreController',
//    'as'   => 'store',
//]);
//
Route::get('/{tag}', [
    'uses' => 'TagShowController',
    'as'   => 'show',
]);

//Route::patch('/{slide}', [
//    'uses' => 'TagUpdateController',
//    'as'   => 'update',
//]);
//
//Route::delete('/{slide}', [
//    'uses' => 'TagDeleteController',
//    'as'   => 'delete',
//]);
