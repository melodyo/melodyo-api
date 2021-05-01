<?php

Route::get('/', [
    'uses' => 'SlideIndexController',
    'as'   => 'index',
]);

Route::get('{slide}', [
    'uses' => 'SlideShowController',
    'as'   => 'show',
]);
