<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Lang;
use App\Models\User;
use App\Models\VerifyMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ConfirmRequest;
use App\Http\Resources\Auth\ConfirmResource;

class ConfirmController extends Controller
{
    /**
     * Handle the incoming request.
     * @param ConfirmRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ConfirmRequest $request)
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
