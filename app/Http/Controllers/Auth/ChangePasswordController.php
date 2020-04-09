<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use Illuminate\Http\JsonResponse;
use Lang;

class ChangePasswordController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ChangePasswordRequest $request
     * @return JsonResponse
     */
    public function __invoke(ChangePasswordRequest $request)
    {
        $request->user()->update($request->validated());

        return response()->json([
            'message' => Lang::get('messages.auth.change_password')
        ]);
    }
}
