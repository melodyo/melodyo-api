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
        $user = $this->findOrCreateUser($response->user, $request->provider);

        logger("OAuth id => {$user['id']}");
        logger("OAuth id => {$request->id_token}");

        UserSaveOAuthAvatarJob::dispatch($user, $response->avatar);
        $token = Auth::guard('api')->login($user);

        return response()->json([
            'data'    => RegisterResource::make($token),
            'message' => Lang::get('messages.auth.login'),
        ]);
    }

    /**
     * Return user if exists; create and return if doesn't
     *
     * @param $user
     * @param $provider
     * @return User
     */
    private function findOrCreateUser($user, string $provider): User
    {
        if ($authUser = User::where('id_token', $user['id'])->where('provider', $provider)->first())
            return $authUser;

        return User::create([
            'id_token'          => $user['id'],
            'first_name'        => $user['given_name'],
            'last_name'         => $user['family_name'],
            'email'             => $user['email'],
            'provider'          => $provider,
            'email_verified_at' => now()
        ]);
    }
}
