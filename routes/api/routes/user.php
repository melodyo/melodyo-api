<?php

Route::get('', [
    'uses' => 'UserIndexController',
    'as'   => 'index',
]);

Route::put('', [
    'uses' => 'UserUpdateController',
    'as'   => 'update',
]);

