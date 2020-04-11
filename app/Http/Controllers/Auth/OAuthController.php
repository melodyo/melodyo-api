<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Lang;
use App\Models\User;
use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Requests\Auth\OAuthRequest;
use App\Jobs\User\UserSaveOAuthAvatarJob;
use App\Http\Resources\Auth\RegisterResource;
use Illuminate\Validation\ValidationException;

class OAuthController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param OAuthRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws ValidationException
     */
    public function __invoke(OAuthRequest $request)
    {
        $response = Socialite::driver($request->provider)->userFromToken($request->token);
        $this->validateEmail($response->user['email']);

        $user = User::create([
            'first_name'        => $response->user['given_name'],
            'last_name'         => $response->user['family_name'],
            'email'             => $response->user['email'],
            'provider'          => $request->provider,
            'email_verified_at' => now()
        ]);

        UserSaveOAuthAvatarJob::dispatch($user, $response->avatar);
        $token = Auth::guard('api')->login($user);

        return response()->json([
            'data'    => RegisterResource::make($token),
            'message' => Lang::get('messages.auth.login'),
        ]);
    }

    /**
     * @param $email
     * @throws ValidationException
     */
    private function validateEmail($email): void
    {
        if (User::query()->where('email', $email)->exists())
            throw ValidationException::withMessages(['email' => Lang::get('validation.unique', ['attribute' => Lang::get('validation.attributes.email')])]);
    }
}
