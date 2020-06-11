<?php

namespace App\Http\Controllers\Auth;

use Lang;
use Auth;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginResource;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    /**
     * Handle the incoming request.
     *
     * @param LoginRequest $request
     * @return LoginResource|JsonResponse
     * @throws ValidationException
     */
    public function __invoke(LoginRequest $request)
    {
        if (!$token = Auth::guard('api')->attempt($request->validated()))
            return response()->json([
                'message' => Lang::get('messages.auth.invalid_email_or_pass')
            ], 422);

        return response()->json([
            'data'    => LoginResource::make($token),
            'message' => Lang::get('messages.auth.login'),
        ]);
    }
}
