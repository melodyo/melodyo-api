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

Route::get('/{album}/similar', [
    'uses' => 'AlbumSimilarController',
    'as'   => 'similar',
]);

Route::group(['prefix' => '{album}', 'namespace' => 'Music', 'as' => 'musics.'], function () {
    Route::get('musics', [
        'uses' => 'AlbumMusicController',
        'as'   => 'index',
    ]);
});

Route::group(['prefix' => '{album}', 'namespace' => 'Comment', 'as' => 'comments.'], function () {
    Route::get('comments', 'CommentIndexController')->name('index');
    Route::post('comments', 'CommentStoreController')->name('store');
});
