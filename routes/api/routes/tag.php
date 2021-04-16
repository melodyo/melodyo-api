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
    'uses' => 'Album\AlbumIndexController',
    'as'   => 'albums.index',
]);

Route::get('{tag}/artists', [
    'uses' => 'Artist\ArtistIndexController',
    'as'   => 'artists.index',
]);

Route::post('{tag}/like', [
    'uses' => 'TagLikeController',
    'as'   => 'like',
]);
