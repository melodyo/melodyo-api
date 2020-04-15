<?php

Route::prefix('v1')->group(base_path('routes/api/index.php'));
Route::namespace('Admin')->prefix('admin')->group(base_path('routes/admin/index.php'));
