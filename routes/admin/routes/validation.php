<?php

Route::group(['prefix' => 'albums', 'as' => 'albums', 'namespace' => 'Album'], function () {
    Route::post('music-count', 'MusicCountController')->name('music-count');
    Route::post('{any_album}/music-sources', 'CheckMusicSourceController')->name('music-sources');
});

Route::group(['prefix' => 'artists', 'as' => 'artists', 'namespace' => 'Artist'], function () {
    Route::post('has-album', 'ArtistHasAlbumController')->name('has-album');
});

Route::group(['prefix' => 'tags', 'as' => 'tags', 'namespace' => 'Tag'], function () {
    Route::post('has-album', 'TagHasAlbumController')->name('has-album');
});
