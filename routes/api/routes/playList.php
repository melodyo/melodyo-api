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

Route::put('/{playList}', [
    'uses' => 'PlayListUpdateController',
    'as'   => 'update',
]);

Route::delete('/{playList}', [
    'uses' => 'PlayListDeleteController',
    'as'   => 'delete',
]);

//Route::group(['namespace' => 'Music'], function () {
//    Route::post('/{playList}/musics/{music}', [
//        'uses' => 'PlayListMusicAddController',
//        'as'   => 'add',
//    ]);
//
//    Route::delete('/{playList}/musics/{music}', [
//        'uses' => 'PlayListMusicDeleteController',
//        'as'   => 'delete',
//    ]);
//});


