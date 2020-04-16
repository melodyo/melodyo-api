<?php

namespace App\Http\Controllers\Admin\Monitoring\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringRegisterUserController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Support\Collection
     */
    public function __invoke(Request $request)
    {
        $format = $request->get('format') ?? '%Y-%m-%d';
        return DB::table('users')
            ->select(
                DB::raw("DATE_FORMAT(created_at, \"{$format}\") as date"),
                DB::raw('count(*) as register')
            )
            ->groupBy('date')
            ->get();
    }
}
