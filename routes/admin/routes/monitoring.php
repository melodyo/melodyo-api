<?php

Route::get('/users/counts', [
    'uses' => 'MonitoringCountUserController',
    'as'   => 'users.counts',
]);

Route::get('/users/registers', [
    'uses' => 'MonitoringRegisterUserController',
    'as'   => 'users.registers',
]);
