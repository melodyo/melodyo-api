<?php

namespace App\Http\Controllers\Admin\User;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UserShowRequest;
use App\Http\Resources\Admin\User\UserShowResource;

class UserShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserShowRequest $request
     * @param User $user
     * @return UserShowResource
     */
    public function __invoke(UserShowRequest $request, User $user): UserShowResource
    {
        $user->load('info');
        return UserShowResource::make($user);
    }
}
