<?php

namespace App\Http\Controllers\Admin\Monitoring;

use App\Models\User;
use App\Http\Controllers\Controller;

class MonitoringCountUserController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return int
     */
    public function __invoke()
    {
        return User::all()->count();
    }
}
