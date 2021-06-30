<?php

Route::get('', [
    'uses' => 'WidgetIndexController',
    'as'   => 'index',
]);

Route::post('/', [
    'uses' => 'WidgetStoreController',
    'as'   => 'store',
]);

Route::patch('/orders', [
    'uses' => 'WidgetOrderController',
    'as'   => 'orders',
]);

Route::get('/{widget}', [
    'uses' => 'WidgetShowController',
    'as'   => 'show',
]);

Route::patch('/{widget}', [
    'uses' => 'WidgetUpdateController',
    'as'   => 'update',
]);

Route::delete('/{widget}', [
    'uses' => 'WidgetDeleteController',
    'as'   => 'delete',
]);
