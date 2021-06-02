<?php

Route::namespace('Auth')
    ->prefix('auth')
    ->as('admin.auth.')
    ->group(admin_route_path('auth'));

Route::group(['middleware' => ['auth:admin', 'throttle:300'], 'as' => 'admin.'], function () {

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

    Route::namespace('Category')
        ->prefix('categories')
        ->as('categories.')
        ->group(admin_route_path('category'));

    Route::namespace('Comment')
        ->prefix('comments')
        ->as('comments.')
        ->group(admin_route_path('comment'));

    Route::namespace('Slide')
        ->prefix('slides')
        ->as('slides.')
        ->group(admin_route_path('slide'));

    Route::namespace('Monitoring')
        ->prefix('monitoring')
        ->as('monitoring.')
        ->group(admin_route_path('monitoring'));

    Route::namespace('Scrapper')
        ->prefix('scrapper')
        ->as('scrapper.')
        ->group(admin_route_path('scrapper'));

    Route::namespace('Tag')
        ->prefix('tags')
        ->as('tags.')
        ->group(admin_route_path('tag'));

    Route::namespace('User')
        ->prefix('users')
        ->as('users.')
        ->group(admin_route_path('user'));

    Route::namespace('Validation')
        ->prefix('validation')
        ->as('validation.')
        ->group(admin_route_path('validation'));

    Route::namespace('Generator')
        ->prefix('generator')
        ->as('generator.')
        ->group(admin_route_path('generator'));

    Route::namespace('Version')
        ->prefix('versions')
        ->as('versions.')
        ->group(admin_route_path('versions'));

    Route::namespace('Widget')
        ->prefix('widgets')
        ->as('widgets.')
        ->group(admin_route_path('widgets'));

});
