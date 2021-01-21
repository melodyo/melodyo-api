<?php

namespace App\Http\Controllers\Auth\Password;

use Lang;
use App\Models\VerifyMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Password\PasswordCheckRequest;

class PasswordCheckController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PasswordCheckRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PasswordCheckRequest $request)
    {
        $verify = VerifyMail::where('email', $request->email)
            ->where('code', $request->code)
            ->firstOrFail();

        return response()->json([
            'data'     => $verify->hash,
            'messages' => Lang::get('messages.auth.password.check'),
        ]);
    }
}
