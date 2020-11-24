<?php

Route::get('', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::put('', [
    'uses' => 'UserUpdateController',
    'as'   => 'update',
]);

Route::post('image', [
    'uses' => 'UserImageController',
    'as'   => 'image',
]);

