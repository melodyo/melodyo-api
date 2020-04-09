<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Lang;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\RegisterResource;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterRequest $request)
    {
        $user = User::create($request->validated());
        $token = Auth::guard('api')->login($user);

        return response()->json([
            'data'    => RegisterResource::make($token),
            'message' => Lang::get('messages.auth.login'),
        ]);
    }
}
