<?php

namespace App\Http\Controllers\Admin\User;

use App\Models\User;
use App\Scopes\VerifyScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Admin\User\UserIndexRequest;
use App\Http\Resources\Admin\User\UserIndexResource;

class UserIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param UserIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(UserIndexRequest $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $users = QueryBuilder::for(User::query()->withoutGlobalScope(VerifyScope::class))
            ->allowedFilters('email')
            ->paginate();

        return UserIndexResource::collection($users);
    }
}
