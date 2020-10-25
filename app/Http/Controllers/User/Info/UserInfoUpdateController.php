<?php

namespace App\Http\Controllers\User\Info;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Info\UserInfoUpdateRequest;
use App\Http\Resources\User\Info\UserInfoShowResource;

class UserInfoUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserInfoUpdateRequest $request
     * @param string $infoKey
     * @return UserInfoShowResource
     */
    public function __invoke(UserInfoUpdateRequest $request, string $infoKey)
    {
        $info = Auth::user()->info()->where('key', $infoKey)->firstOrFail();
        $info->update($request->validated());
        return UserInfoShowResource::make($info);
    }
}
