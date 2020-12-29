<?php

Route::get('/', [
    'uses' => 'PlayListIndexController',
    'as'   => 'index',
]);

Route::get('/{playList}', [
    'uses' => 'PlayListShowController',
    'as'   => 'show',
]);

Route::post('/', [
    'uses' => 'PlayListStoreController',
    'as'   => 'store',
]);

Route::patch('/{playList}', [
    'uses' => 'PlayListUpdateController',
    'as'   => 'update',
]);

Route::delete('/{playList}', [
    'uses' => 'PlayListDeleteController',
    'as'   => 'delete',
]);

Route::post('/{playList}/like', [
    'uses' => 'PlayListLikeController',
    'as'   => 'like',
]);

Route::group(['namespace' => 'Music'], function () {
    Route::post('/{playList}/musics/{music}', [
        'uses' => 'PlayListAttachMusicController',
        'as'   => 'attach',
    ]);

    Route::delete('/{playList}/musics/{music}', [
        'uses' => 'PlayListDetachMusicController',
        'as'   => 'detach',
    ]);
});


