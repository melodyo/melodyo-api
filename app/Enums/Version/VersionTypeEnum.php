<?php

namespace App\Enums\Version;

use App\Enums\Enum;

final class VersionTypeEnum extends Enum
{
    const NORMAL = 'normal';
    const RECOMMENDED = 'recommended';
    const MANDATORY = 'mandatory';
}
