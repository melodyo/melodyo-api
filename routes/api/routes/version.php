<?php

// TODO: update throttle
Route::post('', [
    'uses' => 'VersionIndexController',
    'as'   => 'index',
]);
//->middleware('throttle:3,1');

Route::get('last', [
    'uses' => 'VersionLastController',
    'as'   => 'index',
]);
