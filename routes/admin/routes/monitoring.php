<?php

Route::get('/users/registers', [
    'uses' => 'MonitoringRegisterUserController',
    'as'   => 'users.registers',
]);
