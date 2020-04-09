<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\UserIndexResource;
use Auth;
use Illuminate\Http\Request;

class UserIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param Request $request
     * @return UserIndexResource
     */
    public function __invoke(Request $request)
    {
        return UserIndexResource::make(Auth::guard('api')->user());
    }
}
