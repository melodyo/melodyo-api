<?php

Route::post('login', 'LoginController')->name('login')->middleware('guest');

Route::group(['middleware' => 'auth:api'], function () {
    Route::get('user', 'UserIndexController')->name('user');
    Route::post('logout', 'LogoutController')->name('logout');
    Route::post('refresh', 'RefreshController')->name('refresh');
    Route::put('change-password', 'ChangePasswordController')->name('change-password');
});

