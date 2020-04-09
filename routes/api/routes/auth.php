<?php

Route::post('login', 'LoginController')->name('login')->middleware('guest');
Route::post('oauth', 'OAuthController')->name('oauth')->middleware('guest');
Route::post('register', 'RegisterController')->name('register')->middleware('guest');

Route::group(['middleware' => 'auth:api'], function () {
    Route::get('user', 'UserIndexController')->name('user');
    Route::post('logout', 'LogoutController')->name('logout');
    Route::put('change-password', 'ChangePasswordController')->name('change-password');
});

