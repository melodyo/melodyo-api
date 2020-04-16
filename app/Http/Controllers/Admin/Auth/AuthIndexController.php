<?php

namespace App\Http\Controllers\Admin\Auth;

use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Auth\AuthIndexResource;

class AuthIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return AuthIndexResource
     */
    public function __invoke(Request $request)
    {
        return AuthIndexResource::make(Auth::guard('admin')->user());
    }
}
