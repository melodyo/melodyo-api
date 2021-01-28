<?php

namespace App\Http\Controllers\Auth\Register;

use Auth;
use Lang;
use App\Models\User;
use App\Models\VerifyMail;
use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\ConfirmResource;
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

        $user = User::query()->where('email', $verify->email)->firstOrFail();
        $user->update(['email_verified_at' => now()]);

        $token = Auth::guard('api')->login($user);
        $verify->delete();

        return response()->json([
            'data'    => ConfirmResource::make($token),
            'message' => Lang::get('messages.auth.confirm'),
        ]);
    }
}
