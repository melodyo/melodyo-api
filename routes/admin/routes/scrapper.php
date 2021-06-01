<?php

Route::get('', [
    'uses' => 'ScrapperIndexController',
    'as'   => 'index',
]);

Route::post('', [
    'uses' => 'ScrapperStoreController',
    'as'   => 'store',
]);

Route::delete('{scrapper}', [
    'uses' => 'ScrapperDeleteController',
    'as'   => 'delete',
]);

Route::post('check', [
    'uses' => 'ScrapperCheckController',
    'as'   => 'check',
])->middleware(['throttle:3000']);
