<?php

Route::get('', [
    'uses' => 'VersionIndexController',
    'as'   => 'index',
]);

Route::post('/', [
    'uses' => 'VersionStoreController',
    'as'   => 'store',
]);

Route::get('/{version}', [
    'uses' => 'VersionShowController',
    'as'   => 'show',
]);

Route::patch('/{version}', [
    'uses' => 'VersionUpdateController',
    'as'   => 'update',
]);

Route::delete('/{version}', [
    'uses' => 'VersionDeleteController',
    'as'   => 'delete',
]);
