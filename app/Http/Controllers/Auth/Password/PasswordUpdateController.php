<?php

namespace App\Http\Controllers\Auth\Password;

use Lang;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Password\PasswordUpdateRequest;

class PasswordUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PasswordUpdateRequest $request
     * @return JsonResponse
     */
    public function __invoke(PasswordUpdateRequest $request)
    {
        $request->user()->update($request->validated());

        return response()->json([
            'message' => Lang::get('messages.auth.password.update')
        ]);
    }
}
