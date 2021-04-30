<?php

Route::get('{page:slug}', [
    'uses' => 'PageShowController',
    'as'   => 'show',
]);

Route::get('{page:slug}/widgets', [
    'uses' => 'Widget\WidgetIndexController',
    'as'   => 'widgets.index',
]);
