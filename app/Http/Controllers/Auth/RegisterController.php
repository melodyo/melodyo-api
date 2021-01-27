<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Lang;
use Mail;
use Carbon\Carbon;
use App\Models\User;
use App\Models\VerifyMail;
use App\Scopes\ExpireScope;
use App\Mail\VerifyAccountMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Enums\VerifyMail\VerifyMailTypeEnum;
use App\Http\Resources\Auth\RegisterResource;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterRequest $request)
    {
        $user = User::create($request->validated());
        $token = Auth::guard('api')->login($user);

        $this->sendVerificationEmail($request->email);

        return response()->json([
            'data'    => RegisterResource::make($token),
            'message' => Lang::get('messages.auth.login'),
        ]);
    }

    /**
     * @param string $email
     */
    private function sendVerificationEmail(string $email): void
    {
        $verify = VerifyMail::withoutGlobalScope(ExpireScope::class)
            ->updateOrCreate([
                'email' => $email,
                'type'  => VerifyMailTypeEnum::REGISTER,
            ], [
                'code'       => mt_rand(10000, 99999),
                'expired_at' => Carbon::now()->addMinutes(10),
            ]);

        Mail::to($email)->queue(new VerifyAccountMail($verify));
    }
}
