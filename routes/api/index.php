<?php

Route::namespace('Auth')
    ->prefix('auth')
    ->as('auth.')
    ->group(base_path('routes/api/routes/auth.php'));

Route::group(['middleware' => ['auth:api']], function () {

    Route::namespace('User')
        ->prefix('user')
        ->as('user.')
        ->group(base_path('routes/api/routes/user.php'));

    Route::namespace('Category')
        ->prefix('categories')
        ->as('categories.')
        ->group(base_path('routes/api/routes/category.php'));

});
