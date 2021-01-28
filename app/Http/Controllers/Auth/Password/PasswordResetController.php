<?php

namespace App\Http\Controllers\Auth\Password;

use Lang;
use App\Models\User;
use App\Models\VerifyMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Password\PasswordResetRequest;

class PasswordResetController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PasswordResetRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PasswordResetRequest $request)
    {
        $verify = VerifyMail::where('hash', $request->hash)->firstOrFail();
        $user = User::where('email', $verify->email)->firstOrFail();

        $user->update(['password' => $request->password]);
        $verify->delete();

        return response()->json([
            'message' => Lang::get('messages.auth.password.reset')
        ]);
    }
}
