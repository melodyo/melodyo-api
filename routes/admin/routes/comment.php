<?php

Route::get('', [
    'uses' => 'CommentIndexController',
    'as'   => 'index',
]);

Route::get('/{any_comment}', [
    'uses' => 'CommentShowController',
    'as'   => 'show',
]);

Route::patch('/{any_comment}', [
    'uses' => 'CommentUpdateController',
    'as'   => 'update',
]);
