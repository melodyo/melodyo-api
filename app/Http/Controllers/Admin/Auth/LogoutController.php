<?php

namespace App\Http\Controllers\Admin\Auth;

use Auth;
use Lang;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function __invoke(Request $request)
    {
        Auth::guard('admin')->logout();
        return response()->json([
            'message' => Lang::get('messages.auth.logout')
        ]);
    }
}
