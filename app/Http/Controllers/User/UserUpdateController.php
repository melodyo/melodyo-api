<?php

namespace App\Http\Controllers\User;

use Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserUpdateRequest;
use App\Http\Resources\User\UserIndexResource;

class UserUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     * @param UserUpdateRequest $request
     * @return UserIndexResource
     */
    public function __invoke(UserUpdateRequest $request)
    {
        $user = Auth::guard('api')->user();

        foreach ($request->validated() as $key => $item) {
            $user->info()->updateOrCreate(['key' => $key], ['value' => $item]);
        }

        return UserIndexResource::make($user);
    }
}
