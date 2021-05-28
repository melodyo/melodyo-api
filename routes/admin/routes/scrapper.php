<?php

Route::get('', [
    'uses' => 'ScrapperIndexController',
    'as'   => 'index',
]);

Route::post('check', [
    'uses' => 'ScrapperCheckController',
    'as'   => 'check',
])->middleware(['throttle:3000']);

Route::post('failed', [
    'uses' => 'ScrapperFailedController',
    'as'   => 'failed',
]);
