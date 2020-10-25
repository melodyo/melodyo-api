<?php

namespace App\Http\Controllers\User\Info;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Info\UserInfoShowRequest;
use App\Http\Resources\User\Info\UserInfoShowResource;

class UserInfoShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserInfoShowRequest $request
     * @param string $infoKey
     * @return UserInfoShowResource
     */
    public function __invoke(UserInfoShowRequest $request, string $infoKey)
    {
        $info = Auth::user()->info()->where('key', $infoKey)->firstOrFail();
        return UserInfoShowResource::make($info);
    }
}
