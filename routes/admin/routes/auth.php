<?php

Route::post('login', 'LoginController')
    ->name('login')
    ->middleware(['guest', 'throttle:5,1']);

Route::group(['middleware' => ['auth:admin', 'throttle:15,1']], function () {
    Route::get('', 'AuthIndexController')->name('index');
    Route::post('logout', 'LogoutController')->name('logout');
    Route::patch('change-password', 'ChangePasswordController')->name('change-password');
});
