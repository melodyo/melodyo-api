<?php

namespace App\Http\Controllers\Auth;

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

        $this->sendVerificationEmail($user->email);

        return response()->json([
            'message' => Lang::get('messages.auth.register'),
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
