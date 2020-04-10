<?php

Route::get('/', [
    'uses' => 'CategoryIndexController',
    'as'   => 'index',
]);

Route::get('/{category}', [
    'uses' => 'CategoryShowController',
    'as'   => 'show',
]);

//Route::get('/{category}/tags', [
//    'uses' => 'CategoryTagIndexController',
//    'as'   => 'tags.index',
//]);
