<?php

namespace App\Http\Controllers\Auth\Password;

use Lang;
use Mail;
use App\Models\VerifyMail;
use App\Mail\PasswordForgetMail;
use App\Http\Controllers\Controller;
use App\Enums\VerifyMail\VerifyMailTypeEnum;
use App\Http\Requests\Auth\Password\PasswordForgetRequest;

class PasswordForgetController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PasswordForgetRequest $request)
    {
        $forget = VerifyMail::verification($request->email, VerifyMailTypeEnum::RESET);

        Mail::to($request->email)->queue(new PasswordForgetMail($forget));

        return response()->json([
            'message' => Lang::get('messages.auth.password.forget'),
        ]);
    }
}
