<?php

Route::get('/', [
    'uses' => 'AlbumIndexController',
    'as'   => 'index',
]);

Route::get('/{album}', [
    'uses' => 'AlbumShowController',
    'as'   => 'show',
]);

//Route::post('/{album}/report', [
//    'uses' => 'AlbumReportController',
//    'as'   => 'report',
//]);
//
//Route::post('/{album}/favorite', [
//    'uses' => 'AlbumFavoriteController',
//    'as'   => 'favorite',
//]);
