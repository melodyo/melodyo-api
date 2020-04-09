<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Auth')
    ->prefix('auth')
    ->as('auth.')
    ->group(base_path('routes/api/routes/auth.php'));
