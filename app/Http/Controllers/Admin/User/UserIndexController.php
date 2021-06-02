<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UserIndexRequest;
use App\Http\Resources\Admin\User\UserIndexResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(UserIndexRequest $request)
    {
        $users = User::query()->with('info')->paginate();
        return UserIndexResource::collection($users);
    }
}
