<?php

namespace App\Http\Controllers\User\Info;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Info\UserInfoIndexRequest;
use App\Http\Resources\User\Info\UserInfoIndexResource;

class UserInfoIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(UserInfoIndexRequest $request)
    {
        return UserInfoIndexResource::collection(Auth::user()->info);
    }
}
