<?php

Route::get('', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::patch('', [
    'uses' => 'UserUpdateController',
    'as'   => 'update',
]);

Route::patch('image', [
    'uses' => 'UserImageController',
    'as'   => 'image',
]);

