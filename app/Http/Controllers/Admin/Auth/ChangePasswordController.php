<?php

namespace App\Http\Controllers\Admin\Auth;

use Lang;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;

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
        auth()->user()->update($request->validated());

        return response()->json([
            'message' => Lang::get('messages.auth.change_password')
        ]);
    }
}
