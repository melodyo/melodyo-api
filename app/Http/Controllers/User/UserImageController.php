<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserImageRequest;
use App\Http\Resources\User\UserIndexResource;
use Auth;
use Illuminate\Http\Request;
use Lang;

class UserImageController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(UserImageRequest $request)
    {
        $user = Auth::guard('api')->user();

        $user
            ->addMediaFromRequest('image')
            ->toMediaCollection('image');

        return response()->json([
            'data'    => UserIndexResource::make($user),
            'message' => Lang::get('messages.photo.image')
        ], 200);
    }
}
