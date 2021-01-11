<?php

namespace App\Http\Controllers\User;

use Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserIndexRequest;
use App\Http\Resources\User\UserShowResource;

class UserIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserIndexRequest $request
     * @return UserShowResource
     */
    public function __invoke(UserIndexRequest $request)
    {
        $user = Auth::guard('api')->user()
            ->with(['info' => function ($query) use ($request) {
                $query->whereIn('key', explode(',', $request->include));
            }])
            ->first();

        return UserShowResource::make($user);
    }
}
