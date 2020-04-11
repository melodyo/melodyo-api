<?php

Route::get('', [
    'uses' => 'TagIndexController',
    'as'   => 'index',
]);

Route::get('{tag}', [
    'uses' => 'TagShowController',
    'as'   => 'show',
]);

//Route::get('{tag}/albums', [
//    'uses' => 'TagAlbumIndexController',
//    'as'   => 'albums.index',
//]);
