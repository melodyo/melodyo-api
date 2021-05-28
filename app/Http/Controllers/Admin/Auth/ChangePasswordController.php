<?php

namespace App\Http\Controllers\Admin\Auth;

use Lang;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\PasswordUpdateRequest;

class ChangePasswordController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PasswordUpdateRequest $request
     * @return JsonResponse
     */
    public function __invoke(PasswordUpdateRequest $request)
    {
        auth('admin')->user()->update($request->validated());

        return response()->json([
            'message' => Lang::get('messages.auth.change_password')
        ]);
    }
}
