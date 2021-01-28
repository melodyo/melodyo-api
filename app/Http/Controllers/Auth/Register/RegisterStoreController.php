<?php

namespace App\Http\Controllers\Auth\Register;

use Lang;
use Mail;
use Carbon\Carbon;
use App\Models\User;
use App\Models\VerifyMail;
use App\Scopes\ExpireScope;
use App\Mail\VerifyAccountMail;
use App\Http\Controllers\Controller;
use App\Enums\VerifyMail\VerifyMailTypeEnum;
use App\Http\Requests\Auth\Register\RegisterStoreRequest;

class RegisterStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param RegisterStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(RegisterStoreRequest $request)
    {
        $user = User::create($request->validated());

        $this->sendVerificationEmail($user->email);

        return response()->json([
            'message' => Lang::get('messages.auth.register.store'),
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
                'hash'       => sha1($email . now()),
                'expired_at' => Carbon::now()->addMinutes(10),
            ]);

        Mail::to($email)->queue(new VerifyAccountMail($verify));
    }
}
