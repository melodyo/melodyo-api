<?php

Route::get('', [
    'uses' => 'CommentIndexController',
    'as'   => 'index',
]);

Route::get('{comment}', [
    'uses' => 'CommentShowController',
    'as'   => 'show',
]);

Route::patch('{comment}', [
    'uses' => 'CommentShowController',
    'as'   => 'show',
]);

Route::delete('{comment}', [
    'uses' => 'CommentDeleteController',
    'as'   => 'delete',
]);
