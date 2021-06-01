<?php

Route::namespace('Auth')
    ->prefix('auth')
    ->as('auth.')
    ->middleware('throttle:5,1')
    ->group(v1_route_path('auth'));

Route::namespace('Version')
    ->prefix('version')
    ->as('version.')
    ->middleware('throttle:20,1')
    ->group(v1_route_path('version'));

Route::namespace('Page')
    ->prefix('pages')
    ->as('pages.')
    ->group(v1_route_path('page'));

Route::group(['middleware' => ['auth:api', 'throttle:60,1']], function () {

    Route::namespace('User')
        ->prefix('user')
        ->as('user.')
        ->group(v1_route_path('user'));

    Route::namespace('Category')
        ->prefix('categories')
        ->as('categories.')
        ->group(v1_route_path('category'));

    Route::namespace('Comment')
        ->prefix('comments')
        ->as('comments.')
        ->group(v1_route_path('comment'));

    Route::namespace('Album')
        ->prefix('albums')
        ->as('albums.')
        ->group(v1_route_path('album'));

    Route::namespace('Artist')
        ->prefix('artists')
        ->as('artists.')
        ->group(v1_route_path('artist'));

    Route::namespace('Music')
        ->prefix('musics')
        ->as('musics.')
        ->group(v1_route_path('music'));

    Route::namespace('Tag')
        ->prefix('tags')
        ->as('tags.')
        ->group(v1_route_path('tag'));

    Route::namespace('Slide')
        ->prefix('slides')
        ->as('slides.')
        ->group(v1_route_path('slide'));

    Route::namespace('PlayList')
        ->prefix('playLists')
        ->as('playLists.')
        ->group(v1_route_path('playList'));
});
