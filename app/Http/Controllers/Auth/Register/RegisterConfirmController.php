<?php

namespace App\Http\Controllers\Auth\Register;

use Lang;
use App\Models\VerifyMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Register\RegisterConfirmRequest;

class RegisterConfirmController extends Controller
{
    /**
     * Handle the incoming request.
     * @param RegisterConfirmRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterConfirmRequest $request)
    {
        $verify = VerifyMail::where('email', $request->email)
            ->where('code', $request->code)
            ->firstOrFail();

        return response()->json([
            'data'    => $verify->hash,
            'message' => Lang::get('messages.auth.register.confirm'),
        ]);
    }
}
