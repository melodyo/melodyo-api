<?php

Route::group(['middleware' => 'guest'], function () {
    Route::post('login', 'LoginController')->name('login');
    Route::post('oauth', 'OAuthController')->name('oauth');


    // TODO: update throttle
    Route::group(['prefix' => 'register', 'as' => 'register.', 'namespace' => 'Register'], function () {
        Route::post('', 'RegisterStoreController')->name('register');
        Route::post('verify', 'RegisterVerifyController')->name('verify');
        Route::post('confirm', 'RegisterConfirmController')->name('confirm');
        Route::post('password', 'RegisterPasswordController')->name('password');
    });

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
