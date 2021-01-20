<?php

Route::get('{page:slug}', [
    'uses' => 'PageShowController',
    'as'   => 'show',
]);
