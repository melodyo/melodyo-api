<?php

namespace App\Http\Controllers\User;

use Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserIndexRequest;
use App\Http\Resources\Auth\UserIndexResource;

class UserIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserIndexRequest $request
     * @return UserIndexResource
     */
    public function __invoke(UserIndexRequest $request)
    {
        return UserIndexResource::make(Auth::guard('api')->user());
    }
}
