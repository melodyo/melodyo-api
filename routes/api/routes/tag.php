<?php

Route::get('', [
    'uses' => 'TagIndexController',
    'as'   => 'index',
]);

Route::get('{tag}', [
    'uses' => 'TagShowController',
    'as'   => 'show',
]);

Route::get('{tag}/albums', [
    'uses' => 'TagAlbumsIndexController',
    'as'   => 'albums.index',
]);

Route::post('{tag}/like', [
    'uses' => 'TagLikeController',
    'as'   => 'like',
]);
