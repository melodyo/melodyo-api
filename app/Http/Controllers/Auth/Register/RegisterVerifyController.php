<?php

namespace App\Http\Controllers\Auth\Register;

use Lang;
use Mail;
use App\Models\VerifyMail;
use App\Mail\VerifyAccountMail;
use App\Http\Controllers\Controller;
use App\Enums\VerifyMail\VerifyMailTypeEnum;
use App\Http\Requests\Auth\Register\RegisterVerifyRequest;

class RegisterVerifyController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param RegisterVerifyRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterVerifyRequest $request)
    {
        $verify = VerifyMail::verification($request->email, VerifyMailTypeEnum::REGISTER);

        Mail::to($request->email)->queue(new VerifyAccountMail($verify));

        return response()->json([
            'message' => Lang::get('messages.auth.register.store'),
        ]);
    }
}
