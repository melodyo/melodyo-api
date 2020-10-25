<?php

namespace App\Http\Controllers\User\Info;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Info\UserInfoIndexRequest;
use App\Http\Resources\User\Info\UserInfoIndexResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
