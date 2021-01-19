<?php

Route::post('login', 'LoginController')->name('login')->middleware('guest');

Route::group(['middleware' => 'auth:admin'], function () {
    Route::get('', 'AuthIndexController')->name('index');
    Route::post('logout', 'LogoutController')->name('logout');
    Route::patch('change-password', 'ChangePasswordController')->name('change-password');
});
