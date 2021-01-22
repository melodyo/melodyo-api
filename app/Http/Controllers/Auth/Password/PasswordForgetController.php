<?php

namespace App\Http\Controllers\Auth\Password;

use Lang;
use Mail;
use Carbon\Carbon;
use App\Models\VerifyMail;
use App\Scopes\ExpireScope;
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
        $forget = VerifyMail::withoutGlobalScope(ExpireScope::class)
            ->updateOrCreate([
                'email' => $request->email,
                'type'  => VerifyMailTypeEnum::RESET,
            ], [
                'code'       => mt_rand(10000, 99999),
                'hash'       => sha1($request->email . now()),
                'expired_at' => Carbon::now()->addMinutes(10),
            ]);

        Mail::to($request->email)->queue(new PasswordForgetMail($forget));

        return response()->json([
            'message' => Lang::get('messages.auth.password.forget'),
        ]);
    }
}
