<?php

namespace App\Http\Controllers\Auth\Register;

use Lang;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Register\RegisterStoreRequest;

class RegisterStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param RegisterStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterStoreRequest $request)
    {
        User::create($request->validated());

        return response()->json([
            'message' => Lang::get('messages.auth.register.store'),
        ]);
    }
}
