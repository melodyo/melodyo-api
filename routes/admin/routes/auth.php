<?php

Route::post('login', 'LoginController')->name('login')->middleware('guest');

Route::group(['middleware' => 'auth:admin'], function () {
    Route::post('logout', 'LogoutController')->name('logout');
    Route::put('change-password', 'ChangePasswordController')->name('change-password');
});
