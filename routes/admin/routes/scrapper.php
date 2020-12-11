<?php

Route::post('check', [
    'uses' => 'ScrapperCheckController',
    'as'   => 'check',
]);
