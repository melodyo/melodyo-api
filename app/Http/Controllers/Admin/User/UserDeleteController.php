<?php

namespace App\Http\Controllers\Admin\User;

use Lang;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UserDeleteRequest;

class UserDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserDeleteRequest $request
     * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(UserDeleteRequest $request, User $user): \Illuminate\Http\JsonResponse
    {
        $user->delete();
        return response()->json(['message' => Lang::get('messages.user.deleted')]);
    }
}
