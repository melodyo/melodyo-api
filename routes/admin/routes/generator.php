<?php

Route::group(['namespace' => 'Album', 'prefix' => 'albums', 'as' => 'albums.'], function () {
    Route::get('', [
        'uses' => 'AlbumIndexController',
        'as'   => 'index',
    ]);

    Route::post('{any_album}', [
        'uses' => 'AlbumStoreController',
        'as'   => 'store',
    ]);
});
