<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Lang;
use App\Models\User;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Requests\Auth\OAuthRequest;
use App\Jobs\User\UserSaveOAuthImageJob;
use GuzzleHttp\Exception\RequestException;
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
        try {
            $response = Socialite::driver($request->provider)->userFromToken($request->token);
            $user = $this->findOrCreateUser($response->user, $request->provider);

            logger($response->avatar);
            UserSaveOAuthImageJob::dispatch($user, $response->avatar);
            $token = Auth::guard('api')->login($user);

            return response()->json([
                'data'    => RegisterResource::make($token),
                'message' => Lang::get('messages.auth.login'),
            ]);
        } catch (RequestException $e) {
            return response()->json([
                'message' => Lang::get('messages.auth.oauthTokenExpired')
            ], 401);
        }
    }

    /**
     * Return user if exists; create and return if doesn't
     *
     * @param $user
     * @param string $provider
     * @return User
     */
    private function findOrCreateUser($user, string $provider): User
    {
        if ($authUser = User::where('provider_id', $user['id'])->where('provider', $provider)->first())
            return $authUser;

        $userModel = User::create([
            'email'             => $user['email'],
            'provider'          => $provider,
            'provider_id'       => $user['id'],
            'email_verified_at' => now()
        ]);

        if ($user['given_name'])
            $userModel->info()->create(['key' => 'first_name', 'value' => Str::title($user['given_name'])]);
        if ($user['family_name'])
            $userModel->info()->create(['key' => 'last_name', 'value' => Str::title($user['family_name'])]);

        return $userModel;
    }
}
