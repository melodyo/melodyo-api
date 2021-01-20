<?php

Route::post('login', 'LoginController')->name('login')->middleware('guest');
Route::post('oauth', 'OAuthController')->name('oauth')->middleware('guest');
Route::post('register', 'RegisterController')->name('register')->middleware('guest');

Route::group(['middleware' => 'auth:api'], function () {
    Route::post('logout', 'LogoutController')->name('logout');
    Route::patch('change-password', 'ChangePasswordController')->name('change-password');
});

