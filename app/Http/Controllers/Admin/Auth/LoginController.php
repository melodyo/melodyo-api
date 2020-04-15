<?php

namespace App\Http\Controllers\Admin\Auth;

use Auth;
use Lang;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginResource;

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
     */
    public function __invoke(LoginRequest $request)
    {
        if (!$token = Auth::guard('admin')->attempt($request->validated()))
            return response()->json([
                'message' => Lang::get('exceptions.validation')
            ], 401);

        return response()->json([
            'data'    => LoginResource::make($token),
            'message' => Lang::get('messages.auth.login'),
        ]);
    }
}
