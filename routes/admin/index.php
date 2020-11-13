<?php

Route::namespace('Auth')
    ->prefix('auth')
    ->as('admin.auth.')
    ->group(admin_route_path('auth'));

Route::group(['middleware' => ['auth:admin'], 'as' => 'admin.'], function () {

    Route::namespace('Album')
        ->prefix('albums')
        ->as('albums.')
        ->group(admin_route_path('album'));

    Route::namespace('Artist')
        ->prefix('artists')
        ->as('artists.')
        ->group(admin_route_path('artist'));

    Route::namespace('Music')
        ->prefix('musics')
        ->as('musics.')
        ->group(admin_route_path('music'));

    Route::namespace('Slide')
        ->prefix('slides')
        ->as('slides.')
        ->group(admin_route_path('slide'));

    Route::namespace('Monitoring')
        ->prefix('monitoring')
        ->as('monitoring.')
        ->group(admin_route_path('monitoring'));

});
