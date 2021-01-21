<?php

namespace App\Enums\VerifyMail;

use App\Enums\Enum;

final class VerifyMailTypeEnum extends Enum
{
    const RESET = 'reset';
    const REGISTER = 'register';
}
