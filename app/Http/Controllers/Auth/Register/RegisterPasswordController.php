<?php

namespace App\Http\Controllers\Auth\Register;

use Auth;
use Lang;
use App\Models\User;
use App\Models\VerifyMail;
use App\Scopes\VerifyScope;
use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\ConfirmResource;
use App\Http\Requests\Auth\Register\RegisterPasswordRequest;

class RegisterPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param RegisterPasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterPasswordRequest $request)
    {
        $verify = VerifyMail::where('hash', $request->hash)->firstOrFail();
        $user = User::withoutGlobalScope(VerifyScope::class)
            ->where('email', $verify->email)
            ->firstOrFail();

        $user->update([
            'password' => $request->password,
            'email_verified_at' => now()
        ]);
        $verify->delete();

        $token = Auth::guard('api')->login($user);

        return response()->json([
            'data'    => ConfirmResource::make($token),
            'message' => Lang::get('messages.auth.register.password')
        ]);
    }
}
