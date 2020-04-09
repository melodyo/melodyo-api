<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Requests\Auth\OAuthRequest;

class OAuthController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param OAuthRequest $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(OAuthRequest $request)
    {
        return Socialite::driver($request->driver)->userFromToken($request->token);
    }
}
