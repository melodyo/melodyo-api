<?php

namespace App\Enums\OAuth;

use App\Enums\Enum;

final class OAuthProviderEnum extends Enum
{
    const EMAIL = 'email';
    const GOOGLE = 'google';
    const FACEBOOK = 'facebook';
}
