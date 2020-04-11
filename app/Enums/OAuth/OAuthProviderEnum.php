<?php

namespace App\Enums\OAuth;

use App\Enums\Enum;

final class OAuthProviderEnum extends Enum
{
    const Email = 'email';
    const Google = 'google';
    const FaceBook = 'facebook';
}
