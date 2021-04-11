<?php

Route::post('check', [
    'uses' => 'ScrapperCheckController',
    'as'   => 'check',
]);

Route::post('failed', [
    'uses' => 'ScrapperFailedController',
    'as'   => 'failed',
])->middleware(['throttle:3000']);
