<?php

Route::prefix('v1')->group(base_path('routes/api/index.php'));
Route::prefix('admin')->namespace('Admin')->group(base_path('routes/admin/index.php'));
