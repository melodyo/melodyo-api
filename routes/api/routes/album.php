<?php

Route::get('/', [
    'uses' => 'AlbumIndexController',
    'as'   => 'index',
]);

Route::get('/{album}', [
    'uses' => 'AlbumShowController',
    'as'   => 'show',
]);

Route::post('/{album}/like', [
    'uses' => 'AlbumLikeController',
    'as'   => 'like',
]);

Route::post('/{album}/report', [
    'uses' => 'AlbumReportController',
    'as'   => 'report',
]);

Route::post('/{album}/similar', [
    'uses' => 'AlbumSimilarController',
    'as'   => 'similar',
]);

Route::group(['namespace' => 'Music', 'as' => 'musics.'], function () {
    Route::get('/{album}/musics', [
        'uses' => 'AlbumMusicController',
        'as'   => 'index',
    ]);
});
