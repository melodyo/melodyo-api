<?php

Route::post('login', 'LoginController')->name('login')->middleware('guest');
Route::post('oauth', 'LoginController')->name('login')->middleware('guest');
Route::post('register', 'LoginController')->name('login')->middleware('guest');

Route::group(['middleware' => 'auth:api'], function () {
    Route::get('user', 'UserIndexController')->name('user');
    Route::post('logout', 'LogoutController')->name('logout');
    Route::put('change-password', 'ChangePasswordController')->name('change-password');
});

