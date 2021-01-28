<?php

Route::group(['middleware' => 'guest'], function () {
    Route::post('login', 'LoginController')->name('login');
    Route::post('oauth', 'OAuthController')->name('oauth');
    Route::post('confirm', 'ConfirmController')->name('confirm');
    Route::post('register', 'RegisterController')->name('register');

    // TODO: update throttle
    Route::group(['prefix' => 'password', 'as' => 'password.', 'namespace' => 'Password'], function () {
        Route::post('forget', 'PasswordForgetController')->name('forget');
        Route::post('check', 'PasswordCheckController')->name('check');
        Route::post('reset', 'PasswordResetController')->name('reset');
    });
});

Route::group(['middleware' => 'auth:api'], function () {
    Route::post('logout', 'LogoutController')->name('logout');
    Route::patch('password', 'Password\PasswordUpdateController')->name('password.update');
});
