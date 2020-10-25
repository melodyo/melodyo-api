<?php

namespace App\Http\Controllers\User\Info;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Info\UserInfoStoreRequest;
use App\Http\Resources\User\Info\UserInfoShowResource;

class UserInfoStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserInfoStoreRequest $request
     * @return UserInfoShowResource
     */
    public function __invoke(UserInfoStoreRequest $request)
    {
        $info = Auth::user()->info()->create($request->validated());
        return UserInfoShowResource::make($info);
    }
}
