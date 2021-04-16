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

Route::group(['prefix' => '{tag}/artists', 'as' => 'artists.', 'namespace' => 'Artist'], function () {
    Route::get('', 'ArtistIndexController')->name('index');
});

Route::post('{tag}/like', [
    'uses' => 'TagLikeController',
    'as'   => 'like',
]);
