<?php

Route::post('', [
    'uses' => 'VersionIndexController',
    'as'   => 'index',
]);
//->middleware('throttle:3,1');
